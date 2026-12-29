---
title: What Is Quantum AI? An Honest Look at Today
slug: quantum-ai
summary: What people mean by quantum AI, how a classical model does on the course dataset, the obstacles quantum machine learning faces and how to read a headline.
seo_title: Quantum AI Explained: What Is Real and What Is Hype
seo_desc: What is quantum AI? See a classical model match our quantum classifiers, learn the limits of quantum machine learning and how to judge headlines.
keyword: quantum ai
---
## What people mean by quantum AI

**Quantum AI** is a loose label. Most often it means quantum machine learning: using quantum circuits as part of a learning system, as in lessons 7 to 9. Sometimes it means the reverse, ordinary AI used to help run quantum computers, for instance by working out which errors occurred from a device's measurements. It also gets stuck on products that have nothing to do with either. If a website offers a "quantum AI" trading app with promised returns, treat it as a scam.

This lesson is about the first meaning. Tanvi Joshi and the Qubit Club have built two quantum models, and both classified all four test points correctly. Before Tanvi reports that to Prof. Suresh Kulkarni, there is one thing left to run.

## The classical comparison

The club's question had two halves: can a quantum circuit classify data, and is it any better than a classical model? Logistic regression is one of the simplest classical classifiers. It draws a straight boundary between two classes. Here it gets the same eight training points and four test points.

```python
import time
import numpy as np
from sklearn.linear_model import LogisticRegression

X = np.array([[0.4, 0.7], [0.7, 0.5], [0.6, 1.0], [0.9, 0.8], [0.5, 0.4], [0.8, 1.1],
              [2.3, 2.5], [2.6, 2.1], [2.2, 2.0], [2.5, 2.6], [2.8, 2.3], [2.1, 2.4]])
y = np.array([1, 1, 1, 1, 1, 1, -1, -1, -1, -1, -1, -1])
train = [0, 1, 2, 3, 6, 7, 8, 9]
test = [4, 5, 10, 11]

start = time.perf_counter()
model = LogisticRegression().fit(X[train], y[train])
pred = model.predict(X[test])
ms = (time.perf_counter() - start) * 1000

print("predicted:", pred)
print("actual:   ", y[test])
print("accuracy:", (pred == y[test]).mean())
print(f"fit and predict: {ms:.1f} ms")
print("sum rule:", ((X[test].sum(axis=1) < 3) == (y[test] == 1)).all())
```

```
predicted: [ 1  1 -1 -1]
actual:    [ 1  1 -1 -1]
accuracy: 1.0
fit and predict: 4.7 ms
sum rule: True
```

Logistic regression also gets 4 out of 4, in a few milliseconds (your timing will differ). The last line checks something even simpler: call a point class 1 if its two features add to less than 3. That rule, written by hand, is right on all four as well.

So Tanvi's verdict has two parts. Yes, a quantum circuit can classify data. On this dataset there is no sign that it does so better than a classical model, and the classical one took less code and less work.

## Why a toy result proves nothing

The two classes sit far apart: every feature in class 1 is at most 1.1, and every feature in class -1 is at least 2.0. Almost any reasonable method will separate them. When all the methods score 100%, the test can't rank them. Lesson 8 showed the same thing from another side: the variational circuit got all 12 signs right before any training, so training lowered the loss without fixing a single wrong answer. One of its four weights couldn't affect the output at all.

Size is the other problem. There are only four test points, so one mistake moves accuracy by 25 percentage points. And two qubits have four amplitudes, which a laptop tracks without effort. An advantage, if one exists, would have to appear on problems too large to simulate this way, and nothing measured on two qubits tells you what happens there.

It would be just as wrong to conclude that quantum models can never win. The experiment can't answer that in either direction.

## The obstacles

Noise comes first. Today's machines make errors in gates and readout, and qubits lose their state quickly, so long circuits return results close to random. Error correction can fix this in principle, but it needs many physical qubits for each reliable logical qubit, and it is still being developed in experiments.

Loading data is the second. A classical dataset has to be written into quantum states by running gates. For large datasets that work can take so long that it cancels a speed-up gained later. Reading the answer out is limited too, since each shot gives only one bit per qubit.

Training is the third. A **barren plateau** is a region where the loss barely changes whichever way you nudge the parameters. Research in 2018 showed that for large, randomly initialised circuits, gradients shrink exponentially as qubits are added. The optimizer then needs an enormous number of shots to tell which way is downhill. Careful circuit design can help, though designs that avoid plateaus are sometimes easy to simulate classically.

The fourth is called **dequantization**. A researcher takes a quantum algorithm that claimed a large speed-up and finds a classical algorithm that does comparably well under the same assumptions about data access. This happened in 2018 to a well-known quantum algorithm for recommendation systems. The bar moves, because a quantum method has to beat the best classical method anyone can find.

## Where it may help later

The most natural place is data that is already quantum: the behaviour of molecules, new materials and measurements from physics experiments. A quantum system is costly to describe with classical numbers in general, and a quantum computer can represent it directly, with no spreadsheet to load first. This is a reasonable research direction. It still has to be demonstrated on useful problems, and no practical quantum advantage has been shown for machine learning.

Will quantum computing replace AI? No. AI is a set of methods for learning from data, and quantum computing is a kind of hardware with its own way of computing. Training and running today's large models is work for classical processors such as GPUs. If quantum processors become useful for AI, the likely shape is a classical system that hands them particular subtasks.

## How to read a headline

When you read that a quantum model "outperformed AI", ask which classical method it was compared with, and whether anyone tuned that method properly. Ask how large the data was and how it was chosen, because data can be constructed to suit a quantum circuit. Ask whether the run was simulated or on real hardware: a noise-free simulation says nothing about noise. Ask for error bars or repeated runs, since a 2-point gap on a small test set can be chance.

Look at the exact claim too. Google's 2019 quantum supremacy result was about a sampling task chosen to be hard to simulate, and later classical simulations narrowed the gap. It was never a claim about machine learning.

## Try this

Make the problem harder. Add the line `X = X + np.random.default_rng(0).normal(0, 0.6, X.shape)` after the data, then run logistic regression again, and your quantum kernel from lesson 9 on the same noisy points. Repeat with seeds 0 to 9 and compare the average accuracy of the two. Write down what you can claim from the result, and what you can't.

=== quick check
Q: A quantum model and a classical model both score 100% on 4 test points. What can you conclude?
- The quantum model is better, as it used qubits
* This test can't tell the two apart
- They would also tie on a million data points
> Both reach the ceiling on a tiny, easy test. It gives no evidence about which is better or how either scales.

Q: A circuit's gradients become tiny as more qubits are added, so training stalls. What is this called?
- Decoherence, where qubits lose their state
- Dequantization, where classical code catches up
* A barren plateau, a flat region of the loss
> A barren plateau is a flat region of the loss where gradients vanish, which leaves the optimizer no clear direction.

Q: A post says a quantum model beat classical AI in a noise-free simulation. Which question matters most next?
* Which classical method was it compared with, and was it tuned?
- Which programming language was used to write the circuits?
- How many colours were used to draw the circuit diagram?
> A win over a weak or untuned baseline means little. The strength of the comparison decides what the result is worth.
