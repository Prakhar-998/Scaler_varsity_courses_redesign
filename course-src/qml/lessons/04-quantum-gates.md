---
title: Quantum Gates: X, H, Z, RY and CNOT
slug: quantum-gates
summary: Gates change a qubit's amplitudes. Work through X and H by hand, then build circuits with Z, RY and CNOT in Qiskit and check the state after each step.
seo_title: Quantum Gates Explained: X, H, Z, RY and CNOT
seo_desc: Quantum gates explained with small matrices and Qiskit code: X, H, Z, RY and CNOT, how to read a circuit diagram, and why gates can be reversed.
keyword: quantum gates
---
## Gates change amplitudes

A **quantum gate** is an operation that takes a state and returns a new one. For one qubit, the state is a column (a, b), and the gate is a 2×2 matrix. You multiply the two to get the new column.

If you haven't multiplied a matrix by a vector before, the rule is short. Each row of the matrix gives one new number: multiply the row's first entry by a, its second by b, and add.

## X: the flip

The X gate swaps the two amplitudes, so it turns |0> into |1> and back. Here it is applied to |0> = (1, 0):

```
X = | 0  1 |      X|0> = | 0×1 + 1×0 | = | 0 |  = |1>
    | 1  0 |             | 1×1 + 0×0 |   | 1 |
```

It works like the NOT gate on a classical bit. On a superposition it swaps the weights: 0.8|0> + 0.6|1> becomes 0.6|0> + 0.8|1>.

## H: making superposition

The Hadamard gate is the one you met in lesson 2:

```
H = 1/√2 × | 1   1 |      H|0> = 1/√2 × | 1×1 + 1×0    | = | 0.707 |  = |+>
           | 1  -1 |                    | 1×1 + (-1)×0 |   | 0.707 |
```

Apply H to |1> = (0, 1) and you get (0.707, -0.707), which is |->. Apply H twice to |0> and you're back at |0>: the two routes to |1> carry opposite signs and cancel.

A gate must always give a valid state, so the squares of the new amplitudes still add to 1. Check it with H on 0.8|0> + 0.6|1>. The new amplitudes are (0.8 + 0.6)/√2 ≈ 0.990 and (0.8 - 0.6)/√2 ≈ 0.141, and their squares are 0.98 and 0.02. Matrices with this property are called unitary, and every quantum gate is one. The probability of reading 0 went from 64% to 98%, so a gate can move probability a long way without ever losing any.

## Z: flipping a phase

Z leaves a alone and changes the sign of b. On |0> it does nothing visible. On |+> it gives |->. The probabilities stay the same, but a later H can turn that sign into a different result.

Build this in code. Install the library once with `pip install qiskit` (lesson 5 walks through setup). A `QuantumCircuit(1)` starts with one qubit in |0>, and `Statevector` calculates its amplitudes.

```python
from qiskit import QuantumCircuit
from qiskit.quantum_info import Statevector

qc = QuantumCircuit(1)
qc.h(0)
print(Statevector(qc).data.real.round(3))

qc.z(0)
print(Statevector(qc).data.real.round(3))

qc.h(0)
print(Statevector(qc).data.real.round(3))
```

```
[0.707 0.707]
[ 0.707 -0.707]
[0. 1.]
```

The three lines are |+>, |-> and |1>. So H, then Z, then H has the same effect on |0> as X. Without the Z, the last line would have been |0>. The code prints `.real` because these amplitudes have no imaginary part.

## RY: a rotation you can tune

RY(theta) rotates the state on the Bloch sphere by an angle theta, in radians. Starting from |0>:

```
RY(theta)|0> = cos(theta/2)|0> + sin(theta/2)|1>
P(0) = cos^2(theta/2)
```

With theta = 0 you stay at |0>. With theta = π you reach |1>. Values between give any split of probability you like, which is why RY matters so much later: in lessons 7 and 8, angles carry both the data and the numbers a model learns.

```python
import numpy as np
from qiskit import QuantumCircuit
from qiskit.quantum_info import Statevector

for theta in [0, np.pi / 3, np.pi / 2, np.pi]:
    qc = QuantumCircuit(1)
    qc.ry(theta, 0)
    p0 = Statevector(qc).probabilities()[0]
    print(round(theta, 3), round(float(p0), 3), round(float(np.cos(theta / 2) ** 2), 3))
```

```
0 1.0 1.0
1.047 0.75 0.75
1.571 0.5 0.5
3.142 0.0 0.0
```

Each row shows the angle, the probability of 0 from Qiskit, and the formula. They agree.

## CNOT: two qubits together

CNOT (controlled NOT) acts on a **control** qubit and a **target** qubit. If the control is 1, it flips the target. If the control is 0, it does nothing. Written as (control, target), 00 stays 00, 01 stays 01, 10 becomes 11 and 11 becomes 10.

The interesting case is a control in superposition. H on the first qubit gives an equal mix of control 0 and control 1. CNOT then flips the target only in the second part, and you get the Bell state from lesson 3.

```python
from qiskit import QuantumCircuit
from qiskit.quantum_info import Statevector

bell = QuantumCircuit(2)
bell.h(0)
bell.cx(0, 1)
print(bell.draw())
print(Statevector(bell).probabilities().round(3))
```

```
     ┌───┐     
q_0: ┤ H ├──■──
     └───┘┌─┴─┐
q_1: ─────┤ X ├
          └───┘
[0.5 0.  0.  0.5]
```

`cx(0, 1)` means qubit 0 is the control and qubit 1 is the target. The four probabilities are for 00, 01, 10 and 11. Qiskit writes these labels with qubit 0 on the right, so `01` means qubit 0 is 1 and qubit 1 is 0. It makes no difference for the Bell state, where the two qubits match, but it matters in circuits where they don't. Lesson 5 shows this with an example.

## Reading circuits, measuring and reversing

A circuit diagram reads from left to right. Each horizontal line is a qubit, each box is a gate, and the dot joined to an X box is a CNOT, with the dot on the control.

Measurement normally comes at the end, and it's what turns amplitudes into bits. In Qiskit, `bell.measure_all()` adds it, and lesson 5 runs such circuits for many shots.

Every gate is **reversible**: some gate undoes it exactly. X, H, Z and CNOT each undo themselves, and RY(theta) is undone by RY(-theta). Classical AND isn't like this, since an output of 0 doesn't tell you the inputs. Measurement isn't a gate and can't be reversed.

## Try this

In the first code block, delete the `qc.z(0)` line and the print after it, then predict the output before running. Next, in the Bell circuit, add `bell.h(0)` and `bell.h(1)` after the CNOT. Lesson 3 says the probabilities shouldn't change. Check that they don't.

=== quick check
Q: A qubit starts in |0>. You apply X and then H. What state do you get?
- |+>, with a positive amplitude for both results
* |->, with opposite signs on the two amplitudes
- |1>, because H leaves a flipped qubit unchanged
> X gives |1>, and H turns |1> into (0.707, -0.707), which is |->.

Q: A qubit starts in |0> and you apply RY(2π/3). What is the chance of measuring 0?
- 75%, from the square of cos(π/6)
- 50%, because any rotation gives an even split
* 25%, from the square of cos(π/3)
> Halve the angle first: cos(π/3) = 0.5, and its square is 0.25.

Q: Both qubits start in |0> and you apply only CNOT. What do you get?
* The state stays |00>, with no entanglement
- A Bell state, because CNOT always entangles
- The state |11>, because CNOT flips both qubits
> The control is 0, so nothing is flipped. The Bell state needs H on the control first.
