# TMA Apple Ads change log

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

- **Scope:** TMA account; campaign `TMA - MC` (`2144160696`); DE.
- **Change:** none. Recorded Apple Ads configuration, 30-day campaign performance, and App Store Connect sales measurement plan.
- **Hypothesis:** none; this is the reference point for controlled tests.
- **Result:** the automated campaign spent 7.27 EUR for 15 taps and reported zero new downloads. Its sole automated ad group has no manual keyword resources.
- **Decision:** do not raise the daily budget, change the CPA goal, or change the app price before a structured DE intent test is reviewed and approved.

## 2026-12-13 — App Store sales baseline linked

- **Scope:** TMA App Store ID `6443849085`; 2026-11-13 through 2026-12-12.
- **Change:** none. Summarized synchronized Sales and Trends reports, limited to first-time app-sale product type `1F`.
- **Hypothesis:** none; this establishes country-level paid-unit proceeds, not campaign attribution.
- **Result:** 14 first-time paid units: DE contributed 6 units and 29.94 EUR in proceeds (4.99 EUR per unit); US contributed 4 units and 34.78 USD. The Apple Ads campaign reports no new downloads during the same 30-day window.
- **Decision:** keep DE as the first test market. Use 3.00 EUR or lower as the initial operating CPA target; retain the no-price-change decision.

## 2026-12-13 — Test 1 DE Core Exact applied

- **Scope:** DE campaign `TMA - MC` (`2144160696`), new ad group `DE — Core Exact — Test 1` (`2153565183`).
- **Change:** created an enabled iPhone/iPad manual ad group with Search Match off and the inherited Maximize Conversions strategy. Created six enabled exact-match keywords: `point and click spiel` (`2416942551`), `point and click adventure` (`2416940841`), `adventure spiel` (`2416945990`), `grafik adventure` (`2416943768`), `lustiges adventure` (`2416938683`), and `sci fi adventure` (`2416946309`).
- **Hypothesis:** separating category, interaction-style, comedy, and sci-fi intent from automated discovery will produce an interpretable qualified-acquisition signal.
- **Primary metric:** first-time paid units and developer proceeds; supporting metrics are new downloads, CPI, TTR, and search-term relevance.
- **Guardrail:** no budget, CPA-goal, price, or existing-ad-group change. Stop or pause this group at 20 EUR cumulative Test 1 spend.
- **Evaluation window:** activated 2026-12-13; checks on 2026-12-20 and 2026-12-27.
- **Result:** Apple accepted the ad group and all six keywords. Each is `RUNNING`; performance is pending.
- **Decision:** collect read-only Apple Ads and App Store Connect data before another material change.

## 2026-12-22 — Test 1 nine-day read-only review

- **Scope:** DE campaign `TMA - MC` (`2144160696`) and Test 1 exact ad group (`2153565183`); complete Apple Ads reporting through 2026-12-21.
- **Change:** none. Read campaign, ad-group, keyword, search-term, and direct App Store Connect reports; no data was persisted locally.
- **Result:** the campaign recorded 243 impressions, 15 taps, 8.09 EUR spend, and one new download. The existing Automated group generated that install at 2.15 EUR CPI; its observed `monkey island` search term produced 48 impressions, 3 taps, 1.56 EUR spend, and the same one install. The new exact group produced 138 impressions, 11 taps, and 5.94 EUR spend with zero installs; nearly all delivery was `point and click adventure` (127 impressions, 10 taps, 5.47 EUR), plus one tap from `point and click spiel`. Direct Sales and Trends reports show six first-time paid TMA units from 13–20 December, four in DE; this is correlation, not ads attribution.
- **Decision:** keep the Automated group active and make no CPA, budget, or price change. The Automated `monkey island` signal is promising but only one install; do not exclude it. Keep the exact test unchanged until the 14-day review, then decide whether a separately measured competitor-intent test is justified.
