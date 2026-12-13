# Terminal Madness - Awakening: Apple Ads strategy

## Purpose

Acquire profitable new players for *Terminal Madness - Awakening* while increasing the base of satisfied players and reviews that support organic discovery. TMA is a premium, paid, hand-drawn point-and-click adventure with science-fiction humour. Its relevant creative reference set is *The Curse of Monkey Island* and *Deponia*; it must not be positioned as a generic free-to-play puzzle, escape-room, or hidden-object game.

This is the Apple Ads decision record. Record every material campaign, bid, budget, keyword, product-page, or price change in `changes.md` before applying it, with a falsifiable hypothesis.

## Product and audience

- Product: a standalone, story-led, humorous, hand-drawn point-and-click adventure.
- Core promise: absurd sci-fi comedy, characters and dialogue, illustrated adventure, inventory/puzzle solving.
- Reference games: *The Curse of Monkey Island* and *Deponia*.
- Initial market: Germany. The existing campaign is already DE-only, the game has a German product page, and the 30-day sales baseline shows six first-time paid DE units.
- Secondary market: US, after DE produces a clear learning outcome. It has four first-time paid units in the same baseline, but no deliberately structured campaign.
- Learning budget: cap each isolated initial test at 20 EUR. The current 147 EUR daily cap is not a spending target and must not be raised while delivery is far below it.

## Economics and success criteria

Apple Ads reports downloads and engagement; App Store Connect reports paid units and developer proceeds. App Store Connect is not an attribution system. The profitability measure is therefore **incremental first-time paid units × normalized developer proceeds − Apple Ads spend**, evaluated as correlation unless a reliable attribution source is added.

1. Import or read App Store Connect data before judging profitability.
2. Use `developer_proceeds` / `normalized_proceeds` as the net-revenue source of truth; do not use list price as proceeds.
3. In the 2026-11-13 to 2026-12-12 baseline, DE produced 6 first-time paid units and 29.94 EUR in developer proceeds: **4.99 EUR per unit** before refunds, support, and margin.
4. Use a **3.00 EUR CPA-or-lower operating target** for the first DE test. The 4.99 EUR proceeds figure is a pre-refund break-even ceiling, not a target.
5. Continue a test only when it produces paid-unit lift, qualified installs at a plausible CPA, or a specific learning outcome within its 20 EUR cap.

## Measurement model

### Baseline

See `baseline-2026-12.md`. The current DE campaign spent 7.27 EUR for 15 taps and reported no new downloads in the 30-day window. It is neither budget constrained nor structured to distinguish search-intent classes.

### Daily data

- Apple Ads: impressions, taps, TTR, CPT, installs, CPI, search terms, and campaign/ad-group configuration.
- App Store Connect: first-time paid units (`1F`), country, customer price, developer proceeds, normalized proceeds, refunds, and proceeds reasons when available.
- Reviews: volume, rating, recurring praise or friction, and compatibility reports.

### Attribution rule

Compare country-level pre/post trends with a controlled market or time window once volume permits. Do not call an App Store sale ad-attributed merely because it happened after a tap.

## Campaign architecture: version 1

Start in Germany, retaining the existing automated group as a strictly isolated discovery source. Do not change its bid goal, budget, or status until the first controlled test has a result.

1. **DE — Core intent**
   - Create a separate manual exact/controlled ad group for terms that describe the game: German point-and-click, graphic-adventure, story-adventure, humour, and adventure-game intent.
   - Start with German wording. Add English only when the search-term evidence shows relevant German-store demand.
   - Goal: identify non-competitor intent that creates qualified installs and a plausible paid-unit lift.

2. **DE — Competitors**
   - Keep *Monkey Island*, *Deponia*, and similar comparison terms in a separate group or campaign.
   - These searches express comparison/conquesting intent, not generic category intent; never mix them with core terms.
   - Test narrowly, and stop if the group produces no installs, paid-unit lift, or useful relevance signal within its cap.

3. **DE — Discovery / Search Match**
   - The current `Automated` ad group fills this role. Keep it isolated so its search-term learning is not blended with manual traffic.
   - Promote only relevant, engaged queries into Core intent; add negatives for irrelevant game genres, misleading queries, or unwanted competitors.

4. **US — future discovery**
   - Do not launch or fund US from the DE result alone. First verify storefront copy, screenshots, pricing, availability, and a DE learning outcome.

## Keyword policy

- Use exact or controlled manual terms for core-intent measurement; use Search Match only as intentional discovery.
- Treat *Monkey Island* and *Deponia* as explicit competitor tests, never generic terms.
- Exclude irrelevant free-to-play, escape-room, hidden-object, and unrelated competitor demand as soon as search terms establish it.
- Do not pause a relevant keyword on fewer than 20 taps unless it is clearly misleading, irrelevant, or brand-safety sensitive.
- Promote a discovery query only after relevant engagement and sufficient volume; avoid expanding a term simply because its TTR is high.

## Bid, budget, and price policy

- The current problem is signal quality and low conversion volume, not the daily budget. Do not raise the 147 EUR daily budget.
- The present 4.90 EUR Maximize Conversions goal is above the 4.99 EUR pre-refund proceeds per DE paid unit and is therefore unsuitable as a profitability target. Do not edit it from the current 15-tap/zero-new-download sample; reassess only after the controlled test reaches 30–50 qualified taps or the 20 EUR cap.
- Do not reduce the base price as the first acquisition experiment. It would confound conversion, organic demand, and revenue with too little data to interpret.
- Any future price experiment must state storefronts, dates, old/new price, expected net proceeds, and its pre-defined success criterion.

## Product-page work

1. Make the subtitle and first screenshots unmistakably premium, humorous, and point-and-click; avoid leading with a generic puzzle-game claim.
2. Ensure German copy and screenshots communicate sci-fi comedy, story, and hand-drawn adventure before DE traffic is scaled.
3. Use the first visual assets to show characters, dialogue, locations, and interaction rather than only inventory or isolated puzzle screens.
4. Review support and App Store feedback for device/compatibility friction, and state fixes plainly in release notes.

## Decision cadence

- Log every material change before it is applied.
- Check each isolated test at 7 and 14 days, unless the spend cap or clear irrelevance ends it earlier.
- Change one material variable per test: targeting, keyword class, product page, CPA goal, or price.
- Record the decision as **scale**, **keep learning**, **revert**, or **stop**.

## Sales-report operating procedure

- Use `php artisan appstoreconnect:sales:report --date=YYYY-MM-DD --json` for a newly completed day.
- Use `php artisan appstoreconnect:sales:summary --from=YYYY-MM-DD --to=YYYY-MM-DD --app-id=6443849085 --product-type=1F --group-by=country --json` for synchronized historical analysis.
- Filter to first-time universal app-sale product type `1F` when comparing paid units with acquisition. Do not count updates (`7F`) or re-downloads (`3F`) as new paid purchases.
- Keep proceeds separated by `currency_of_proceeds`; do not total different currencies.
