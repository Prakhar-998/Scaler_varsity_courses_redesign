---
title: What Is Quantum Computing?
slug: what-is-quantum-computing
summary: What makes a quantum computer different from an ordinary one, what it could be good for, why it is still hard to build, and the question this course sets out to answer.
seo_title: What Is Quantum Computing? A Plain Introduction
seo_desc: What is quantum computing? Learn how qubits differ from bits, what quantum computers can and cannot do today, and why superposition matters.
keyword: what is quantum computing
---
## Tanvi's question

**Tanvi Joshi** is a final-year B.Tech student in Pune. Tanvi has trained a few machine learning models and keeps seeing headlines about quantum AI. The college has a Qubit Club, guided by **Prof. Suresh Kulkarni**, and at its first meeting of the year Tanvi asks: can a quantum circuit classify data, and is it any better than a classical model?

Tanvi and the club are fictional, but the question is a fair one, and this course answers it with code. Lessons 1 to 6 build the skills: qubits, entanglement, gates, Qiskit and a few algorithms. Lessons 7 to 9 build two quantum classifiers, and lesson 10 compares them honestly with an ordinary one.

## Bits and qubits

**Quantum computing** is computing with objects that follow the rules of quantum physics. An ordinary computer stores everything in bits, and each bit is 0 or 1. A **qubit** (quantum bit) is the quantum version of a bit. Before you measure it, its state can be a weighted combination of 0 and 1. When you measure it, you get a plain 0 or a plain 1.

The weights are called **amplitudes**. You can write a qubit that leans towards 0 like this:

```
state = 0.8 |0>  +  0.6 |1>
```

The symbols |0> and |1> are just labels for the two possible results. To find the chance of each result, square the amplitude. Here that gives 0.64 for 0 and 0.36 for 1, and the two add to 1. So if you prepare this state 100 times and measure each one, you should see about 64 zeros and 36 ones. Amplitudes can also be negative or complex numbers, which ordinary probabilities never are.

Prof. Kulkarni warns the club about one picture early: a coin that has been tossed and is hidden under your hand. That coin is already heads or tails, and you just don't know which. A qubit in the state above can behave in ways a hidden coin can't, because its amplitudes can combine and cancel.

## Three ideas the course builds on

The first idea is **superposition**, the weighted combination you just saw. One qubit has two amplitudes, two qubits have four, and n qubits have 2^n. For 30 qubits that's about 1.07 billion numbers, which is why simulating large quantum systems on a laptop gets hard quickly.

It's tempting to conclude that a quantum computer tries every answer at once. It doesn't work like that. Measuring 30 qubits gives you 30 bits, one result, picked according to the amplitudes. If you spread the amplitude evenly over a billion answers and measure, you get a random one.

The second idea is **interference**. Because amplitudes can be positive or negative, two routes to the same result can add up or cancel out, the way two water waves do. Suppose one route to the answer 1 has amplitude +0.5 and another has -0.5. Together they give 0, so you never see 1. A quantum algorithm is a set of steps arranged so that wrong answers cancel and right answers grow before you measure. Such arrangements are only known for certain kinds of problems.

The third idea is **entanglement**. Two qubits can be in a joint state that can't be described one qubit at a time, so that their measurement results are linked. It doesn't let you send messages between them, as lesson 3 shows.

## How a quantum program runs

Most programs you'll meet in this course follow the same pattern. Every qubit starts in |0>. A sequence of operations, called gates, changes the amplitudes and can entangle the qubits. At the end you measure, and each qubit gives one bit.

One run gives one string of bits, so you usually repeat the whole program hundreds or thousands of times and count the results. An ordinary computer sits around this loop: it sends the circuit, collects the counts and works out what they mean. In the quantum machine learning lessons, it also adjusts the circuit and runs it again.

## What quantum computers could be good for

The most natural job is simulating other quantum things. Molecules and materials obey quantum physics, and describing them exactly on an ordinary computer gets very expensive as they grow. A quantum computer could help chemists study some of them.

Factoring large numbers is another. A large enough quantum computer without errors could do it far faster than any known classical method, which would break some of the encryption used today. No current machine can do this at real key sizes. There are also modest speed-ups for search, and open research on optimisation and machine learning.

They are a poor fit for email, games, video, spreadsheets and most everyday work. Think of a quantum computer as a special processor for a narrow set of problems, used alongside an ordinary one.

## Why it's hard

Qubits are fragile. Stray heat, electromagnetic noise and imperfect control pulses disturb their state. A qubit holds its state only for a short time, called the coherence time, and each operation has a small chance of error. Errors pile up as a program gets longer.

Today's machines are called **NISQ** devices, short for noisy intermediate-scale quantum. They have from tens to over a thousand physical qubits, and their results contain noise. Error correction can fix this by spreading one reliable **logical qubit** across many physical ones. Experiments are making progress, but large error-corrected computers don't exist yet.

So when Tanvi asks whether quantum computing will change machine learning next year, Prof. Kulkarni's answer is that nobody has shown a practical, useful advantage for machine learning. You can still learn how the methods work, run them on a simulator and test the claims yourself. That's the plan.

## Try this

You can feel why shots matter with plain Python or a spreadsheet, no quantum library needed. Draw 100 random numbers between 0 and 1. Count each number below 0.64 as a "0" and the rest as a "1". Note the two counts, then repeat three times, and again with 10,000 numbers. The shares should sit much closer to 64% and 36% in the larger run. This copies only the measurement statistics of one qubit state. It has no interference, which is the part a coin can't imitate.

=== quick check
Q: A quantum program uses 10 qubits. What do you get when you measure all of them once?
- All 1,024 amplitudes, so every candidate answer can be read
* One string of 10 bits, picked according to the amplitudes
- The best answer, since all the options were tried together
> Measurement gives one bit per qubit. The amplitudes only set how likely each string is.

Q: A student describes a qubit as a tossed coin hidden under a hand. What does this picture miss?
- A hidden coin can't give either result with equal chance
- A qubit can be read many times without changing its state
* Amplitudes can cancel each other, unlike probabilities
> A hidden coin is described by ordinary probabilities, which only add. Amplitudes have signs, so they can cancel.

Q: Which task is the most natural fit for a future quantum computer?
* Simulating how electrons behave in a new material
- Loading web pages and playing high quality video
- Storing and searching the photos on your phone
> Materials obey quantum physics, so simulating them is a natural job. Everyday tasks run well on ordinary computers.
