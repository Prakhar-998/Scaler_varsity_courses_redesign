---
title: Variational Quantum Classifier: A Quantum Neural Network in Qiskit
slug: variational-quantum-classifier
summary: Build, train and test a two-qubit quantum classifier in Qiskit, step by step, and see why it is often called a quantum neural network.
seo_title: Quantum Neural Network in Qiskit, Step by Step
seo_desc: Build a quantum neural network in Qiskit: a two-qubit variational quantum classifier with encoding, training with COBYLA, testing and real output.
keyword: quantum neural network
---
## The plan

A **variational quantum classifier** is a circuit with adjustable angles that are tuned until its output matches the labels. Tanvi builds it in five steps: encode a point, add trainable rotations, pick what to measure, define an error, and let an optimizer reduce it. The code blocks below continue one another, so put them in one file, `vqc.py`, in order. Install what you need with `pip install qiskit numpy scipy`.

## The data

These are the 12 points from the previous lesson.

```python
import numpy as np
from scipy.optimize import minimize
from qiskit import QuantumCircuit
from qiskit.circuit import ParameterVector
from qiskit.primitives import StatevectorEstimator
from qiskit.quantum_info import SparsePauliOp

X = np.array([[0.4, 0.7], [0.7, 0.5], [0.6, 1.0], [0.9, 0.8], [0.5, 0.4], [0.8, 1.1],
              [2.3, 2.5], [2.6, 2.1], [2.2, 2.0], [2.5, 2.6], [2.8, 2.3], [2.1, 2.4]])
y = np.array([1, 1, 1, 1, 1, 1, -1, -1, -1, -1, -1, -1])
train = [0, 1, 2, 3, 6, 7, 8, 9]
test = [4, 5, 10, 11]
```

## The circuit

The circuit has two kinds of parameters. `x` holds the two features of a data point, and `w` holds four weights to be learned. A CNOT between the two weight layers lets the second feature affect the qubit you measure.

```python
x = ParameterVector("x", 2)
w = ParameterVector("w", 4)

qc = QuantumCircuit(2)
qc.ry(x[0], 0)      # encode the data
qc.ry(x[1], 1)
qc.ry(w[0], 0)      # trainable layer
qc.ry(w[1], 1)
qc.cx(0, 1)         # entangle
qc.ry(w[2], 0)
qc.ry(w[3], 1)
print(qc.draw())
```

```
     ┌──────────┐┌──────────┐     ┌──────────┐
q_0: ┤ Ry(x[0]) ├┤ Ry(w[0]) ├──■──┤ Ry(w[2]) ├
     ├──────────┤├──────────┤┌─┴─┐├──────────┤
q_1: ┤ Ry(x[1]) ├┤ Ry(w[1]) ├┤ X ├┤ Ry(w[3]) ├
     └──────────┘└──────────┘└───┘└──────────┘
```

## Prediction and loss

The output is the expectation value of Z on qubit 0, a number from -1 to 1. Its sign is the predicted label.

```python
estimator = StatevectorEstimator()
observable = SparsePauliOp("IZ")   # Z on qubit 0

def predict(weights, points):
    values = {x: points, w: np.tile(weights, (len(points), 1))}
    job = estimator.run([(qc, observable, values)])
    return job.result()[0].data.evs

def loss(weights):
    return np.mean((predict(weights, X[train]) - y[train]) ** 2)
```

`values` is a dictionary: each row of `points` fills `x`, and `np.tile` repeats the same weights once per row. The estimator then returns one output for each point. The **loss** is the mean squared error on the eight training points, which is 0 only if every output equals its label exactly.

## Bind parameters by name

You could pass the numbers as one flat list, but look at the order Qiskit uses.

```python
print([p.name for p in qc.parameters])

demo = np.array([0.1, 0.2, 0.3, 0.4])
right = predict(demo, X[:1])[0]
flat = [*X[0], *demo]              # data first, then weights
wrong = estimator.run([(qc, observable, flat)]).result()[0].data.evs
print(round(float(right), 3), round(float(wrong), 3))
```

```
['w[0]', 'w[1]', 'w[2]', 'w[3]', 'x[0]', 'x[1]']
0.727 0.704
```

Parameters are sorted by name, so `w` comes before `x`. The flat list put the features into `w[0]` and `w[1]`. No error appears, only a different number, which is why the dictionary is safer.

## Train it

```python
start = np.full(4, 0.1)
print("start loss:", round(float(loss(start)), 4))

res = minimize(loss, start, method="COBYLA", options={"maxiter": 150})
print("trained loss:", round(float(res.fun), 4))
print("weights:", np.round(res.x, 3))
```

```
start loss: 0.0827
trained loss: 0.0232
weights: [ 0.037 -1.492  0.531 -0.285]
```

COBYLA is an optimizer that needs only loss values, no gradients. It tries weights, looks at the loss and adjusts, stopping here at the limit of 150 evaluations. Your last digit may differ with other library versions.

## Test it

```python
out = predict(res.x, X[test])
print(np.round(out, 3))
print(np.sign(out).astype(int))
print(y[test])
```

```
[ 0.971  0.721 -0.932 -0.799]
[ 1  1 -1 -1]
[ 1  1 -1 -1]
```

All four test points are classified correctly. None of them was used in training.

## Read the result carefully

Check the starting point before celebrating. The loss there was 0.0827, already low, and the signs at those untrained weights are right for all 12 points. Encoding alone puts small angles near +1 and large angles near -1. Training pushed the outputs closer to the labels, which lowered the loss, but it had no wrong answers to fix.

There is also a wasted weight. `w[3]` rotates qubit 1 after the CNOT, and only qubit 0 is measured, so `w[3]` can't change the output. Its final value of -0.285 means nothing. It's worth checking any circuit for gates like this.

## Why it is called a quantum neural network

The circuit has inputs, adjustable weights, an output and a loss, and it is trained in a loop, so many people call it a **quantum neural network**. The resemblance stops about there. There are no neurons or activation functions, and the gates are reversible linear operations on the state. The nonlinear behaviour comes from how the data enters as rotation angles and from measurement. Training here also uses no backpropagation.

A deeper circuit, with more layers or repeated encoding, could fit more complicated boundaries. It would also need more parameters and more circuit runs, and pick up more noise on hardware. Large random circuits can also suffer from **barren plateaus**, where gradients become so small that training stalls. Lesson 10 explains them.

## Try this

After training, set `res.x[3] = 2.0` and print `loss(res.x)` to confirm it hasn't moved. Then train again from `np.array([3.0, 0.1, 0.1, 0.1])`. Compare the loss before and after, the final weights and the test predictions with the run above.

=== quick check
Q: A circuit has parameters named theta and data. In what order does qc.parameters list them?
- theta then data, the order you added the gates
* data then theta, sorted by their names
- theta first, since trainable ones lead
> Qiskit sorts parameters by name. Binding with a dictionary avoids relying on that order.

Q: A classifier's output for a new point is -0.62. What label does it predict?
* -1, taken from the sign of the output
- 1, since 0.62 is above one half in size
- Neither, until the output reaches -1 exactly
> The sign gives the class. The size says how far the output is from the boundary at 0.

Q: An untrained circuit already gets every test point right. What should you conclude?
- The circuit has learned the pattern very quickly
- Quantum circuits don't need training for data
* The task is too easy to show what training adds
> If the starting weights already succeed, the test can't separate a good method from an easy dataset.
