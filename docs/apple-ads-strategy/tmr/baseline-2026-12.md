# TMR Apple Ads baseline — 2026-12-13

## Scope

Apple Ads Platform API data for 2026-11-13 through 2026-12-12. This is the pre-strategy baseline; no campaign changes were made while collecting it.

## Campaign status

| Campaign | Country | Status | Daily budget | Bid strategy |
| --- | --- | --- | ---: | --- |
| Discovery | CA | Running | 147 EUR | Maximize conversions, 4.90 EUR goal |
| MC | DE | Running | 96 EUR | Maximize conversions, 3.20 EUR goal |
| Launch | 14 countries | Paused | 8 EUR | Manual CPT |

## Performance

| Campaign | Spend | Impressions | Taps | TTR | Installs |
| --- | ---: | ---: | ---: | ---: | ---: |
| Discovery | 0.00 EUR | 0 | 0 | 0.00% | 0 |
| MC | 0.87 EUR | 179 | 7 | 3.91% | 0 |

MC had reported activity only on 2026-12-10 through 2026-12-12. Its configuration was modified on 2026-12-10, so this is not a mature 30-day learning sample.

## MC keyword observations

| Broad keyword | Spend | Taps | TTR | Installs | Interpretation |
| --- | ---: | ---: | ---: | ---: | --- |
| `monkey island` | 0.51 EUR | 3 | 6.52% | 0 | Competitor intent; isolate if kept. |
| `escape game` | 0.31 EUR | 3 | 11.54% | 0 | Broad term; generated a `hello neighbor` competitor search. |
| `adventure game` | 0.05 EUR | 1 | 9.09% | 0 | Too little evidence to assess. |

All observed keywords were broad match and were in the `Manual` ad group. `hello neighbor` is a negative-keyword candidate if competitor conquesting is not intended.

## App Store Connect sales baseline

The 30 daily Sales and Trends reports for 2026-11-13 through 2026-12-12 are synchronized locally. The first-time universal app-sale product type (`1F`) is used for paid-unit analysis; updates and redownloads are excluded.

| Market | First-time paid units | Developer proceeds | Net proceeds / unit |
| --- | ---: | ---: | ---: |
| DE | 4 | 22.84 EUR | 5.71 EUR |
| US | 6 | 35.64 USD | 5.94 USD |
| DK | 1 | 40.12 DKK | 40.12 DKK |
| NZ | 1 | 9.60 NZD | 9.60 NZD |
| AU | 1 | 7.72 AUD | 7.72 AUD |
| AT | 1 | 5.66 EUR | 5.66 EUR |
| GB | 1 | 4.94 GBP | 4.94 GBP |

There were 15 first-time paid units in total. The four DE paid units occurred on 2026-11-15, 2026-11-19, 2026-11-28, and 2026-12-02 — before MC started reporting delivery on 2026-12-10.

## App Store Connect outcome during observed ad activity

Direct Sales and Trends reports were read for 2026-12-10 through 2026-12-12, the only days on which MC had Apple Ads activity in this baseline. The report is not an attribution source.

| Date | TMR new paid units | TMR developer proceeds | Other TMR activity |
| --- | ---: | ---: | --- |
| 2026-12-10 | 0 | 0.00 | One US re-download (`3F`); one PT and one CH update (`7F`). |
| 2026-12-11 | 0 | 0.00 | One DE, one GB, and one US update (`7F`). |
| 2026-12-12 | 0 | 0.00 | No TMR sales-report rows. |

There was no new paid TMR purchase in DE during the three observed days. This neither proves nor disproves an ad effect: seven taps is too small a sample and App Store Sales and Trends doesn’t attribute a purchase to a specific campaign. It does confirm that there is no short-window revenue signal yet.

## Initial diagnosis

- Neither campaign is budget constrained.
- Discovery requires an eligibility/structure audit before it receives more budget.
- MC needs more qualified volume before CPA-goal changes can be interpreted; no App Store revenue was observed during its three active days.
- DE has a demonstrated organic paid-unit baseline (4 units / 22.84 EUR), so its first controlled acquisition test should target CPA at or below 3.50 EUR rather than changing the app price.
- There is no Apple Ads evidence yet that supports a base-price change.
