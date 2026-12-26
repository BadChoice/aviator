# Draft — Test 1: DE Core Exact

Status: **running**. Phase A, B, and C were applied on 2026-12-13.

## Audit finding

- `MC` has two running ad groups: `Manual` (`2149742821`) and `Automated` (`2147793814`).
- All 179 impressions, 7 taps, and 0.87 EUR spend came from `Manual`.
- The `Automated` Search Match group had no delivery.
- `Discovery` has one running Automated/Search Match ad group (`2151839155`) and also had no delivery.

## Hypothesis

Separating high-intent generic exact keywords from the existing broad and competitor-heavy manual group will create a more interpretable DE acquisition signal. It is not expected to scale immediately; success means qualified delivery and a path to paid installs within the 20 EUR monthly learning cap.

## Scope and guardrails

- Country: DE only (inherited from campaign `MC`, `2143733266`).
- Product page: no change during this test.
- Campaign CPA strategy: unchanged (Maximize Conversions).
- Existing ad groups and keywords: unchanged.
- Competitor terms: excluded from this first core-intent test; they are reserved for a later isolated competitor test.
- Spend guardrail: stop or pause the test at 20 EUR cumulative Test 1 spend.
- Evaluation: 7 days and 14 days; do not make a CPA change before 30–50 Test 1 taps unless a query is clearly irrelevant.

## Phase A — create the isolated ad group

The following payload is derived from the existing running `Manual` group: same campaign, CPT model, iPhone/iPad targeting, and Maximize Conversions configuration. It creates a new manual ad group with Search Match disabled.

```json
{
  "campaignId": 2143733266,
  "name": "DE — Core Exact — Test 1",
  "status": "ENABLED",
  "startTime": "2026-12-13T11:02:49.000Z",
  "automatedKeywordsOptIn": false,
  "pricingModel": "CPT",
  "targeting": {
    "deviceClass": {
      "include": ["IPHONE", "IPAD"]
    }
  },
  "bidStrategy": {
    "bidStrategyType": "MAX_CONVERSIONS",
    "bidStrategyGoal": "INSTALL",
    "bid": {
      "amount": "0",
      "currency": "EUR"
    }
  }
}
```

Dry run:

```sh
php artisan appleads:platform adgroups:create --org=tmr --payload=@docs/apple-ads-strategy/tmr/test-1-de-core-exact-adgroup.json --json
```

Applied on 2026-12-13 at 11:03 UTC. The resulting ad-group ID is `2153563724` and its system status is `RUNNING`.

## Phase B — create exact core keywords

Create each keyword in ad group `2153563724`. No keyword bid is set because the parent campaign uses Maximize Conversions.

```json
{
  "adGroupId": 2153563724,
  "text": "<keyword>",
  "matchType": "EXACT",
  "status": "ENABLED"
}
```

Initial DE core-intent set:

1. `point and click adventure`
2. `point and click spiel`
3. `grafik adventure`
4. `rätsel adventure`
5. `humor adventure`
6. `story adventure`

Each keyword is an individual mutation. Review the concrete payloads in [test-1-de-core-exact-keywords.json](test-1-de-core-exact-keywords.json) before applying them.

Applied keyword IDs:

| Keyword | ID | Status |
| --- | ---: | --- |
| `point and click adventure` | 2416856215 | RUNNING |
| `point and click spiel` | 2416855132 | RUNNING |
| `grafik adventure` | 2416856173 | RUNNING |
| `rätsel adventure` | 2416856654 | RUNNING |
| `humor adventure` | 2416854606 | RUNNING |
| `story adventure` | 2416854854 | RUNNING |

## Phase C — campaign negative

`hello neighbor` appeared through the existing broad `escape game` keyword. Add it as an exact campaign negative so it applies to both existing and new ad groups without excluding the broader adventure audience.

```json
{
  "campaignId": 2143733266,
  "text": "hello neighbor",
  "matchType": "EXACT",
  "status": "ENABLED"
}
```

Applied on 2026-12-13 at 11:03 UTC. Negative keyword ID: `2388659255`.

## Decision rule

- **Scale / keep:** at least one install or paid-unit signal with CPA at or below 3.50 EUR, or clear relevant engagement while the sample remains below 30 taps.
- **Stop / revise:** 30+ Test 1 taps with zero installs, a clear irrelevant-query pattern, or 20 EUR cumulative Test 1 spend without evidence of paid-unit lift.

Scheduled review points: 2026-12-20 (7 days) and 2026-12-27 (14 days).

## Interim observation — 2026-12-19

For 2026-12-13 through 2026-12-18, the new group and all six exact keywords were still `RUNNING` but recorded zero impressions, taps, and spend. The existing Manual group received all campaign delivery: 291 impressions, 14 taps, and 2.90 EUR spend, with zero attributed installs. This is not sufficient evidence to alter the test: keep its configuration unchanged and reassess at the scheduled seven-day review.

## Seven-day review — 2026-12-20

Complete data through 19 December remains consistent with the interim observation: Test 1 has no delivery, whereas the campaign total is 336 impressions, 17 taps, and 3.74 EUR spend, all without attributed installs. This does not meet the test's stop threshold because the isolated group has no sample and campaign spend/taps remain well below the guardrails. Keep the configuration unchanged and use the 27 December review to decide whether to prepare a focused delivery diagnosis.

## Nine-day review — 2026-12-22

The exact group is still live but has no auction sample. MC has instead accumulated 417 impressions, 22 taps, and 4.87 EUR of existing Manual-group spend, with zero attributed installs. This is not a conversion verdict on the exact terms. Preserve the current control until 27 December; if delivery remains zero, the next proposed test must be a narrow delivery diagnostic, not a CPA or price change.
