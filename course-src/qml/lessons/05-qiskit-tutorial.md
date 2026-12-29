---
title: Qiskit Tutorial: Build and Run Your First Quantum Circuits
slug: qiskit-tutorial
summary: Install Qiskit, draw a circuit, sample it with shots and read the counts, using a Hadamard gate and a Bell state, including the bit order that trips up beginners.
seo_title: Qiskit Tutorial: Run Your First Quantum Circuits
seo_desc: A beginner Qiskit tutorial in Python: install Qiskit, draw circuits, sample with shots, read counts for a Bell state and get the bit order right.
keyword: qiskit tutorial
---
## Install Qiskit

**Qiskit** is a free, open-source Python library for writing and running quantum circuits, started by IBM. Tanvi installs it on the Qubit Club's lab laptop, and the same two steps work on yours. You need Python 3.10 or newer.

```bash
python -m venv qenv
source qenv/bin/activate    # Windows: qenv\Scripts\activate
pip install qiskit
```

The code in this course was run with Qiskit 2.6. Many older tutorials call a function named `execute()` or import a simulator called `Aer` from Qiskit. Neither is used here, and `execute()` no longer exists, so copying those examples gives errors.

Save each example below as a `.py` file and run it with `python` while the virtual environment is active. If Python says there is no module named `qiskit`, the environment usually isn't active in that terminal, so run the `activate` line again.

## Your first circuit

Start with one qubit and one Hadamard (H) gate, which turns |0> into an equal superposition.

```python
from qiskit import QuantumCircuit

qc = QuantumCircuit(1)
qc.h(0)
qc.measure_all()
print(qc.draw())
```

```
        ┌───┐ ░ ┌─┐
     q: ┤ H ├─░─┤M├
        └───┘ ░ └╥┘
meas: 1/═════════╩═
                 0 
```

`QuantumCircuit(1)` makes a circuit with one qubit, starting in |0>. `measure_all()` adds a measurement to every qubit and a classical register named `meas` to hold the results. In the drawing, the top line is the qubit, read from left to right. The dotted bar is a barrier that separates the measurement, `M` is the measurement, and the double line below is the classical register.

## Sample it with shots

A measurement gives one bit. To see the probabilities you repeat the circuit many times, and each repeat is a shot, as in lesson 2. Qiskit's `StatevectorSampler` does this on your laptop by calculating the state exactly and then drawing random results from it.

```python
from qiskit import QuantumCircuit
from qiskit.primitives import StatevectorSampler

qc = QuantumCircuit(1)
qc.h(0)
qc.measure_all()

sampler = StatevectorSampler(seed=7)
result = sampler.run([qc], shots=1000).result()
print(result[0].data.meas.get_counts())
```

```
{'1': 498, '0': 502}
```

`run` takes a list of circuits, so `result[0]` is the result for the first one. `.data.meas` is the register that `measure_all` created. The split is close to 50/50, as expected. The `seed=7` fixes the random numbers so you can get the same counts as above. Without a seed, your numbers will differ slightly on every run.

The counts are a dictionary from bitstring to number of shots. Divide a count by the number of shots to get an estimated probability, here 502/1000 = 0.502 for reading 0. More shots give a closer estimate, but the error shrinks slowly: you need about four times as many shots to halve it.

## The Bell state

Now two qubits. An H on qubit 0 followed by a CNOT (`cx`) from qubit 0 to qubit 1 makes the Bell state (|00> + |11>)/√2.

```python
from qiskit import QuantumCircuit
from qiskit.primitives import StatevectorSampler

bell = QuantumCircuit(2)
bell.h(0)
bell.cx(0, 1)
bell.measure_all()
print(bell.draw())

sampler = StatevectorSampler(seed=7)
counts = sampler.run([bell], shots=1000).result()[0].data.meas.get_counts()
print(counts)
```

