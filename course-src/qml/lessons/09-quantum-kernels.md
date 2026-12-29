---
title: Quantum Kernels: Build a Quantum SVM in Qiskit
slug: quantum-kernels
summary: A quantum kernel scores how similar two data points are by comparing their quantum states. Compute one in Qiskit, train a classical SVM on it and test it.
seo_title: Quantum Kernel Tutorial: Quantum SVM in Qiskit
seo_desc: Learn what a quantum kernel is, compute the kernel matrix in Qiskit, train an SVM with a precomputed kernel and see what it would cost on hardware.
keyword: quantum kernel
---
## What a kernel does

Tanvi Joshi already has a quantum circuit that gets all four test points right: the variational classifier from lesson 8, with its trainable angles. Prof. Suresh Kulkarni suggests a second route, where the quantum circuit has nothing to train.

A **kernel** is a function that takes two data points and returns a similarity score. A support vector machine (SVM) is a classical classifier that can learn from these scores alone. It doesn't need the coordinates of the points. It needs a table saying how similar each training point is to every other one, plus their labels. From that it picks the training points that define the boundary, called support vectors, and gives each a weight. A new point is classified by its weighted similarity to them.

Classical ML has several standard kernels. The popular RBF kernel, for example, gives a score near 1 for points that are close together and near 0 for points far apart. A **quantum kernel** gets its score from quantum states.

## Similarity between two quantum states

Encode a point x with a circuit and you get a state, written |phi(x)>. The circuit that does this is called a feature map. To compare two points a and b, take the overlap of their states and square its size:

```
k(a, b) = |<phi(a)|phi(b)>|²
```

For states with real amplitudes, as here, `<phi(a)|phi(b)>` means: multiply the two lists of amplitudes entry by entry and add. With complex amplitudes you take the complex conjugate of the first list before multiplying. The squared size is called the **fidelity**. It's 1 when the states are the same and 0 when they are orthogonal (as different as two states can be). It also has a physical meaning: the chance that a test for the state |phi(a)>, applied to |phi(b)>, says yes.

The feature map for this lesson encodes both features as RY rotations, entangles the qubits with a CNOT, then rotates qubit 1 again by the first feature.

```python
import numpy as np
from qiskit import QuantumCircuit
from qiskit.quantum_info import Statevector

X = np.array([[0.4, 0.7], [0.7, 0.5], [0.6, 1.0], [0.9, 0.8], [0.5, 0.4], [0.8, 1.1],
              [2.3, 2.5], [2.6, 2.1], [2.2, 2.0], [2.5, 2.6], [2.8, 2.3], [2.1, 2.4]])
y = np.array([1, 1, 1, 1, 1, 1, -1, -1, -1, -1, -1, -1])
train = [0, 1, 2, 3, 6, 7, 8, 9]
test = [4, 5, 10, 11]

def encode(x):
    qc = QuantumCircuit(2)
    qc.ry(x[0], 0)
    qc.ry(x[1], 1)
    qc.cx(0, 1)
    qc.ry(x[0], 1)
    return Statevector(qc)

def kernel(a, b):
    return abs(encode(a).inner(encode(b))) ** 2

print(np.round(encode(X[0]).data.real, 3))
print(round(kernel(X[0], X[0]), 3))
print(round(kernel(X[0], X[1]), 3))
print(round(kernel(X[0], X[6]), 3))
```

```
[0.836 0.03  0.512 0.196]
1.0
0.971
0.005
```

The first line is the state for point 0, `[0.4, 0.7]`: four amplitudes in the order |00>, |01>, |10>, |11>. A point compared with itself scores 1. Point 1 belongs to the same class and scores 0.971. Point 6 is from the other class and scores 0.005.

## The kernel matrix

The SVM wants every training point compared with every training point. That table is the kernel matrix. Add this below the first block.

```python
def kernel_matrix(rows, cols):
    return np.array([[kernel(X[i], X[j]) for j in cols] for i in rows])

K_train = kernel_matrix(train, train)
np.set_printoptions(suppress=True)
print(K_train.shape)
print(np.round(K_train, 2))
```

```
(8, 8)
[[1.   0.97 0.93 0.86 0.01 0.01 0.03 0.  ]
 [0.97 1.   0.95 0.94 0.05 0.08 0.11 0.04]
 [0.93 0.95 1.   0.97 0.07 0.07 0.14 0.05]
 [0.86 0.94 0.97 1.   0.16 0.18 0.27 0.14]
 [0.01 0.05 0.07 0.16 1.   0.87 0.95 0.99]
 [0.01 0.08 0.07 0.18 0.87 1.   0.93 0.91]
 [0.03 0.11 0.14 0.27 0.95 0.93 1.   0.93]
 [0.   0.04 0.05 0.14 0.99 0.91 0.93 1.  ]]
```

