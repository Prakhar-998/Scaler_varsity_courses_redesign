---
title: What Is Prompt Engineering?
slug: what-is-prompt-engineering
summary: What a prompt is, what prompt engineering means, why small changes in wording change the answer, and where the skill is used at work.
seo_title: What Is Prompt Engineering? Meaning and Simple Examples
seo_desc: What is prompt engineering? A plain explanation with before and after examples, why wording changes AI answers, and where the skill is used at work.
keyword: what is prompt engineering
---
## Prompt engineering in plain words

A **prompt** is whatever you give an AI model to work with: your question, your instructions, and any text you paste in with them. When you type "explain recursion" into ChatGPT, Claude or Gemini, those two words are the prompt. So is a three-page message with your resume, a job description and a list of things you want changed.

**Prompt engineering** is writing and improving prompts until the model reliably gives you what you need. "Engineering" can sound grand for typing in a box. The word fits because of the method: you try a prompt, look at what comes back, work out why it missed, change something and try again. If the prompt will be used many times, you also test it on many inputs before you trust it.

No code is needed. You need to be able to say clearly what you want, which is harder than it sounds.

## The same request, asked twice

Say you want to ask your college placement cell for more time to submit a form. A first attempt might look like this:

```text
Write an email asking for an extension.
```

And the kind of answer you'd get:

```text
Subject: Request for Extension

Dear [Recipient's Name],

I hope this email finds you well. I am writing to request an
extension for [task/project]. Due to [reason], I have been
unable to complete it by the original deadline of [date].

I would be grateful if you could grant me an additional
[number] days.

Best regards,
[Your Name]
```

Nothing here is wrong. It just isn't much use. Six blanks are left for you to fill, and the tone is a guess. Now try again with what the model was missing:

```text
Write an email to Ms Iyer at my college placement cell. The
internship registration form is due this Friday. I need until
Monday because my marksheet correction is still pending at the
exam office, which has promised it by Saturday. Keep it under
90 words, polite and direct, with no flattery. My name is Rahul,
final year, mechanical engineering.
```

```text
Subject: Extension request for internship registration form

Dear Ms Iyer,

I'm Rahul, a final-year mechanical engineering student. The
internship registration form is due this Friday, but my
marksheet correction is still pending with the exam office. They
have promised it by Saturday.

Could I submit the form by Monday instead?

Thank you,
Rahul
```

You can send this one. The model didn't become smarter between the two attempts. It got the recipient, the deadline, the reason, the length and the tone, so it had far less to guess.

## Why wording changes the answer

A language model works by continuing the text it's given. It reads your prompt and produces what is likely to come next, a small piece at a time. Lesson 2 explains this properly, but one consequence matters right away: the model only has what's on the page. It can't see your inbox, and it doesn't know that Ms Iyer prefers short messages or that Friday's deadline is real.

A colleague who got "write an email asking for an extension" would ask, "To whom? For what?" A chat model will usually just answer, filling each gap with the most ordinary choice. That's why vague prompts produce bland, general text: the average email to an average recipient.

You can change this by inviting questions. Add one line:

```text
Before you write, ask me anything you need to know.
```

The model will now typically ask who the email is for, what the deadline is and why you need more time. This is a good habit when you aren't sure yet what matters.

Wording also sets the register. "Fix my code" and "Find the bug, explain it to a first-year student, and change as little as possible" can get quite different answers from the same model on the same code. The first leaves the model free to rewrite everything, and sometimes it will.

## Where people use it

The most familiar place is **chat**: you type, read and follow up. Here a weak prompt costs little, because you're there to correct it.

Prompts also sit inside **apps**. When a shopping site summarises reviews or a bank's help page suggests an answer, someone wrote a prompt that runs thousands of times on text they never see. That prompt has to cope with angry messages, spelling mistakes, two languages in one sentence and questions nobody planned for.

Then there are **agents**, programs where a model picks actions and uses tools to reach a goal, such as searching files or looking up an order. Their instructions and tool descriptions are prompts too. A vague line there can lead to a wrong action, which is more serious than a wrong sentence.

## Prompt engineering and context engineering

You'll also hear the newer term **context engineering**. Prompt engineering is mostly about the wording of your request. Context engineering is deciding everything the model sees: the instructions, a few examples, documents it should rely on, earlier messages and results from tools. In the email above, adding the marksheet detail was already a small piece of it. The two overlap heavily, and in real products you do both. Lesson 9 goes into context in depth.

## What this course covers

The first three lessons explain how prompts work: what the model does with your text and what a good prompt contains. The next three teach the core techniques, which are giving examples, asking for reasoning and writing system prompts. Lessons 7 to 9 are about building with prompts, and the last three cover testing, safety and careers.

Some limits, so your expectations are right. A better prompt can't give a model facts it has never seen and you haven't supplied. It won't make every answer correct. And much of the advice online about magic phrases is out of date, because current models understand ordinary language well. Clear context and a clear task do most of the work.

## Try this

Open any chat model and ask for something you need this week, in one short line, the way you'd normally type it. Save the answer. Then start a new chat and ask again, adding who it's for, why you need it, how long it should be and one thing to avoid. Put the two answers side by side and mark each sentence in the first one that was a guess. In a third chat, send your short line with "ask me what you need to know first" added, and see whether its questions match what you put in the long version.

=== quick check
Q: A friend's prompt "suggest a study plan" returns a very general plan. What is the most useful change?
- Ask the model to try harder and give its best answer
* Add the exam, the date, weak topics and daily hours
- Send the same line again until a better plan appears
> The plan was general because the model had to guess everything. Facts about the person remove those guesses.

Q: Why does a chat model often answer a vague request without asking what you meant?
- It has already looked up your details before replying
- It is unable to write questions back to the person using it
* It continues your text and fills gaps with likely choices
> The model can ask questions, especially if you invite it to. By default it tends to fill gaps with ordinary guesses and answer.

Q: Which prompt needs the most careful testing?
* One inside an app that replies to thousands of users
- One you type to get dinner ideas for this evening
- One you use to rephrase a single message to a friend
> A prompt inside an app runs on inputs nobody reads in advance. In a chat you can spot a bad answer and follow up.
