# Brief: write lessons for the free "Quantum Machine Learning: From Qubits to Quantum Classifiers" course

Repo: /Users/prakharjaiswal/varsity-free-courses (a WordPress plugin). This course lives in `course-src/qml/`.
Publisher: Varsity by InterviewBit (Indian ed-tech). Readers: students and freshers (engineering, CS, physics,
maths), developers, data scientists and ML engineers, many in India. They know basic Python and school maths;
assume no physics and no linear algebra beyond what you introduce (vectors, a 2x2 matrix times a vector, complex
numbers only where needed and explained). This is the most error-prone topic in the catalogue: physics must be
correct, code must run exactly as shown, and claims about what quantum computers can do must be honest.

## Your job
Write the lesson files you are assigned into `course-src/qml/lessons/`, using the file names, front matter and
scope below. You create the files.

**First read, closely: `course-src/mcp/lessons/07-build-an-mcp-server.md`, `course-src/evals/lessons/01-what-are-ai-evals.md` and
`course-src/ba/lessons/09-text-to-sql.md`** for voice, how code is introduced and explained, and the quick-check
format.

## FAQ (already done, for reference)
`landing.md` has the course page FAQ, written around searches checked in Ahrefs (India): what is quantum computing
(27k a month), quantum AI (17k), quantum entanglement (14k), quantum computing course (3.9k), qubit (3k), qiskit
(2.7k), superposition (1.8k), bloch sphere (1.3k), quantum machine learning (1.2k), quantum computing jobs (800),
shor's algorithm (700), quantum supremacy (600), quantum gates (500), grover's algorithm (400). Lessons don't need
a FAQ, but should answer these naturally where their scope covers them.

## Voice
- Plain, direct English. Short sentences mixed with medium ones. Contractions are fine.
- Concrete before abstract: show the actual state vector with numbers, the circuit, the code and its real output.
  Numbers in examples should be small and checkable.
- Explain the *why*: what goes wrong with the common wrong idea ("a qubit is 0 and 1 at once so it tries every answer",
  "entanglement sends signals faster than light", "quantum AI is already better").
- Prose first. A table or numbered list only where it really helps. No bullet walls. No heading with only one or
  two sentences under it. Bold only a term being defined, once.
- Honest about trade-offs and limits: today's quantum computers are small and noisy, and most quantum ML
  has no proven advantage over classical methods.
- End the body with a short "Try this" exercise doable on a laptop: usually a small change to the lesson's code.
- 1,000-1,400 words of body per lesson, code included (excluding the quick check).

## Banned (these make text read as AI-written; the owner checks for them)
- Words: delve, landscape, tapestry, seamless, robust, leverage, crucial, pivotal, harness, elevate, embark,
  realm, unlock, game-changer, journey, testament, showcase, foster, meticulous, intricate, multifaceted,
  holistic, ever-evolving, genuinely, truly, quietly, "in today's world", "it's important to note", "it's worth
  noting", "in conclusion", "in summary", furthermore, moreover, additionally, notably, supercharge, streamline,
  synergy, "north star" (use "main metric").
- Em dashes. Use a comma, colon, full stop or brackets.
- "Not just X, but Y", "It's not X, it's Y", "X rather than Y" more than once per lesson, "Not a X. A Y."
- Reveals and faux insight: "Here's the thing", "The truth is", "The key insight:", colon reveals.
- Hedge-only disclaimers; habitual triplets; rhetorical questions answered at once; summary paragraphs that
  repeat the section; a one-line "deep" closing sentence; signpost lines that only bridge to the next section;
  things acting like people ("the data tells us", "the roadmap wants"); hype.
- Invented statistics, salary figures, market sizes, quotes. Real scientists may be named only as the names of
  algorithms or results (Shor, Grover, Bloch sphere). Numbers in examples must be correct.

## Code: run everything, paste real output
- A Python environment is ready: `/private/tmp/claude-501/s/506047143176/scratchpad/qenv/v/bin/python` with
  qiskit 2.6.3, numpy, scipy, scikit-learn and pennylane 0.45.1. Put scratch scripts only in
  `/private/tmp/claude-501/s/506047143176/scratchpad/qtest/` and run them with `python -I script.py`.
- Every code block in a lesson must be run exactly as printed, and any output shown must be the real output
  (counts from a sampler vary: fix `seed=` so they are reproducible, and say that numbers will differ slightly
  without a seed). Each block should be complete enough to run on its own, or say clearly it continues the
  previous block.
