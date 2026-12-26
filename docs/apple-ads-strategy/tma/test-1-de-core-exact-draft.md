# Draft — Test 1: DE Core Exact

Status: **running — applied on 2026-12-13.**

## Why this is the first change

`TMA - MC` currently has one Search Match/automated ad group. In the 30-day baseline it spent 7.27 EUR on 15 taps with zero reported new downloads. That structure does not tell us whether the taps came from humorous point-and-click intent, generic game intent, or competitor comparisons.

This test adds a manual, exact-match core-intent group alongside the existing automated group. It does not pause, alter, or merge the existing group, so it preserves discovery as a control.

## Scope and guardrails

- Country: DE only, inherited from `TMA - MC` (`2144160696`).
- Product page: no change during the test.
- Campaign strategy: keep the existing Maximize Conversions goal and 147 EUR daily cap unchanged.
- Spend guardrail: stop or pause the new group after 20 EUR cumulative Test 1 spend.
- Competitors: do not include *Monkey Island* or *Deponia*; reserve them for a later, separate test.
- Evaluation: 7 and 14 days after activation; no CPA-goal edit before 30–50 qualified Test 1 taps unless a query is clearly irrelevant.

## Phase A — new manual ad group

Created `DE — Core Exact — Test 1` (ID `2153565183`) with Search Match off, iPhone/iPad targeting, and the same Maximize Conversions strategy as the existing campaign. Apple reports it as `RUNNING`. The reviewed payload is in [test-1-de-core-exact-adgroup.json](test-1-de-core-exact-adgroup.json).

## Phase B — exact core terms

The following exact-match terms were created without keyword-level bids:

| Keyword | ID | Status |
| --- | ---: | --- |
| `point and click spiel` | `2416942551` | RUNNING |
| `point and click adventure` | `2416940841` | RUNNING |
| `adventure spiel` | `2416945990` | RUNNING |
| `grafik adventure` | `2416943768` | RUNNING |
| `lustiges adventure` | `2416938683` | RUNNING |
| `sci fi adventure` | `2416946309` | RUNNING |

These terms cover the game’s actual category, interaction style, comedy, and sci-fi setting. They deliberately omit generic puzzle, escape-room, free-game, and hidden-object language.

## Success and stop criteria

- **Keep learning / scale:** at least one install or a plausible paid-unit signal at 3.00 EUR CPA or lower; or clearly relevant engagement while the sample is below 30 taps.
- **Stop / revise:** 30+ Test 1 taps with zero installs, 20 EUR Test 1 spend without a plausible paid-unit signal, or clear irrelevant-query patterns.
- **Next test only after this result:** a separate, capped competitor group for *Monkey Island* and *Deponia*, if core intent has supplied a useful reference point.

## Review dates

Review read-only Apple Ads and App Store Connect data on 2026-12-20 (7 days) and 2026-12-27 (14 days). Do not make another material change before then unless the 20 EUR test cap is reached or search terms are clearly irrelevant.

## Nine-day review — 2026-12-22

The exact group has genuine delivery: 138 impressions, 11 taps, and 5.94 EUR spend, but no installs. Delivery is concentrated in `point and click adventure` (127 impressions, 10 taps, 5.47 EUR); `point and click spiel` generated one further tap, and the other four terms have no reported delivery. The Automated group generated one new download at 2.15 EUR CPI, with `monkey island` the observed search-term signal. Keep both groups unchanged until the 14-day review: the samples are too small to pause, scale, or change the CPA goal.
