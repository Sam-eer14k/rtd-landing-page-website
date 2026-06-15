# RTDcom International — Design Plan & Wireframe

## Subject, audience, job
- **Subject:** RTDcom International, a Managed Services Provider (MSP). Real services: IT management, VoIP, communication systems, security surveillance, access control, cybersecurity.
- **Audience:** small and mid-size business owners and office managers who need their technology to "just work" and stay secure. Non-technical buyers who fear downtime and breaches.
- **Page's single job:** get the visitor to request a free IT/security assessment (the primary conversion). Phone call is the secondary conversion.

## Brand truth pulled from assets
- Logo is a chrome magenta sphere = bold pink/magenta is the brand signature, not the sample's teal.
- Tagline heritage: "Computers and Phones Made Easy" -> clarity and reassurance is the emotional register. The copy must sound calm and plain, never jargon-heavy.

## Token system

### Color (derived from the magenta logo + a security-grade dark)
- `--ink: #0B0E1A`      deep near-black navy (control-room dark, surveillance feel)
- `--ink-2: #141A2E`    raised surface
- `--magenta: #E5188D`  primary brand accent (from logo sphere)
- `--magenta-2: #B30E6E` deeper magenta for gradients/hover
- `--cyan: #34E0D8`     secondary signal accent (uptime/online green-cyan, used sparingly for "live/secure" cues)
- `--paper: #F6F7FB`    light section background
- `--mute: #6B7385`     muted body text on light

Rationale: magenta + control-room dark is specific to a security/MSP that happens to have a magenta logo. It avoids all three AI default looks (no cream/serif/terracotta, no single acid-green-on-black, no broadsheet). The cyan is a restrained "system online" signal, not decoration.

### Type
- **Display:** "Sora" — geometric, slightly technical, confident. Used for H1/H2 with tight tracking.
- **Body:** "Inter" — neutral, legible at 16px+, the workhorse.
- **Utility/Data:** "Inter" tabular figures for the stat counters and the uptime line.

### Layout concept
Keep the sample's section ORDER and structure (top bar, sticky header, hero, brand strip, about, why-choose, services, portfolio, pricing, process, testimonial, blog, newsletter, footer) so it mirrors the reference. Re-skin every section to the dark/magenta system and swap all copy to real RTD MSP content.

### Signature element
A thin **"system status" rail**: a persistent uptime/secure indicator (a small pulsing cyan dot + "Systems monitored 24/7") that appears in the hero and recurs as the eyebrow style across sections. It encodes the one true thing about an MSP: they watch your systems so you don't have to. This is the page's memorable, on-brief device, used with restraint.

## Conversion-focused wireframe (CRO structure)

```
+-------------------------------------------------------------+
| TOP BAR: phone 714-316-0900 | Mon-Fri 9-5 | 24/7 emergency  |  trust + reachability up top
+-------------------------------------------------------------+
| HEADER (sticky): [RTD logo]  Nav...   [Get a Free Assessment]|  one primary CTA, always visible
+-------------------------------------------------------------+
| HERO (video bg + dark overlay)                              |
|   eyebrow: • Systems monitored 24/7                         |  signature status rail
|   H1: Your technology, handled. Your business, secure.     |  value prop, plain language
|   sub: managed IT, phones, surveillance and access control |  what we do, who for
|        for businesses that can't afford downtime.          |
|   [Get a Free Assessment]  [Call 714-316-0900]             |  primary + secondary CTA
|   trust row: response time / industries served             |  early credibility
+-------------------------------------------------------------+
| LOGO / TRUST STRIP (scrolling)                             |  social proof: tools/partners
+-------------------------------------------------------------+
| ABOUT: who RTD is + 4 proof checks + counter (years)       |  credibility, differentiation
+-------------------------------------------------------------+
| WHY CHOOSE US: 2 reasons (one provider, real humans)       |  objection handling
+-------------------------------------------------------------+
| SERVICES (Core): 4 real services around a central visual   |  value / what you get
|   IT management | VoIP & comms | Surveillance | Access ctrl |
+-------------------------------------------------------------+
| WORK IN ACTION (portfolio slider): deployment snapshots    |  proof of work
+-------------------------------------------------------------+
| PLANS: 3 support tiers (monthly/annual)                    |  reduce price objection, clarity
+-------------------------------------------------------------+
| PROCESS: 01 assess -> 02 implement -> 03 monitor           |  real sequence (numbering earned)
+-------------------------------------------------------------+
| TESTIMONIAL: client quote slider                           |  social proof
+-------------------------------------------------------------+
| INSIGHTS (blog): 3 posts                                   |  authority
+-------------------------------------------------------------+
| NEWSLETTER: "specials, sales, events" (real RTD line)      |  capture
+-------------------------------------------------------------+
| FOOTER: contact, quick links, services, hours, social      |  reachability + nav
+-------------------------------------------------------------+
| COPYRIGHT: © 2024 RTDcom International                      |
+-------------------------------------------------------------+
```

## Plan critique (vs. the generic default)
- Numbered process markers (01/02/03) are kept ONLY because an MSP onboarding genuinely is a sequence (assess -> deploy -> monitor). That passes the "numbering must encode real order" test.
- Spend boldness in ONE place: the magenta + status-rail hero. Every other section stays quiet (lots of dark space, hairline borders, single accent per block).
- Copy register: calm, plain, reassuring. No "cutting-edge / vibrant / transformative / leverage." Run all copy through the Humanizer rules. No em dashes anywhere.
