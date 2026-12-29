---
title: Grover's Algorithm and Shor's Algorithm Explained
slug: grovers-algorithm
summary: Run Grover's search on two qubits in Qiskit, see how interference finds the marked item, and learn what Shor's algorithm and quantum supremacy really mean.
seo_title: Grover's Algorithm Explained with Qiskit Code
seo_desc: Grover's algorithm explained on two qubits with Qiskit code, plus Shor's algorithm, post-quantum cryptography and quantum supremacy in plain words.
keyword: grover's algorithm
---
## Unstructured search

Suppose you have N boxes, one holds a prize, and nothing about the labels or order hints at which. All you can do is test a box and hear yes or no. This is **unstructured search**. A classical program checks about N/2 boxes on average and may need all of them.

Grover's algorithm (1996) needs about √N steps. For a million items that is roughly 785 rounds of the quantum circuit against about 500,000 classical checks on average. This is a quadratic speed-up: useful, but far from exponential. It also assumes you can build the yes-or-no test as a quantum circuit, and it doesn't replace a database index. If your data is sorted, classical binary search finds an item in about 20 steps.

## Four boxes, two qubits

With two qubits there are four states, 00, 01, 10 and 11. Tanvi marks 11 as the prize. The circuit has three parts.

First, an H on each qubit gives all four states the amplitude 0.5, so each has probability 25%. Second, the **oracle** is the yes-or-no test. It flips the sign of the marked state's amplitude, and for 11 a single CZ (controlled-Z) gate does that. Third, the **diffuser** reflects every amplitude about the average of all four.

Here are the first two parts on their own.

```python
import numpy as np
from qiskit import QuantumCircuit
from qiskit.quantum_info import Statevector

qc = QuantumCircuit(2)
qc.h([0, 1])
print(np.round(Statevector(qc).data.real, 3))

qc.cz(0, 1)
print(np.round(Statevector(qc).data.real, 3))
```

```
[0.5 0.5 0.5 0.5]
[ 0.5  0.5  0.5 -0.5]
```

The amplitudes here are real numbers, so `.real` just tidies the printout. After the oracle the probabilities are still 25% each, because squaring -0.5 gives the same as squaring 0.5. Measuring now would tell you nothing.

## The diffuser turns a sign into a probability

The average of 0.5, 0.5, 0.5 and -0.5 is 0.25. Reflecting about the average means each amplitude `a` becomes `2 × 0.25 - a`. The three unmarked ones go from 0.5 to 0, and the marked one goes from -0.5 to 1. The wrong answers cancel and the right one builds up. That is interference, and it does the real work in this algorithm.

As gates, the diffuser is H on both qubits, X on both, CZ, then X and H on both again. This block runs the whole search.

```python
from qiskit import QuantumCircuit
from qiskit.primitives import StatevectorSampler

qc = QuantumCircuit(2)
qc.h([0, 1])       # equal superposition
qc.cz(0, 1)        # oracle: mark 11
qc.h([0, 1])       # diffuser starts
qc.x([0, 1])
qc.cz(0, 1)
qc.x([0, 1])
qc.h([0, 1])       # diffuser ends
print(qc.draw())

qc.measure_all()
sampler = StatevectorSampler(seed=7)
print(sampler.run([qc], shots=1000).result()[0].data.meas.get_counts())
```

```
     ┌───┐   ┌───┐┌───┐   ┌───┐┌───┐
q_0: ┤ H ├─■─┤ H ├┤ X ├─■─┤ X ├┤ H ├
     ├───┤ │ ├───┤├───┤ │ ├───┤├───┤
q_1: ┤ H ├─■─┤ H ├┤ X ├─■─┤ X ├┤ H ├
     └───┘   └───┘└───┘   └───┘└───┘
{'11': 1000}
```

All 1,000 shots return 11 after a single use of the oracle. If you print the state vector at the end, you'll see -1 on |11> instead of +1. These gates produce the reflection with an overall minus sign, which changes no probability.

The clean 100% is special to four items with one marked. For larger N you repeat the oracle and diffuser about (π/4)√N times and get a high probability, usually short of 1. Repeating too often lowers it again: with two rounds on this circuit, all four outcomes go back to 25%. On real hardware, noise would also put some counts on the other three.

Notice that the circuit never "tried every box and kept the winner". The superposition alone gives a random box. The answer appears because the gates arrange for wrong amplitudes to cancel.

## Shor's algorithm and why RSA cares

RSA encryption, used widely on the internet, relies on the fact that multiplying two large primes is easy while recovering them from the product is very hard for classical computers. Shor's algorithm (1994) factors such numbers in polynomial time, which means the work grows like a modest power of the number of digits.

Its idea is **period finding**. Take N = 15 and the number 2. The powers of 2, divided by 15, leave remainders 2, 4, 8, 1, 2, 4, 8, 1 and so on. The pattern repeats every 4 steps, so the period is 4. Half of 4 is 2, and 2^2 = 4. The greatest common divisor of 4 - 1 and 15 is 3, and that of 4 + 1 and 15 is 5. Those are the factors. Some choices of starting number fail, and then you pick another.

For a number hundreds of digits long, the period is far too large to find by listing remainders. The quantum part of Shor's algorithm uses a superposition of exponents and interference so that measurement reveals information about the period. Ordinary arithmetic does the rest.

Running it on real key sizes needs a large error-corrected quantum computer, and no machine today can do that. The threat still matters now, because encrypted data copied today could be decrypted years later. In 2024 NIST published standards for **post-quantum cryptography**: classical algorithms, running on ordinary computers, designed to resist quantum attacks.

## Quantum supremacy and quantum advantage

In 2019 Google claimed **quantum supremacy**: its processor completed a sampling task that the team estimated was out of practical reach for classical supercomputers. The task was chosen to be hard to simulate and had no everyday use, and later classical simulations narrowed the gap.

**Quantum advantage**, as this course uses it, means doing a useful task better than the best classical method. A headline about one is often read as the other. Prof. Kulkarni's test for the club is to ask what the task was, and whether anyone needed its answer.

## Try this

In the full circuit, mark 10 instead of 11: add `qc.x(0)` just before and just after the oracle's `cz`. Run it and check which bitstring comes back, remembering that qubit 0 is on the right. Then mark 01 the same way.

=== quick check
Q: After the oracle, all four probabilities are still 25%. What has changed?
- Nothing yet, since the oracle only reads the qubits
* The sign of the marked amplitude
- The marked state's size, which is now a bit larger
> The oracle flips a sign. The diffuser then turns that difference into a difference in probability.

Q: A friend says Grover's algorithm makes any database lookup exponentially faster. What is the accurate reply?
- It is exponential, though only on error-corrected machines
- It gives no speed-up, since each box must still be opened
* It is quadratic, and it is for unstructured search
> Grover needs about √N steps instead of about N. Sorted or indexed data already has faster classical methods.

Q: Why can't Shor's algorithm break today's RSA keys?
* It needs a large error-corrected quantum computer
- It only works on numbers as small as 15 or 21
- NIST's 2024 standards have switched the method off
> The algorithm works for large numbers in theory. The hardware to run it at key sizes doesn't exist yet.
