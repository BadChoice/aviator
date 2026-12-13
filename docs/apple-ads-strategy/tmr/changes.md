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
