---
title: Qubits and Superposition
slug: qubit
summary: Write a qubit's state with numbers, turn amplitudes into probabilities, see why one measurement tells you little, and meet phase and the Bloch sphere.
seo_title: What Is a Qubit? Superposition With Numbers
seo_desc: What is a qubit? Learn amplitudes, superposition, measurement, shots, phase and the Bloch sphere with small worked examples and a little Qiskit.
keyword: qubit
---
## The state of a qubit

At the next Qubit Club meeting, Prof. Kulkarni writes one line on the board:

```
|psi> = a|0> + b|1>
```

A **qubit** is the smallest unit of quantum information, and this line is its state. |psi> (say "ket psi") is the name of the state. |0> and |1> are the two basic states, and you can also write them as columns of numbers: |0> = (1, 0) and |1> = (0, 1). The numbers a and b are the amplitudes, so the whole state is the vector (a, b).

**Superposition** means a state where both a and b can be non-zero. It's a definite state, described exactly by those two numbers. It is different from a bit that's secretly 0 or 1.

## From amplitudes to probabilities

If you measure the qubit, you get 0 with probability |a|^2 and 1 with probability |b|^2. The bars mean the size of the number, so a minus sign disappears when you square. Since you always get one of the two results, the probabilities must add to 1:

```
|a|^2 + |b|^2 = 1
```

This is the **normalisation** rule. Tanvi checks it on two states. The first is called |+>:

```
|+> = 0.707|0> + 0.707|1>      (0.707 is 1/√2 rounded)
0.707^2 + 0.707^2 = 0.5 + 0.5 = 1
```

So |+> gives 0 half the time and 1 half the time. The second state is 0.8|0> + 0.6|1>, and 0.64 + 0.36 = 1, so it gives 0 with probability 64% and 1 with probability 36%.

A pair such as (0.8, 0.8) isn't a valid state, because the squares add to 1.28. Amplitudes can also be complex numbers, which have a real part and an imaginary part written with i, where i × i = -1. The size of 0.6i is 0.6, so its probability is still 0.36. This course mostly uses real numbers.

## Measurement changes the state

Measuring a qubit gives one bit and changes the state to match it. If you get 1, the qubit is now |1>, and measuring again straight away gives 1 again. This is called **collapse**. The old values of a and b are gone from that qubit.

That's why one measurement tells you so little. If you see 1, you learn that b wasn't zero, and nothing more. The state could have been 0.8|0> + 0.6|1>, or |+>, or |1> itself.

To estimate the probabilities, you prepare the same state again and again and measure each copy. Each run is called a **shot**. You can try this with a few lines of Qiskit. Installation is covered in lesson 5, so feel free to just read the code for now.

```python
from qiskit.quantum_info import Statevector

psi = Statevector([0.8, 0.6])
print(psi.probabilities())
psi.seed(7)
counts = psi.sample_counts(1000)
print({str(k): int(v) for k, v in counts.items()})
```

```
[0.64 0.36]
{'0': 650, '1': 350}
```

The first line of output is the exact calculation. The second is 1,000 simulated shots, which land near 640 and 360 without matching them. `seed(7)` makes the random draws repeatable. Without it your counts will differ slightly each time.

Even a million shots only give estimates of |a|^2 and |b|^2. They can't tell you the signs of the amplitudes if you always measure the same way.

How close an estimate gets depends on the number of shots. For a probability p and N shots, the typical error of the measured share is about √(p(1 - p)/N). With p = 0.64 that's about 0.048 for 100 shots and 0.0048 for 10,000 shots. You need 100 times as many shots to get one more correct decimal place. This matters later, when a model's output is itself an estimate from shots and small differences get lost in the scatter.

## The minus sign

Compare |+> with its partner |->:

```
|+> = 0.707|0> + 0.707|1>
|-> = 0.707|0> - 0.707|1>
```

Both give 50/50 when measured directly. They differ in **phase**, the sign (or complex angle) of one amplitude compared with the other. You can bring the difference out with an operation called the Hadamard gate, H, which you'll study in lesson 4. It builds new amplitudes from the sum and the difference of the old ones:

```
new a = (a + b) / √2
new b = (a - b) / √2
```

For |+>, the two parts cancel in the new b, so you get |0> every time. For |->, they cancel in the new a, so you get |1> every time. Two states that looked identical under direct measurement now give opposite results. This is interference on the smallest possible scale.

Only the relative phase matters. Multiplying both amplitudes by -1 gives a state that no measurement can tell apart from the original.

## The Bloch sphere

The **Bloch sphere** is a picture of one qubit's state as a point on a globe. The north pole is |0> and the south pole is |1>. Every point on the equator is an equal superposition, with a 50% chance of each result. |+> and |-> sit on opposite sides of the equator.

Latitude sets the probabilities: the closer a point is to the north pole, the likelier you are to measure 0. Your state 0.8|0> + 0.6|1> lies in the northern half, about 74 degrees down from the north pole. Longitude sets the phase.

The picture has limits. It works for a single qubit whose state is fully known (a **pure state**). Noisy states fall inside the sphere, and two entangled qubits can't be drawn as two arrows that describe them completely. It's a good aid for understanding one-qubit gates, and you'll use it for that.

## Try this

Change the state in the code to `[0.6, 0.8]` and predict both probabilities before you run it. Then try `[0.6, -0.8]`. You should see the same probabilities as before. Finally, run `[0.8, 0.6]` with 10, 100 and 100,000 shots and watch how far the share of zeros strays from 0.64 each time.

=== quick check
Q: A qubit is in the state 0.6|0> - 0.8|1>. What is the chance of measuring 1?
* 64%, since you square the size of -0.8
- 80%, since the amplitude for 1 is 0.8
- It's negative, so 1 is never measured
> Probability is the squared size of the amplitude: 0.8 × 0.8 = 0.64. The sign doesn't change it.

Q: You measure an unknown qubit once and get 0. What do you now know about its earlier state?
- That the state was |0>, because a measurement reads the state
* Only that the amplitude for 0 was not zero
- That 0 was more likely than 1 before the measurement
> A single result can come from any state with some chance of 0, even a small chance. You need many copies to estimate probabilities.

Q: How can |+> and |-> be told apart?
- By measuring each one directly many times and comparing the counts
- They can't, since a minus sign never has any physical effect
* By applying H first and then measuring
> Direct measurement gives 50/50 for both. H turns the relative sign into different results: 0 for |+> and 1 for |->.
