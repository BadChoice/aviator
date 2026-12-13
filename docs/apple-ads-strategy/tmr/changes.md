# TMR Apple Ads change log

Use one entry for every material product-page, pricing, campaign, ad-group, keyword, CPA, or budget change. Complete the hypothesis and decision criteria before applying the change.

## Entry template

### YYYY-MM-DD — short name

- **Owner:**
- **Scope:** country, campaign, ad group, keyword(s), or product page.
- **Change:** exact before/after configuration. Link the Apple Ads command or product-page version where possible.
- **Hypothesis:** why this should improve qualified paid acquisition.
- **Primary metric:** paid units / normalized proceeds / installs / CPI / TTR.
- **Guardrail:** maximum spend, CPA ceiling, review or conversion condition.
- **Evaluation window:** start date, 7-day check, 14-day check.
- **Result:** fill after the window.
- **Decision:** scale / keep learning / revert / stop.

## 2026-12-13 — strategy baseline established

- **Scope:** TMR account, all current campaigns.
- **Change:** none. Platform API reporting and App Store measurement plan documented.
- **Hypothesis:** none; this is the reference point for subsequent tests.
- **Result:** Discovery had zero delivery; MC spent 0.87 EUR for seven taps and zero installs in the 30-day report window.
- **Decision:** do not change budgets, CPA goals, or base price until the first structured test is approved.

## 2026-12-13 — App Store sales baseline linked

- **Scope:** TMR app ID `6740811766`; 2026-12-10 through 2026-12-12.
- **Change:** none. Read the direct App Store Connect Sales and Trends reports for the days overlapping MC delivery.
- **Hypothesis:** none; this clarifies the revenue baseline, not campaign attribution.
- **Result:** zero new paid TMR units and zero developer proceeds. TMR rows were re-downloads or updates only.
- **Decision:** retain the no-price-change and no-CPA-change decision. Use new paid units and proceeds as the primary profitability measures for the first controlled test.

## 2026-12-13 — 30-day Sales and Trends history synchronized

- **Scope:** TMR app ID `6740811766`; 2026-11-13 through 2026-12-12.
- **Change:** none to Apple Ads. Persisted the 30 daily App Store Connect sales reports locally and summarized first-time universal paid units (`1F`).
- **Hypothesis:** none; this establishes country-level proceeds before the first controlled acquisition test.
- **Result:** 15 first-time paid units. DE generated 4 units and 22.84 EUR in developer proceeds (5.71 EUR per unit); US generated 6 units and 35.64 USD (5.94 USD per unit). No DE paid unit occurred during MC delivery on 2026-12-10 through 2026-12-12.
- **Decision:** retain DE as the first market. Set a working DE CPA target of 3.50 EUR or lower; do not lower price or raise CPA yet.

## 2026-12-13 — Test 1 audit and dry run prepared

- **Scope:** DE campaign `MC` (`2143733266`) and CA campaign `Discovery` (`2144876898`).
- **Change:** none. Read ad-group configuration and performance; generated local dry runs only.
- **Finding:** MC Manual (`2149742821`) generated all 179 impressions, 7 taps, and 0.87 EUR spend. Its Automated Search Match group (`2147793814`) and Discovery Automated Search Match group (`2151839155`) generated no delivery.
- **Draft:** [Test 1 — DE Core Exact](test-1-de-core-exact-draft.md) creates an isolated DE manual exact-keyword group and adds the exact campaign negative `hello neighbor`.
- **Decision:** wait for explicit approval before applying Phase A or the negative keyword. Phase B follows only after Phase A returns the new ad-group ID.

## 2026-12-13 — Test 1 Phase A initial submission rejected

- **Scope:** DE campaign `MC` (`2143733266`).
- **Change:** none. Apple rejected the create request before applying it because the Platform API requires a non-null `startTime`.
- **Decision:** add the current UTC start time to the documented payload and re-run the dry run before submitting the already approved creation again.

## 2026-12-13 — Test 1 Phase A and C applied

- **Scope:** DE campaign `MC` (`2143733266`).
- **Change:** created manual ad group `DE — Core Exact — Test 1` (`2153563724`) with Search Match off, iPhone/iPad targeting, and the inherited Maximize Conversions strategy. Added exact campaign negative `hello neighbor` (`2388659255`).
- **Hypothesis:** isolate core-intent exact matching and exclude the observed irrelevant competitor query without changing the existing broad and Search Match groups.
- **Guardrail:** no budget or CPA change; Phase B keywords remain uncreated pending explicit approval.
- **Result:** both resources were accepted by Apple and report `RUNNING` / `ENABLED`.
- **Decision:** prepare and review the six Phase B exact-keyword payloads before applying them.

## 2026-12-13 — Test 1 Phase B applied

- **Scope:** DE Core Exact — Test 1 ad group (`2153563724`).
- **Change:** created six enabled exact-match keywords: `point and click adventure`, `point and click spiel`, `grafik adventure`, `rätsel adventure`, `humor adventure`, and `story adventure`.
- **Hypothesis:** exact core-intent terms will provide a clean, measurable acquisition signal distinct from the existing broad and competitor-heavy Manual group.
- **Guardrail:** no keyword-level bids, budget, or CPA change. Cumulative Test 1 spend is capped at 20 EUR.
- **Result:** all six keyword resources are `RUNNING`; their IDs are documented in the Test 1 file.
- **Decision:** collect read-only Apple Ads and App Store Connect data on 2026-12-20 and 2026-12-27 before making another material change.