- Qiskit 2.x API (checked): `from qiskit import QuantumCircuit`; `from qiskit.circuit import Parameter,
  ParameterVector`; `from qiskit.primitives import StatevectorSampler, StatevectorEstimator`;
  `from qiskit.quantum_info import Statevector, SparsePauliOp`.
  Sampling: `qc.measure_all()`, then `StatevectorSampler(seed=7).run([qc], shots=1000).result()[0].data.meas.get_counts()`
  (the register made by `measure_all` is called `meas`). Expectation values:
  `StatevectorEstimator().run([(circuit, SparsePauliOp("IZ"), values)]).result()[0].data.evs`.
  There is no `execute()` and no `Aer` import in this setup; don't use them. `qc.draw()` prints a text diagram
  (paste the real one).
- Traps to handle and, where useful, teach: (1) Qiskit orders qubits little-endian: in the bitstring `'01'` qubit 0
  is the rightmost bit, and `SparsePauliOp("IZ")` measures Z on qubit 0. (2) `circuit.parameters` are sorted by
  name, so `w` comes before `x`; bind values with a dict `{x: x_values, w: w_values}`, not a concatenated list.
- Running on real IBM Quantum hardware: mention only that it needs a free IBM Quantum account and the
  `qiskit-ibm-runtime` package, and that results include noise; no account steps, no plan or queue details.

## Accuracy (December 2026)
- Physics: a qubit's state is a|0> + b|1> with complex amplitudes and |a|^2 + |b|^2 = 1; measurement gives 0 with
  probability |a|^2 and the state collapses; you can't read the amplitudes from one measurement; n qubits have 2^n
  amplitudes but measuring gives only n bits, so "tries every answer at once" is wrong: algorithms use
  interference to raise the probability of right answers. Entanglement gives correlated results but can't send
  information faster than light (no-signalling); no-cloning. Bloch sphere: only for one qubit, pure states.
- Hardware today: noisy devices (NISQ: noisy intermediate-scale quantum), from tens to over a thousand physical
  qubits, errors and short coherence times; error correction needs many physical qubits per logical qubit and is
  progressing in experiments; no named machines, qubit counts or company roadmaps except: Google's 2019 quantum
  supremacy claim on a sampling task (later classical simulations narrowed the gap). Use "quantum advantage" for
  a quantum computer doing a useful task better than the best classical method; say no practical, useful quantum
  advantage has been shown for machine learning.
- Algorithms: Grover (1996) gives a quadratic speed-up for unstructured search (about sqrt(N) steps instead of N);
  on 2 qubits (N=4) one Grover iteration finds the marked item with probability 1 in the ideal case. Shor (1994)
  factors integers in polynomial time on a large error-corrected quantum computer, which would break RSA; no
  machine today can do this for real key sizes; post-quantum cryptography standards were published by NIST in
  2024. Explain Shor conceptually (period finding), no code.
