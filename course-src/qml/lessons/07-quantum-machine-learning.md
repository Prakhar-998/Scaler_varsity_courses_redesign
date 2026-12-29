---
title: Quantum Machine Learning: How It Works, With an Example
slug: quantum-machine-learning
summary: What quantum machine learning is, how a classical data point becomes a quantum state, and the hybrid training loop, set up on the small dataset used in the next lessons.
seo_title: Quantum Machine Learning Explained with Qiskit
seo_desc: Quantum machine learning explained: the four combinations, angle encoding in Qiskit, the hybrid training loop and what to expect from it honestly.
keyword: quantum machine learning
---
## What quantum machine learning is

**Quantum machine learning** (QML) means using a quantum computer, or a simulation of one, for part of a machine learning task. In most current work the quantum part is small: a circuit that turns a data point into a number, or into a score of how similar two points are. An ordinary computer does everything else.

The Qubit Club's question can now be made concrete. Can a quantum circuit classify data, and is it any better than a classical model? Prof. Kulkarni asks Tanvi to answer the two halves separately, because a circuit can work perfectly well and still offer no benefit.

## Four combinations

The data can be classical or quantum, and so can the algorithm that learns from it.

| Data | Algorithm | Example |
|---|---|---|
| Classical | Classical | Ordinary machine learning on a spreadsheet |
| Classical | Quantum | A quantum circuit classifying rows of numbers |
| Quantum | Classical | A neural network analysing measurements from a physics experiment |
| Quantum | Quantum | A circuit processing states that come straight from another quantum system |

Most work, including this course, is the second row, since classical data is what people have. It isn't clearly the most promising row. When data is already a quantum state, as in chemistry, materials or physics experiments, there is no loading step and a better case for a quantum computer.

## The club's dataset

Tanvi builds a tiny dataset: 12 points, each with two features and a label of 1 or -1. The features are already scaled to lie between 0 and π, so they can be used directly as angles in radians. Eight points are for training and four are held back for testing.

```python
import numpy as np

X = np.array([[0.4, 0.7], [0.7, 0.5], [0.6, 1.0], [0.9, 0.8], [0.5, 0.4], [0.8, 1.1],
              [2.3, 2.5], [2.6, 2.1], [2.2, 2.0], [2.5, 2.6], [2.8, 2.3], [2.1, 2.4]])
y = np.array([1, 1, 1, 1, 1, 1, -1, -1, -1, -1, -1, -1])
train = [0, 1, 2, 3, 6, 7, 8, 9]
test = [4, 5, 10, 11]

for i in test:
    print(X[i], y[i])
```

```
[0.5 0.4] 1
[0.8 1.1] 1
[2.8 2.3] -1
[2.1 2.4] -1
```

Picture the points on graph paper. All six with label 1 have both features at 1.1 or below, and all six with label -1 have both at 2.0 or above. A straight line separates them. This is deliberately easy, so that every step can be checked by eye.

## Encoding: from numbers to a state

A quantum circuit can't read a Python array. The data has to be written into the qubits, and this step is called **encoding**. The simplest kind is **angle encoding**: one feature becomes one rotation angle on one qubit.

The first point is (0.4, 0.7). It becomes an RY rotation by 0.4 on qubit 0 and an RY rotation by 0.7 on qubit 1.

```python
import numpy as np
from qiskit import QuantumCircuit
from qiskit.quantum_info import Statevector

qc = QuantumCircuit(2)
qc.ry(0.4, 0)
qc.ry(0.7, 1)
print(qc.draw())

print(np.round(Statevector(qc).data.real, 3))
```

```
     ┌─────────┐
q_0: ┤ Ry(0.4) ├
     ├─────────┤
q_1: ┤ Ry(0.7) ├
     └─────────┘
[0.921 0.187 0.336 0.068]
```

RY(θ) turns |0> into cos(θ/2)|0> + sin(θ/2)|1>. For qubit 0 that is 0.980|0> + 0.199|1>, and for qubit 1 it is 0.939|0> + 0.343|1>. Each printed amplitude is one product of these, listed as |00>, |01>, |10>, |11> with qubit 0 on the right. The first is 0.980 × 0.939 = 0.921. Their squares add to 1, apart from rounding.

Angle encoding uses one qubit per feature, so 100 features would need 100 qubits. Other encodings pack more numbers into fewer qubits but need deeper circuits, which noisy hardware handles badly. Loading data is one of the real costs of QML.

## Getting a number out

A classifier needs one output. A common choice is the **expectation value** of Z on a qubit: count +1 when it reads 0 and -1 when it reads 1, then average. It always lies between -1 and 1. `StatevectorEstimator` calculates it exactly.

```python
from qiskit import QuantumCircuit
from qiskit.primitives import StatevectorEstimator
from qiskit.quantum_info import SparsePauliOp

qc = QuantumCircuit(2)
qc.ry(0.4, 0)
qc.ry(0.7, 1)

estimator = StatevectorEstimator()
value = estimator.run([(qc, SparsePauliOp("IZ"))]).result()[0].data.evs
print(round(float(value), 3))
```

```
0.921
```

`SparsePauliOp("IZ")` means Z on qubit 0 and nothing (I) on qubit 1, again read from the right. The answer equals cos(0.4). On hardware you would estimate it from shots, so it would carry sampling error and noise.

## The hybrid loop

To learn, a circuit needs adjustable gates. You add rotations whose angles are **parameters**, then run a loop. The quantum circuit takes a data point and the current parameters and returns a number. A classical program compares that number with the label, and a classical optimizer picks new parameters. This repeats until the error stops improving.

The quantum computer never "learns" on its own. It evaluates a function, and the optimizer on your laptop does the searching. This arrangement is called a **hybrid** quantum-classical algorithm, and it suits today's hardware because each circuit can be short.

## Two routes, and what to expect

The next lesson takes the first route, a **variational** model: a circuit with trainable angles, trained by the loop above. The lesson after takes the second, a **quantum kernel**: the circuit has nothing to train, it only measures how alike two encoded points are, and a classical support vector machine does the learning.

Expect both to work on this dataset. That answers the first half of the club's question and very little of the second. A simple classical model can separate these points too, and no practical, useful quantum advantage has been shown for machine learning. Twelve easy points on a simulator can show how the method works, and they can't show that it is better.

## Try this

Change the two angles in the last block to the point (2.3, 2.5), whose label is -1. Work out cos(2.3) on a calculator set to radians, then run the code and compare. Check whether the sign of the output already matches the label.

=== quick check
Q: A team feeds measurements from a physics experiment into an ordinary neural network. Which combination is this?
- Classical data with a quantum algorithm
- Quantum data with a quantum algorithm
* Quantum data with a classical algorithm
> The data comes from a quantum system, and the model learning from it runs on an ordinary computer.

Q: In a hybrid training loop, what updates the circuit's parameters?
- The qubits, which remember results from earlier shots
* A classical optimizer running outside the circuit
- The measurement, as it collapses the state
> The circuit only returns a number for given angles. The search for better angles is ordinary computing.

Q: With angle encoding as used here, how many qubits do 6 features need?
* 6, with one feature rotating each qubit
- 3, since each qubit can hold both a 0 and a 1
- 64, one for every possible amplitude
> This scheme puts one feature on one qubit. The 6 qubits then have 64 amplitudes, but that isn't the qubit count.
