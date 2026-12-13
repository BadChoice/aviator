# TMA Apple Ads baseline — 2026-12-13

## Scope

Apple Ads Platform API and locally synchronized App Store Connect Sales and Trends data for 2026-11-13 through 2026-12-12. No campaign changes were made while collecting this baseline.

## Campaign status

| Campaign | Country | Status | Daily budget | Bid strategy |
| --- | --- | --- | ---: | --- |
| TMA - MC | DE | Running | 147 EUR | Maximize conversions, 4.90 EUR goal |

The campaign promotes *Terminal Madness - Awakening* (App Store ID `6443849085`) on App Store search results. It has one enabled `Automated` ad group with Search Match/automated keywords required; it has no manual keyword resources.

## Performance

| Campaign | Spend | Impressions | Taps | TTR | New downloads | Re-downloads | Total installs |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| TMA - MC | 7.27 EUR | 467 | 15 | 3.21% | 0 | 1 | 1 |

The campaign is not budget constrained. Its reported 7.27 EUR total-install CPI is driven by one view-through re-download, not a new download. No campaign keyword report rows are available because its targeting is automated.

## App Store Connect sales baseline

The 30-day local summary is filtered to first-time universal app-sale product type `1F`. It measures paid units and developer proceeds, not ad attribution.

| Market | First-time paid units | Developer proceeds | Net proceeds / unit |
| --- | ---: | ---: | ---: |
| DE | 6 | 29.94 EUR | 4.99 EUR |
| US | 4 | 34.78 USD | 8.70 USD |
| SE | 1 | 53.72 SEK | 53.72 SEK |
| GB | 1 | 21.15 GBP | 21.15 GBP |
| IL | 1 | 16.92 ILS | 16.92 ILS |
| NL | 1 | 4.91 EUR | 4.91 EUR |

There were 14 first-time paid units in total. Currency amounts are intentionally not converted or added together.

## Initial diagnosis

- TMA has delivery and taps in DE, but no reported new downloads from 15 taps; the current automated-only structure cannot show which intent is useful.
- The 147 EUR daily budget is disproportionately high relative to actual spend and the 20 EUR proposed learning cap; it should not be raised.
- The 4.90 EUR Maximize Conversions goal sits close to the 4.99 EUR DE pre-refund proceeds per paid unit, leaving no practical margin for acquisition risk. The sample is too small to justify changing it yet.
- DE has the strongest in-scope basis for the first controlled test: existing delivery, product localization, and six first-time paid units. Test core generic intent separately from *Monkey Island* and *Deponia* comparison intent.
- No evidence supports a price change or a claim that Apple Ads generated any of the observed paid units.
