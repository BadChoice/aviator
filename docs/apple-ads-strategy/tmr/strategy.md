# Terminal Madness - Revelations: Apple Ads strategy

## Purpose

Acquire profitable new customers for *Terminal Madness - Revelations* while building a base of satisfied players and reviews that can improve organic discovery. This is a premium, paid, hand-drawn point-and-click adventure; it should not be marketed as a free-to-play puzzle game.

This document is the decision record for Apple Ads. No campaign, bid, budget, keyword, or price change is made without a dated entry in `changes.md` and a stated hypothesis.

## Product and audience

- Product: standalone sci-fi, humorous, hand-drawn point-and-click adventure. Playing *Terminal Madness - Awakening* improves context but is not required.
- Core promise: story, handcrafted art, and humour.
- Reference games: *The Curse of Monkey Island* and *Deponia*.
- Storefront languages: Catalan, Spanish, German, French, Italian, Portuguese, and English.
- Current list price: 7.99 EUR; 6.99 USD in the US storefront.
- Priority market: Germany, because it has the strongest existing App Store download signal.
- Learning budget: maximum 20 EUR per month.

## Economics and success criteria

Apple Ads reports installs, not paid-sale proceeds. The actual profitability measure is therefore **incremental paid units × normalized developer proceeds − Apple Ads spend**.

1. Import daily App Store Connect sales before judging profitability.
2. Use `developer_proceeds` / `normalized_proceeds` in the local sales table as the source of truth for net revenue; do not assume that the full list price is retained.
3. Verified 30-day TMR proceeds are **5.71 EUR per first-time paid unit in DE** and **5.94 USD per first-time paid unit in the US**. These are pre-refund proceeds, not lifetime value.
4. For DE, use **3.50 EUR CPA or lower** as the operating target for a profitable acquisition test. The 5.71 EUR proceeds figure is a break-even ceiling before refunds, support, and margin; it is not a target.
5. A campaign may continue only when it generates a plausible path to paid units or a defined learning outcome within the 20 EUR monthly cap.

## Measurement model

### Baseline

See `baseline-2026-12.md`. The initial baseline has insufficient volume to estimate CPA: Discovery had no delivery and MC had seven taps with no installs. App Store Connect also reports no new paid TMR units or proceeds in the overlapping 2026-12-10 through 2026-12-12 window.

### Daily data

- Apple Ads: impressions, taps, TTR, CPT, installs, CPI, search terms, and campaign configuration.
- App Store Connect: paid units, country, customer price, developer proceeds, normalized proceeds, refunds or proceeds reasons when available.
- Reviews: count, rating, recurring positives/negatives, and device or compatibility complaints.

### Attribution rule

App Store Connect sales do not identify a sale as coming from Apple Ads. We will compare country-level pre/post trends and, when volume permits, use a control market or a controlled time window. We must not label a sale as ad-attributed merely because it happened after an ad click.

## Campaign architecture: version 1

Start with **Germany only**. Germany generated four first-time paid units in the 30-day baseline, supports the product localization, and is the existing priority market. The US is a secondary future test market: it generated six first-time paid units in the same period but has not yet been localized or structured as a deliberate campaign. Canada remains a diagnosis task, not a budget destination, until Discovery can deliver.

1. **DE — Core intent**
   - Exact/controlled terms for point-and-click, graphic adventure, story adventure, humour and puzzle intent.
   - German terms first, with English terms only when German App Store searches demonstrate demand.
   - Goal: learn which non-competitor intent produces installs and paid-unit lift.

2. **DE — Competitors**
   - Separate ad group or campaign for *Monkey Island*, *Deponia*, and other deliberate comparison terms.
   - Never mix competitor traffic with core generic terms; it has different intent and economics.
   - Start narrowly, monitor search terms, and stop if it does not produce installs or paid-unit lift.

3. **DE — Discovery / Search Match**
   - Isolated from manual targeting so it can surface new search demand without hiding the performance of core terms.
   - Promote only search terms that show relevant engagement; exclude irrelevant competitor queries.

4. **CA — Discovery**
   - Do not raise its 147 EUR daily budget. It delivered no impressions in the baseline.
   - First verify that it has an eligible ad group, Search Match or manual keywords, an eligible creative, and valid country/store availability. Only then run a small controlled discovery test.

## Keyword policy

- Use broad match only as intentional discovery, not as the default permanent structure.
- Treat `hello neighbor` as a negative candidate unless competitor conquesting is explicitly desired.
- Treat `monkey island` as a deliberate competitor test, not a generic keyword.
- Do not pause a keyword on fewer than 20 taps unless it is clearly irrelevant, misleading, or brand-safety sensitive.
- Add a negative or narrow a keyword when search terms are irrelevant, even at low spend.
- Promote a search-match term to exact/controlled targeting only after relevant engagement and sufficient volume.

## Bid, budget, and price policy

- The current bottleneck is delivery and qualified volume, not daily budget. Do not increase daily budgets while actual spend is far below the cap.
- Do not change the Maximize Conversions CPA goal from seven taps, zero installs, and zero observed paid units after MC began delivering. Reassess after 30–50 taps or after the monthly learning budget is used.
- Do not change the base app price as the first Apple Ads experiment. With a 20 EUR monthly budget, a price change would confound acquisition, conversion, and organic demand without enough observations to interpret it.
- A later price experiment must be documented as its own test: storefronts, dates, old/new price, expected net proceeds, and a pre-defined success criterion.

## Product-page work

Prioritize the product page alongside acquisition:

1. Make the first screenshots and subtitle establish the product as a premium humorous point-and-click adventure, not a generic puzzle game.
2. Localize product-page copy and screenshots for DE before scaling German traffic.
3. Test a preview video or stronger first screenshots if available.
4. Audit the older-device compatibility concern in reviews and keep the release notes explicit when it is resolved.

## Decision cadence

- Log every change before it is applied.
- Review performance at 7 and 14 days after each isolated change, unless the budget cap or a clear irrelevance signal ends the test earlier.
- Make one material variable change per test: targeting, keyword class, product page, CPA goal, or price — never several at once.
- Record the conclusion as **scale**, **keep learning**, **revert**, or **stop**.

## Sales-report operating procedure

The repository now has two read-only App Store Connect reporting commands:

- `appstoreconnect:sales:report --date=YYYY-MM-DD --json` fetches the direct daily Sales and Trends report.
- `appstoreconnect:sales:summary --from=YYYY-MM-DD --to=YYYY-MM-DD --app-id=6740811766 --group-by=country --json` summarizes locally synchronized data.

Use the direct report for a newly completed day. For historical analysis, ask before running `sales:sync --date=YYYY-MM-DD`, because it persists the fetched report; then use the local summary. The 2026-11-13 through 2026-12-12 period is now synchronized locally. Filter to first-time app-sale product type `1F` when comparing paid units with acquisition. Never treat update (`7F`) or re-download (`3F`) rows as new paid purchases.
