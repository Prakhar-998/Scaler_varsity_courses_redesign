---
title: Integrating With Customer Systems
slug: integrating-with-customer-systems
summary: How to connect an AI assistant to a customer's APIs, covering authentication, rate limits, timeouts, retries, caching, webhooks and what to do when their system fails.
seo_title: API Integration With Customer Systems: An FDE Guide
seo_desc: API integration for forward deployed engineers: authentication, rate limits, timeouts, retries, caching and webhooks, with a short Python example.
keyword: api integration
---
## Where the real work is

**API integration** is making your software exchange data reliably with a system someone else controls. The word "reliably" carries most of the effort. Calling an endpoint once from your terminal takes ten minutes. Making it behave at 9:30 on a Monday, when twelve support agents are asking about late trucks and the vendor's server is slow, takes much longer.

Sahyadri's assistant needs two tool calls. One asks the transport management system (TMS) about a shipment: its status, its truck, its planned arrival. The other asks the GPS vendor where that truck is. The delay sheet from lesson 7 supplies the reason. If any of the three is missing or stale, the draft reply has to say so or go to a person.

Before writing code, make one request to each API by hand and read the raw response. Documentation is often a version behind. You may find that the arrival time has no time zone, that a cancelled shipment still shows "in transit", or that the truck number is formatted differently in the two systems. Those mismatches are cheap to find now.

## Authentication and rate limits

Each API will have its own way of checking who you are, usually an API key or a short-lived token. Ask for a separate, read-only credential for the assistant. If it borrows an employee's login, it breaks the day that person changes their password or leaves, and nobody can tell from the logs whether a request came from the person or the software. Keep secrets in environment variables or the customer's secret store, never in the code or the prompt.

A **rate limit** is the number of requests a provider lets you make in a given period. Sahyadri's GPS vendor has one. Suppose yours allows 60 requests a minute. That sounds plenty until you remember that other software at Sahyadri may share the same quota, and that a script refreshing all 300 trucks would use five minutes' worth in one go. Fetch only the truck you've been asked about. When you go over, a well-behaved API returns status 429, sometimes with a `Retry-After` header telling you how long to wait.

## Timeouts, retries and caching

A call without a sensible timeout can hang for a very long time, and the support agent just sees a spinner. Decide how long an answer is worth waiting for and stop there.

Retry only the failures that might fix themselves: a dropped connection, a timeout, a 429, or a server error in the 500s. A 401 means your credential is wrong and a 404 usually means the ID doesn't exist, so asking again changes nothing. Wait a little longer after each attempt (**exponential backoff**) and add a bit of randomness, so that twelve requests that failed together don't all come back together. Retrying is safe here because these calls only read. Retrying a call that creates or changes something can do it twice.

A **cache** keeps a recent response so you don't have to ask again. If three customers ask about parts on the same truck within two minutes, one GPS call can serve all three.

This uses only the standard library. The URL and the bearer token header are placeholders, so check how your API expects its credential.

```python
import json
import random
import time
import urllib.error
import urllib.request

def get_json(url, token, tries=3, timeout=5):
    request = urllib.request.Request(
        url, headers={"Authorization": f"Bearer {token}"})
    for attempt in range(1, tries + 1):
        wait = 2 ** (attempt - 1) + random.random()
        try:
            with urllib.request.urlopen(request, timeout=timeout) as reply:
                return json.load(reply)
        except urllib.error.HTTPError as err:
            if err.code != 429 and err.code < 500:
                raise  # wrong token or ID: retrying won't help
            asked = err.headers.get("Retry-After", "")
            if asked.isdigit():
                wait = int(asked)
        except (OSError, ValueError):
            pass  # network trouble, or a reply that isn't JSON
        if attempt == tries or wait > 10:
            return None  # give up and let the caller hand off
        time.sleep(wait)

CACHE = {}  # url -> (time fetched, data)

def get_cached(url, token, max_age=120):
    hit = CACHE.get(url)
    if hit and time.time() - hit[0] < max_age:
        return hit[1]
    data = get_json(url, token)
    if data is not None:
        CACHE[url] = (time.time(), data)
    return data
```

When `get_json` returns `None`, don't pass an empty result to the model and hope. Tell it plainly that the location is unavailable, or hand off. Show the time of every location in the reply too. "Near Kolhapur at 9:12 am" stays true even if it's a few minutes old, while "is near Kolhapur" may not.

## Webhooks or polling

**Polling** means asking the other system at intervals whether anything has changed. A **webhook** is the reverse: the other system calls a URL of yours when something happens.

Webhooks are fresher and waste fewer requests, but you need an endpoint their system can reach, a way to verify that calls are genuine, and a plan for missed or repeated events. Polling is cruder and much easier to set up and debug. Sahyadri's assistant only needs data when someone asks, so fetching on demand with a short cache is enough for the first version. If the team later wants alerts the moment a truck stops, look at webhooks then, if the vendor offers them.

## When their system is the problem

Sometimes the integration is correct and the data is still wrong. The GPS unit on a truck has been dead since Tuesday. The TMS marks a shipment dispatched when the paperwork is printed, hours before the truck leaves the Chakan warehouse. The assistant will repeat these errors with great confidence, and you'll be the one blamed.

Gather evidence before raising it: the shipment ID, the time, what the API returned and what actually happened. "Your data is bad" starts an argument. "For these six shipments, dispatch time was recorded before loading finished" gets a meeting with someone who can change the process. Meanwhile, make the assistant honest about the gap, for example by handing off when the last GPS ping is older than a limit the ops team chooses.

Put it in writing as well, with an owner and a date. You can work around a slow API with timeouts and caching. You can't code your way out of a truck with a dead tracker, and the customer should know that before go-live.

## Try this

Pick any public API that's free to call and fetch one record with `get_json` (drop the header if it needs no key). Then break it on purpose: use a hostname that doesn't exist, set the timeout to 0.001 seconds, and ask for an ID that isn't there. Note which failures retry, which raise at once and what the user of your assistant would see in each case.

=== quick check
Q: The TMS returns status 401 to your assistant's request. What should the code do?
- Retry three times, waiting longer after each one
- Serve an older cached reply and stay quiet about it
* Stop retrying and report a credential problem
> A 401 means the credential was rejected. Sending the same one again gets the same answer, so someone has to fix it.

Q: Many agents ask about the same truck, and the GPS vendor starts returning 429. What helps most?
* Cache each truck's location for a short while
- Raise the timeout so that each call can wait longer
- Refresh every truck in the fleet once a minute
> A 429 means you're sending too many requests. A short cache answers repeat questions without a new call.

Q: The GPS API responds normally, but one truck's last ping is two days old. What should the assistant do?
- Report that position as where the truck is now
* Show how old the ping is and hand off to a person
- Retry the call until a newer position comes back
> The API works and the data is stale. Retrying won't create a new ping, and hiding its age would mislead the customer.
