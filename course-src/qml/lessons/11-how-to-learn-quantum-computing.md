---
title: How to Learn Quantum Computing: A Practical Roadmap
slug: how-to-learn-quantum-computing
summary: A staged plan for learning quantum computing after this course, with free resources, three portfolio projects, the kinds of roles that exist and Tanvi's 90-day plan.
seo_title: How to Learn Quantum Computing: A Clear Roadmap
seo_desc: How to learn quantum computing in stages: the maths, Qiskit or PennyLane, core algorithms, free resources, three projects and a 90-day study plan.
keyword: how to learn quantum computing
---
## Learn it in stages

Tanvi Joshi has an answer for the Qubit Club and a longer list of questions than before: why does Grover's circuit work on more qubits, what makes a feature map good, how does error correction protect a state that can't be copied? Prof. Suresh Kulkarni's advice is to take them in an order where each stage gives you the tools for the next.

The first stage is maths. **Linear algebra** matters most: vectors, matrices, matrix multiplication, inner products, eigenvalues and tensor products (the rule that combines two qubits into four amplitudes). You also need complex numbers and basic probability. You don't have to finish a whole textbook before touching code. A good test is whether you can apply H to |0> by hand, then work out the Bell state after the CNOT.

The second stage is one programming library, used until it feels ordinary. This course used Qiskit. PennyLane is another popular choice, built around circuits whose parameters can be trained. Pick one first. The ideas carry over, as this PennyLane version of the Bell state shows (install it with `pip install pennylane`).

```python
import pennylane as qml

dev = qml.device("default.qubit", wires=2)

@qml.qnode(dev)
def bell():
    qml.Hadamard(wires=0)
    qml.CNOT(wires=[0, 1])
    return qml.probs(wires=[0, 1])

print(bell().round(3))
```

```
[0.5 0.  0.  0.5]
```

The four numbers are the probabilities of 00, 01, 10 and 11. PennyLane puts wire 0 on the left of the bit string, the opposite of Qiskit's order. The Bell state reads the same both ways, so the difference doesn't show here, but it will in other circuits.

The third stage is algorithms: the Deutsch-Jozsa algorithm, the quantum Fourier transform, phase estimation, then Shor's period finding, with Grover's search worked out for any number of qubits. For each one, ask where the interference happens and what gets measured at the end. Work through the smallest case by hand, then check your amplitudes against a simulator.

In the fourth stage, choose one area. Quantum machine learning continues lessons 7 to 10. Optimisation studies methods such as QAOA (the quantum approximate optimization algorithm). Error correction is about building reliable logical qubits from noisy physical ones. Quantum-safe security is about cryptography that runs on ordinary computers and is designed to resist quantum attacks.

## Free resources

The Qiskit documentation is the reference for the code in this course, and IBM Quantum Learning has free courses that go further into the theory. PennyLane's demos are worked examples, many of them on quantum machine learning. For the theory in depth, the standard reference is "Quantum Computation and Quantum Information" by Nielsen and Chuang. It's a large textbook, so use it for the chapter you need.

When you start reading research papers, begin with the abstract, figures and conclusion. Then try to reproduce one small result. You'll find out quickly which parts you haven't understood.

## Three portfolio projects

A project shows more than a list of finished videos, especially if you write down what went wrong.

The first is Grover's search on 3 qubits. With one marked item out of 8, the ideal success probability is about 78% after one iteration and about 95% after two. Build it, check both figures, then try a third iteration and explain what you see.

The second is the classifier from lesson 8 on a real small dataset, such as two classes and two features from the Iris data in scikit-learn. Scale the features to angles using the training points only, and compare with logistic regression and an RBF-kernel SVM on the same split. Report all the results, including the ones where the quantum model loses.

The third is a Bell state on real hardware. This needs a free IBM Quantum account and the `qiskit-ibm-runtime` package. An ideal simulator gives only 00 and 11, so the share of 01 and 10 on a device measures its errors. Run it several times and report how much the share varies.

For each project, publish the code with a short note saying what you expected, what happened and what it doesn't prove.

## Quantum computing jobs

The work falls into a few broad kinds. Quantum software developers write libraries, compilers and tools that turn circuits into instructions a device can run, so strong programming matters. Algorithm researchers design and analyse new methods, which usually calls for postgraduate study in physics, maths or computer science. Quantum hardware engineers build and control the devices, drawing on physics and electronics. Quantum-safe security work moves existing systems to post-quantum cryptography, and builds on a background in security.

The field is small and much of it is research, so it makes sense to keep a second strength, such as software engineering or machine learning, alongside it.

## Tanvi's 90-day plan

Tanvi has final-year work too, and plans about an hour a day. The plan narrows the fourth stage to quantum machine learning, because the club has already started there.

| Days | Study | Output |
|---|---|---|
| 1 to 30 | Linear algebra, complex numbers, probability; redo lessons 2 to 4 by hand | Notes working through H, X, Z, RY and CNOT |
| 31 to 60 | Qiskit documentation, algorithms up to phase estimation | 3-qubit Grover project |
| 61 to 90 | PennyLane demos, one QML paper, noise | Iris classifier comparison and Bell state on hardware |

Ninety days at an hour each is about 90 hours. That is enough to build and explain these three projects, and far too little to master the field. On day 90, Tanvi will present the Iris comparison to the Qubit Club and choose the next question from whatever the results leave open.

## Try this

Write your own version of the table with the hours you can really spare in a week. Then do one task from the first row today: apply H to |0> on paper, apply H again, and check that you're back at |0>. Confirm it with `Statevector` in Qiskit.

=== quick check
Q: A learner can run Qiskit examples but can't say why H applied twice returns |0>. What should they study next?
* Linear algebra: how matrices act on vectors
- A second library, so they can compare outputs
- A larger machine, to run the circuit for real
> H is a 2x2 matrix, and multiplying by it twice gives back the starting vector. That is linear algebra, which running examples alone doesn't teach.

Q: In a portfolio project, your quantum classifier scores below logistic regression. What should you do?
- Change the test split until the quantum model wins
* Report both scores and say what they don't prove
- Leave the classical model out of the final write-up
> An honest comparison is the point of the project. Picking a split or hiding a baseline makes the result meaningless.

Q: A bank wants to protect its data against future quantum computers. Which area covers this work?
- Quantum machine learning with trainable circuits
- Quantum hardware engineering of better qubits
* Quantum-safe security with new cryptography
> Post-quantum cryptography runs on ordinary computers and is designed to resist attacks by future quantum computers.