```
        ┌───┐      ░ ┌─┐   
   q_0: ┤ H ├──■───░─┤M├───
        └───┘┌─┴─┐ ░ └╥┘┌─┐
   q_1: ─────┤ X ├─░──╫─┤M├
             └───┘ ░  ║ └╥┘
meas: 2/══════════════╩══╩═
                      0  1 
{'11': 498, '00': 502}
```

Only `00` and `11` appear. Each qubit on its own looks like a coin toss, but the two always agree.

## The bit order trap

Qiskit writes bitstrings with qubit 0 on the **right**. This is called little-endian order, and it catches almost everyone once. Flip only qubit 0 with an X gate and look at the result.

```python
from qiskit import QuantumCircuit
from qiskit.primitives import StatevectorSampler

qc = QuantumCircuit(2)
qc.x(0)
qc.measure_all()

sampler = StatevectorSampler(seed=7)
print(sampler.run([qc], shots=1000).result()[0].data.meas.get_counts())
```

```
{'01': 1000}
```

`'01'` means qubit 1 is 0 and qubit 0 is 1. Read it like a binary number, where the lowest place is at the right. The Bell state hides the trap because `00` and `11` read the same both ways, so test with a lopsided circuit like this when you're unsure.

## Exact amplitudes with Statevector

Sampling shows what an experiment would give. `Statevector` shows the amplitudes themselves, which only a simulator can do. Leave out the measurement, since a state vector describes the qubits before anyone looks.

```python
import numpy as np
from qiskit import QuantumCircuit
from qiskit.quantum_info import Statevector

bell = QuantumCircuit(2)
bell.h(0)
bell.cx(0, 1)

state = Statevector(bell)
print(np.round(state.data, 3))
```

```
[0.707+0.j 0.   +0.j 0.   +0.j 0.707+0.j]
```

The four entries are the amplitudes of |00>, |01>, |10> and |11>, in that order. `0.j` is Python's way of writing a zero imaginary part. Squaring 0.707 gives about 0.5, so 00 and 11 each have probability one half.

Use `Statevector` to check that a circuit does what you meant, and the sampler to see what measured data looks like. A state vector doubles in size with every extra qubit, which is why laptops can only simulate modest circuits.

## Simulator and real hardware

Everything above ran on a perfect simulator. On a real quantum processor, gates and measurements make errors, so the Bell circuit would also return a few `01` and `10` counts, and the split between `00` and `11` might be less even. The size of the effect depends on the device and on the circuit, and longer circuits usually suffer more. To try it you need a free IBM Quantum account and the `qiskit-ibm-runtime` package. Prof. Kulkarni asks the club to get each circuit right on the simulator first, so that any odd counts later can be blamed on noise and not on the code.

## Try this

Make a three-qubit circuit with `h(0)`, `cx(0, 1)` and `cx(1, 2)`, then measure and sample it with `seed=7` and 1,000 shots. Predict which bitstrings will appear before you run it. Then add `x(0)` just before `measure_all()` and predict again, keeping the bit order in mind.

=== quick check
Q: A two-qubit circuit applies only x(1) and measures. Which bitstring do the counts show?
- '01', since the flipped qubit is qubit 1
* '10', since qubit 0 is written on the right
- '11', since an X gate flips both of the qubits
> Qiskit puts qubit 0 at the right end. Flipping qubit 1 changes the left bit.

Q: You run a Hadamard circuit with 1,000 shots and no seed, and get 493 zeros. What does this tell you?
- The simulator is noisy, like real quantum hardware
- The gate is slightly wrong and favours the outcome 1
* This is normal sampling variation around 50/50
> Each shot is random, so counts scatter around the true probability, even on a perfect simulator.

Q: You want to check the exact amplitudes of a circuit. What should you do?
* Use Statevector on the circuit without measurements
- Run the sampler with one shot and read the result
- Call measure_all first and then build a Statevector
> Statevector computes amplitudes before measurement. A shot returns only bits.
