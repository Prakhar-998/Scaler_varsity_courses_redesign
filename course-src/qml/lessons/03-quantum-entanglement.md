---
title: Quantum Entanglement, Explained Without Myths
slug: quantum-entanglement
summary: Two qubits have four amplitudes, and some of their states can't be split into one state per qubit. See what entanglement does, and why it can't send messages.
seo_title: Quantum Entanglement Explained With Numbers
seo_desc: Quantum entanglement explained with numbers: the Bell state, correlated results, why it can't send messages, no-cloning and why algorithms need it.
keyword: quantum entanglement
---
## Two qubits, four amplitudes

With two bits there are four possibilities: 00, 01, 10 and 11. A two-qubit state has one amplitude for each:

```
a|00> + b|01> + c|10> + d|11>
```

As with one qubit, the squares of the sizes add to 1, and each square is the probability of reading that pair. In |01>, take the digits as "left qubit 0, right qubit 1". (Qiskit numbers its qubits from the right, which lesson 5 covers.)

## Product states

Sometimes a two-qubit state is just two separate qubits written together. Put the left qubit in |+> and the right one in |+>, and multiply the amplitudes:

```
|+>|+> = 0.5|00> + 0.5|01> + 0.5|10> + 0.5|11>
```

Each outcome has probability 0.25. This is a **product state**: each qubit has its own state, and the results are independent. Learning that the left qubit gave 1 tells you nothing about the right one.

Prof. Kulkarni gives the club a quick test. A two-qubit state is a product state exactly when a × d equals b × c. Here both are 0.25.

## The Bell state

Now take this state:

```
(|00> + |11>) / √2  =  0.707|00> + 0.707|11>
```

It's one of the four **Bell states**. The amplitudes for 01 and 10 are zero. Apply the test: a × d = 0.707 × 0.707 = 0.5, while b × c = 0. They differ, so no choice of two single-qubit states can produce it. A state like this is **entangled**: the pair has a definite state, but neither qubit has a definite state of its own.

Give one qubit to Tanvi and the other to Prof. Kulkarni. Each result on its own is random. But whenever Tanvi reads 0, Kulkarni reads 0, and whenever Tanvi reads 1, so does Kulkarni. You can simulate 1,000 pairs with Qiskit (setup is in lesson 5):

```python
import numpy as np
from qiskit.quantum_info import Statevector

bell = Statevector(np.array([1, 0, 0, 1]) / np.sqrt(2))
print(bell.probabilities().round(3))
bell.seed(7)
counts = bell.sample_counts(1000)
print({str(k): int(v) for k, v in counts.items()})
```

```
[0.5 0.  0.  0.5]
{'00': 502, '11': 498}
```

The two results don't have to be equally likely. In the state 0.8|00> + 0.6|11>, you read 00 with probability 0.64 and 11 with probability 0.36. If Tanvi measures first and gets 0, the pair is now |00>, so Kulkarni is certain to get 0. If Tanvi gets 1, the pair is |11>. In a product state such as |+>|+>, measuring one qubit leaves the other exactly as it was.

## Isn't that just two matching envelopes?

Tanvi objects: put matching cards in two sealed envelopes, both "0" or both "1", and you get the same table. For this one measurement, that's right.

The difference shows when you measure in another way. Apply the Hadamard gate H from lesson 2 to both qubits before reading them. The Bell state still gives only 00 or 11, because applying H to both leaves this particular state unchanged. The envelope version behaves differently. A qubit that is already |0> or |1> turns into a 50/50 result under H, separately for each side, so all four pairs appear about 25% of the time each.

Entangled pairs stay correlated in ways that pre-written cards can't copy. Physicists have tested this with more measurement settings (Bell tests), and the results agree with quantum theory.

## Why you can't send a message with it

A common claim is that measuring one qubit instantly signals the other, faster than light. It doesn't send anything you can use.

Tanvi can't choose whether the result is 0 or 1. Kulkarni, looking only at one qubit, sees a random 50/50 stream. That stays true whatever Tanvi does to the other qubit: measure it, apply a gate, or leave it alone. The match only shows up when the two lists of results are compared, and sending a list needs an ordinary channel such as a phone call, which is no faster than light. This is called **no-signalling**.

## No-cloning

Could Kulkarni get round this by making many copies of the qubit and studying them? No. The **no-cloning theorem** says no operation can copy an arbitrary unknown quantum state. You can copy a qubit you know is |0> or |1>. A single procedure that works for every state, including |+> and 0.8|0> + 0.6|1>, is impossible.

This also explains why you can't back up a qubit halfway through a program the way you'd save a variable. Quantum error correction has to protect information without copying the state.

## Why entanglement matters for algorithms

A product state of n qubits needs only 2n amplitudes to describe, two per qubit. A general state needs 2^n. For 20 qubits that's 40 numbers against 1,048,576. If a program never creates entanglement, an ordinary computer can follow it cheaply one qubit at a time, so it offers no large speed-up.

Entanglement alone isn't enough, though. Some circuits create plenty of it and can still be simulated efficiently on a classical computer.

In quantum machine learning, gates that entangle qubits let a circuit's output depend on features in combination. In the Bell state, the results are tied together in a way that two independent qubits can't produce. Whether this helps a model on a given dataset is a separate question, and you have to measure it. Tanvi writes that on the club's whiteboard before moving to gates.

## Try this

Use the a × d = b × c test on paper for these three states: all four amplitudes 0.5; amplitudes 0.707, 0.707, 0, 0; and 0.707, 0, 0, -0.707. Decide which are entangled, and for each product state write down the two single-qubit states. Then run the second one in the code by changing the list to `[1, 1, 0, 0]`.

=== quick check
Q: Two qubits have amplitudes 0.5 for 00, 01 and 10, and -0.5 for 11. Are they entangled?
- No, because all four outcomes are equally likely to appear
* Yes, since a × d and b × c are not equal
- No, because only the Bell state counts as entangled
> Here a × d = -0.25 and b × c = 0.25. Equal probabilities don't make a state a product state, because signs matter.

Q: Tanvi and Kulkarni share a Bell pair. Tanvi applies a gate to Tanvi's qubit. What does Kulkarni see on Kulkarni's qubit alone?
* Still a random 50/50 mix of results
- A result that now copies Tanvi's gate choice
- A steady 0, which shows that a gate was used
> Nothing done to one side changes the statistics seen on the other side alone, so no message gets through.

Q: A friend plans to copy an unknown qubit 1,000 times and measure the copies. What is wrong with the plan?
- Copying works, but the copies would all be in the state |0>
- It works only if the unknown qubit is entangled first
* No operation can copy an arbitrary unknown state
> The no-cloning theorem rules out a general copier. To get statistics, the source has to prepare the state again each time.