The first four rows and columns are class 1, the last four class -1. The two high blocks along the diagonal show that points score high within their class and low across classes. The matrix is symmetric, with 1s on the diagonal. An SVM will find this data easy.

## Train and test the SVM

In scikit-learn, `kernel="precomputed"` tells `SVC` that you'll pass similarity scores instead of features. For training you pass the 8 by 8 matrix. For testing you pass a 4 by 8 matrix: each test point against each training point, in the same order as before.

```python
from sklearn.svm import SVC

model = SVC(kernel="precomputed")
model.fit(K_train, y[train])
K_test = kernel_matrix(test, train)
pred = model.predict(K_test)
print("test kernel shape:", K_test.shape)
print("predicted:", pred)
print("actual:   ", y[test])
print("accuracy:", (pred == y[test]).mean())
print("support vectors (training rows):", model.support_)
```

```
test kernel shape: (4, 8)
predicted: [ 1  1 -1 -1]
actual:    [ 1  1 -1 -1]
accuracy: 1.0
support vectors (training rows): [5 6 1 3]
```

All four test points are correct. The SVM kept 4 of the 8 training points as support vectors. No quantum parameter was trained: the circuit only produced scores, and the learning happened in the classical SVM. The choice of feature map still matters a great deal, because a poor one can give scores that don't separate the classes.

## On real hardware the score is an estimate

`Statevector` calculates the overlap exactly. A real device can't hand you its amplitudes, so you estimate the fidelity from repeated runs. One method is called compute-uncompute: run the encoding circuit for a, then the inverse of the encoding circuit for b, and measure. The fraction of shots that read `00` estimates k(a, b). Another method, the swap test, uses an extra qubit and two copies of the registers.

This continues the code above, using a noise-free simulated sampler.

```python
from qiskit.primitives import StatevectorSampler

def feature_map(x):
    qc = QuantumCircuit(2)
    qc.ry(x[0], 0)
    qc.ry(x[1], 1)
    qc.cx(0, 1)
    qc.ry(x[0], 1)
    return qc

qc = feature_map(X[0]).compose(feature_map(X[1]).inverse())
qc.measure_all()
result = StatevectorSampler(seed=7).run([qc], shots=1000).result()[0]
print(result.data.meas.get_counts().get("00", 0) / 1000)
```

```
0.978
```

The exact value was 0.971. The gap is sampling error, and another seed would give a slightly different number. Hardware noise would add its own error.

## The cost grows with the data

For n training points there are n(n-1)/2 different pairs to score (the diagonal is always 1). With 8 points that's 28 pairs. With 10,000 points it's about 50 million, and at 1,000 shots each that is about 50 billion circuit runs, before any testing. Classical kernels also grow with n², but one classical score is far cheaper than a thousand runs on a quantum device.

Tanvi's 2-qubit kernel is also trivial to simulate, as you've just done on a laptop. A kernel could only offer an advantage if it were hard to compute classically and also suited to the data. Being hard to compute doesn't make it useful: with many qubits, some feature maps give every pair of different points a score close to 0, which leaves the SVM little to learn from.

## Try this

Delete the last `qc.ry(x[0], 1)` line from `encode`, so the feature map ends at the CNOT. Run the first three blocks again. Compare the kernel matrix with the one above and check the test accuracy. Then explain why removing a gate that comes after the CNOT changes the scores between different points.

=== quick check
Q: Two points are encoded into states whose overlap <phi(a)|phi(b)> is 0.6. What is k(a, b)?
- 0.6, since the kernel is the overlap itself
* 0.36, since the overlap's size is squared
- 0.4, since the kernel measures the difference
> The fidelity is the squared size of the overlap, so 0.6 gives 0.36.

Q: You have 6 training points and 3 test points. What shape of matrix does predict() need from a precomputed-kernel SVC?
- 3 rows by 3 columns, test against test
- 6 rows by 6 columns, train against train
* 3 rows by 6 columns, test against train
> Each test point is scored against every training point, so there is one row per test point and one column per training point.

Q: A team's quantum kernel gets 100% on 12 easy points in a simulator. What does this show?
* The pipeline works on this data, and no more
- The quantum kernel beats every classical kernel
- The kernel will keep this accuracy on large data
> A small, easy set that runs on a laptop can't show an advantage or predict how the method scales.