- QML: four combinations (classical or quantum data, classical or quantum algorithm); most work is classical data
  on quantum circuits; data must be encoded (angle encoding: one feature as a rotation angle); variational
  circuits trained by a classical optimizer in a hybrid loop; quantum kernels (fidelity |<phi(x)|phi(x')>|^2) used
  in a classical SVM with a precomputed kernel. Known problems: barren plateaus (gradients vanish as circuits
  grow, shown in 2018 research), noise, the cost of loading data, and "dequantization" (classical algorithms
  matching some claimed quantum speed-ups, e.g. for recommendation systems in 2018). Where it might help later:
  data that is already quantum (chemistry, materials, physics experiments). Always say small examples prove
  nothing about advantage.
- Careers (lesson 11): no salaries, no employer names, no hiring statistics. Skills: linear algebra, probability,
  Python, Qiskit or PennyLane, reading papers; resources may name the free Qiskit documentation and IBM Quantum
  Learning, PennyLane's demos, and the textbook by Nielsen and Chuang ("Quantum Computation and Quantum
  Information") as the standard reference. Roles described generally (quantum software, algorithms research,
  quantum hardware engineering, quantum-safe security).
- Markdown that build.py understands: `##`/`###` headings, paragraphs, **bold**, *italic*, `code`, fenced blocks
  (```python for code, ``` for output), ordered/unordered lists, pipe tables, `> ` blockquotes. No HTML, no LaTeX:
  write states as |0>, |1>, |+>, amplitudes like 1/√2 ≈ 0.707, and use plain text or code blocks for maths. No
  FAQ section.

## The running thread (lessons 1-11; introduce it in lesson 1)
**Tanvi Joshi** (fictional), a final-year B.Tech student in Pune, and the college's Qubit Club, guided by
**Prof. Suresh Kulkarni**, try to answer one question across the course: can a quantum circuit classify data, and
is it any better than a classical model? Refer to people by name, never "he" or "she". Lessons 1-6 build the
skills (qubits, entanglement, gates, Qiskit, algorithms); lessons 7-9 answer the question with code; lesson 10
gives the honest verdict; lesson 11 is Tanvi's plan for learning further.
The dataset for lessons 7-9 (use exactly this, features already scaled to radians):
```python
import numpy as np
X = np.array([[0.4, 0.7], [0.7, 0.5], [0.6, 1.0], [0.9, 0.8], [0.5, 0.4], [0.8, 1.1],
              [2.3, 2.5], [2.6, 2.1], [2.2, 2.0], [2.5, 2.6], [2.8, 2.3], [2.1, 2.4]])
y = np.array([1, 1, 1, 1, 1, 1, -1, -1, -1, -1, -1, -1])
train = [0, 1, 2, 3, 6, 7, 8, 9]
test = [4, 5, 10, 11]
```
Checked models that work on it (use these or very close ones, and report the real results you get):
- Variational classifier: 2 qubits; encode with `ry(x[0], 0)`, `ry(x[1], 1)`; trainable `ry(w[0], 0)`,
  `ry(w[1], 1)`, `cx(0, 1)`, `ry(w[2], 0)`, `ry(w[3], 1)`; output = expectation of `SparsePauliOp("IZ")`; loss =
  mean squared error on the train points; `scipy.optimize.minimize(..., method="COBYLA", options={"maxiter": 150})`
  from `np.full(4, 0.1)`. It reaches a train loss near 0.02 and classifies all 4 test points correctly.
- Quantum kernel: feature map `ry(x0, 0); ry(x1, 1); cx(0, 1); ry(x0, 1)`, kernel = |<phi(a)|phi(b)>|^2 via
  `Statevector`, `sklearn.svm.SVC(kernel="precomputed")`; all 4 test points correct.
- Lesson 10 must show that a classical model (e.g. `sklearn.linear_model.LogisticRegression`) also gets all 4
  right on this easy data, in milliseconds: the honest point is that this dataset can't show any advantage.

## Lessons (file, front matter, scope)
Front matter format (exactly these keys):
```
---
title: ...
slug: ...
summary: one or two sentences
seo_title: under 60 characters, contains the keyword
seo_desc: 140-155 characters
keyword: ...
---
```
Module 1, Quantum computing basics
1. `01-what-is-quantum-computing.md`, slug `what-is-quantum-computing`, keyword "what is quantum computing". Bits vs
   qubits in plain words; what quantum computers are good for (simulating molecules and materials, some
   optimisation and search, factoring in future) and not (email, games, most everyday work); why it's hard
   (noise, NISQ); the three ideas the course builds on: superposition, entanglement, interference; introduce Tanvi,
   the Qubit Club and the question. No code.
2. `02-qubits-and-superposition.md`, slug `qubit`, keyword "qubit". State as a|0> + b|1>, probabilities, the
   normalisation rule with numbers (|+> = 0.707|0> + 0.707|1>, a 0.8/0.6 example: 64%/36%); measurement and
   collapse; why one measurement can't reveal amplitudes (repeat many times: shots); phase and the minus sign
   (|+> vs |->) as a hint of interference; the Bloch sphere in words (north |0>, south |1>, equator superpositions).
   A short Qiskit `Statevector` example is allowed but installation is lesson 5: if you include code, keep it to a
   few lines and say setup comes in lesson 5.
3. `03-quantum-entanglement.md`, slug `quantum-entanglement`, keyword "quantum entanglement". Two qubits: four
   amplitudes; product states vs the Bell state (|00> + |11>)/√2; measuring one tells you the other; why that
   doesn't send messages (each side alone sees random 50/50); no-cloning; why entanglement matters for algorithms
   and QML (correlations a product of single qubits can't make). Myths corrected. Code optional, as in lesson 2.
Module 2, Quantum circuits with Qiskit
4. `04-quantum-gates.md`, slug `quantum-gates`, keyword "quantum gates". Gates as operations on the state: X
   (flip), H (superposition), Z (phase flip), RY(theta) (rotation, with the probability formula cos^2(theta/2) for
   0), CNOT (entangles: H then CNOT makes the Bell state); X and H as 2x2 matrices applied to |0> step by step;
   circuit diagrams read left to right; measurement at the end; reversibility. Short Qiskit snippets that build
   circuits and show `Statevector` results (say installation is in lesson 5, or show `pip install qiskit` once).
5. `05-qiskit-tutorial.md`, slug `qiskit-tutorial`, keyword "qiskit tutorial". Install (`pip install qiskit`,
   Python 3.10+), first circuit, `qc.draw()` output, `StatevectorSampler` with shots and seed, counts for H
   (about 50/50) and the Bell state (only 00 and 11), the little-endian bit order trap, `Statevector` for exact
   amplitudes vs sampling for counts; simulators vs real hardware (noise: a few 01/10 counts would appear; IBM
   Quantum mentioned in one or two sentences, as in the Code section). Full runnable examples with real output.
6. `06-quantum-algorithms.md`, slug `grovers-algorithm`, keyword "grover's algorithm". Grover's search on 2 qubits
   marking |11> (H on both, oracle as CZ, diffuser), run in Qiskit, counts show 11 every time in the ideal case;
   sqrt(N) idea and what "unstructured search" means; Shor's algorithm explained (period finding, why it threatens
   RSA, why it can't run today, post-quantum cryptography); quantum supremacy vs quantum advantage, honestly.
Module 3, Quantum machine learning
7. `07-quantum-machine-learning.md`, slug `quantum-machine-learning`, keyword "quantum machine learning". What QML
   is; the four combinations; encoding classical data (angle encoding with the dataset's first point, shown as a
   circuit and its statevector); the hybrid loop (quantum circuit gives a number, classical optimizer updates
   parameters); variational models vs kernel methods (the next two lessons); the dataset introduced and plotted
   in words or a small table; what to expect honestly.
8. `08-variational-quantum-classifier.md`, slug `variational-quantum-classifier`, keyword "quantum neural network".
   Build the variational classifier step by step in Qiskit: encoding, trainable layer, observable, prediction =
   sign of the expectation, loss, COBYLA training, test accuracy; the parameter-order trap (bind with a dict);
   why people call it a "quantum neural network" and how it differs from a real neural network; what a deeper
   circuit would add and cost (barren plateaus named, explained in lesson 10). Full code with real output.
9. `09-quantum-kernels.md`, slug `quantum-kernels`, keyword "quantum kernel". Kernels in classical ML in plain
   words (a similarity score; SVM uses only those); quantum kernel = overlap of two encoded states; compute the
   kernel matrix with `Statevector`, train `SVC(kernel="precomputed")`, test; show part of the kernel matrix;
   on hardware the overlap would be estimated from shots (swap test or compute-uncompute named briefly); cost of
   n^2 kernel entries. Full code with real output.
Module 4, Quantum AI today and your next steps
10. `10-quantum-ai.md`, slug `quantum-ai`, keyword "quantum ai". What people mean by "quantum AI"; Tanvi's verdict:
    the classical LogisticRegression comparison in code with real output; why a toy result proves nothing; known
    obstacles (noise, data loading, barren plateaus, dequantization) in plain words; where QML may help (quantum
    data, chemistry, materials); how to read a quantum AI headline (questions to ask: compared with which classical
    method? on what data size? simulated or real hardware? with error bars?); will quantum computing replace AI
    (no; different jobs; may work alongside).
11. `11-how-to-learn-quantum-computing.md`, slug `how-to-learn-quantum-computing`, keyword "how to learn quantum
    computing". A roadmap in stages (maths: linear algebra and probability; Qiskit or PennyLane; algorithms; one
    area: QML, optimisation, error correction or quantum-safe security); free resources as listed in Accuracy;
    three portfolio projects (e.g. Grover on 3 qubits, the classifier on a real small dataset with an honest
    classical comparison, running a Bell state on real hardware and measuring the noise); quantum computing jobs
    described generally; end with Tanvi's 90-day plan. No paid programme promotion in the text.

## Quick check (end of each file)
Exactly this format, 3 questions:
```
=== quick check
Q: question text
- wrong option
* right option
- wrong option
> one or two sentences on why the right one is right
```
- Exactly 3 options, one right (`*`), wrong ones plausible to someone who skimmed (use the common myths).
- Options about the same length (right one at most 1.3x the average of the wrong ones, and the longest in at
  most one of the three questions). Vary the right answer's position across the three questions.
- Test an idea from this lesson applied to a small new case. Blank line between questions.

## Check your work
Run `python3 course-src/qml/qc_check.py <file>` on each file and fix everything it reports until it prints OK.
Also search your file for "streamline", "supercharge", "synergy" and "north star". Re-run every code block one last
time after your final edit and confirm the printed output in the lesson matches. Check every probability and
amplitude sum. Don't run build.py, don't touch other files, don't commit. Then re-read each lesson once as a
sceptical physicist and editor: cut filler, fix anything imprecise.

## Report back (short)
Per lesson: word count, checker output, code blocks run (yes/no), any number or fact other lessons must match,
anything you were unsure of.
