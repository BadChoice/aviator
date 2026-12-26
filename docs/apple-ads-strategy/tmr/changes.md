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

## 2026-12-19 — Test 1 interim read-only review

- **Scope:** DE campaign `MC` (`2143733266`), with Test 1 ad group `DE — Core Exact — Test 1` (`2153563724`); reporting window 2026-12-13 through 2026-12-18.
- **Change:** none. Read Apple Ads delivery, keyword/search-term reports, and direct App Store Connect daily Sales and Trends reports; no data was persisted locally.
- **Result:** the campaign delivered 291 impressions, 14 taps, and 2.90 EUR spend (4.81% TTR; 0.21 EUR CPT), with zero attributed installs. All delivery came from the existing `Manual` group. Test 1 and its six exact keywords remained `RUNNING` but had zero impressions, taps, or spend. The only reported concrete search term was the relevant `monkey island` from the existing broad `monkey island` keyword (32 impressions, 1 tap, 0.21 EUR, zero installs). App Store Connect reported four first-time paid units during 13–16 December (DE: two; NL: one; AU: one); none on 17–18 December. This is correlation only, not Apple Ads attribution.
- **Decision:** no bid, CPA, budget, keyword, or price change. The Test 1 sample is still zero, while the campaign has only 14 taps; retain the planned seven-day review on 2026-12-20.

## 2026-12-20 — Test 1 seven-day review

- **Scope:** DE campaign `MC` (`2143733266`) and Test 1 ad group `DE — Core Exact — Test 1` (`2153563724`); complete reporting through 2026-12-19.
- **Change:** none. Read Apple Ads campaign, keyword, and search-term reports plus direct App Store Connect Sales and Trends reports; no data was persisted locally.
- **Result:** MC reached 336 impressions, 17 taps, and 3.74 EUR spend (5.06% TTR; 0.22 EUR CPT), with zero attributed installs. The additional day contributed 45 impressions, 3 taps, and 0.84 EUR, again without an install. Test 1's keyword report remains empty: the exact group has not received delivery or spend. The sole concrete search term remains the relevant `monkey island` from the existing Manual broad keyword. App Store Connect still reports the four first-time paid units observed on 13–16 December and none on 17–19; this remains correlation, not ads attribution.
- **Decision:** keep all settings unchanged through the 14-day review. The campaign is below the 30-tap and 20-EUR guardrails, while Test 1 has no auction sample; do not infer that the exact keywords fail or adjust bids/CPA before a focused delivery diagnosis.

## 2026-12-22 — Test 1 nine-day read-only review

- **Scope:** DE campaign `MC` (`2143733266`) and Test 1 ad group `DE — Core Exact — Test 1` (`2153563724`); complete Apple Ads reporting through 2026-12-21.
- **Change:** none. Read campaign, ad-group, keyword, search-term, and direct App Store Connect reports; no data was persisted locally.
- **Result:** MC reached 417 impressions, 22 taps, and 4.87 EUR spend (5.28% TTR; 0.22 EUR CPT), with zero attributed installs. All delivery still belongs to the existing Manual group. Test 1's six exact keywords remain `RUNNING` but have no reported delivery. `monkey island` broad is the largest spender (105 impressions, 8 taps, 1.67 EUR) and `point and click adventure` broad has 21 impressions, 3 taps, and 0.40 EUR; neither generated an attributed install. Direct Sales and Trends reports show seven first-time paid TMR units from 13–20 December, including three in DE; these cannot be attributed to Apple Ads.
- **Decision:** make no remote change before the scheduled 14-day review. If Test 1 is still at zero delivery on 2026-12-27, treat this as an auction-delivery problem rather than a keyword-conversion result and prepare one narrowly scoped, explicitly approved delivery diagnostic.
