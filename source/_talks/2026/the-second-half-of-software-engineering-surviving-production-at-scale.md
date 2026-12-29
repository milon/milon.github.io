---
extends: _layouts.talk
title: 'The Second Half of Software Engineering: Surviving Production at Scale'
date: '2026-12-20'
event: ICEFronT 2026
venue: MBSTU
gist: ICEFronT 2026 keynote at MBSTU — shipping is the easy part; surviving production at scale is the hard part.
ogImage: /assets/images/og/the-second-half-of-software-engineering-surviving-production-at-scale.png
section: content
syntaxHighlight: false
---

I gave the thirty-minute industry expert keynote at **ICEFronT 2026** at MBSTU, with Q&A after. University taught me to ask whether my code was correct. Fifteen years of production systems taught me that correct code and a system that survives real users are two different claims.

The talk follows one flash sale that went wrong: a payment provider that slowed instead of failing, and a race condition small enough to pass every review. Five lessons come out of that evening:

- **Stay correct.** An `if` is not a database rule.
- **Limit the damage.** One slow service can block every worker.
- **Change safely.** A migration that took 40 ms in staging locked a table for 25 minutes.
- **See what users feel.** Alert on what the user feels, then find the cause.
- **Recover with a plan.** A tested feature flag is faster than a 17-minute rollback.

None of these problems belong to a particular language or framework. The examples are composites from work across healthcare, e-commerce, payments, logistics, and real-money platforms, with identifying details removed.

<script async class="speakerdeck-embed" data-id="4fbe84b15ee449cc83020b03fa218a92" data-ratio="1.77777777777778" src="//speakerdeck.com/assets/embed.js"></script>

[View on Speaker Deck](https://speakerdeck.com/milon/the-second-half-of-software-engineering-surviving-production-at-scale-slidev)
