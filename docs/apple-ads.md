# Apple Ads CLI

The Apple Ads commands are designed for an agent or an operator: read commands are safe, every output can be emitted as JSON, and a mutation requires an explicit `--confirm`.

## Configuration

Store the private key in your secret manager or outside this repository, then set the following environment variables:

```dotenv
APPLE_ADS_CLIENT_ID=...
APPLE_ADS_TEAM_ID=...
APPLE_ADS_KEY_ID=...
APPLE_ADS_ORG_ID=...
APPLE_ADS_AD_ACCOUNT_ID=... # Required by the Platform API
APPLE_ADS_API_VERSION=platform
APPLE_ADS_CURRENCY=EUR
APPLE_ADS_PRIVATE_KEY=/secure/path/apple-ads-private-key.pem
# Optional: set this when a secrets manager supplies an already-issued token.
APPLE_ADS_ACCESS_TOKEN=
```

To operate more than one app, keep each Apple Ads context under a stable alias. The v5 campaign-group mapping and Platform API ad-account mapping are separate because their IDs are not interchangeable:

```dotenv
APPLE_ADS_ORGANIZATIONS='{"terminal-madness":"5755220","tma":"7413530","tmr":"19821691"}'
APPLE_ADS_AD_ACCOUNTS='{"terminal-madness":"...","tma":"...","tmr":"..."}'
```

Without `APPLE_ADS_ACCESS_TOKEN`, the client obtains and caches an OAuth access token using the client-credentials flow. The default connector is the Apple Ads Platform API (`https://api.ads.apple.com/v1`) and scopes requests with `adAccountId`. Set `APPLE_ADS_API_VERSION=v5`, `APPLE_ADS_BASE_URL=https://api.searchads.apple.com/api/v5`, and `APPLE_ADS_ORG_ID` only while completing a legacy migration.

## Commands

```sh
php artisan appleads:campaigns:list --json
php artisan appleads:campaigns:list --org=tmr --json
php artisan appleads:campaigns:show 123456789 --json

# This is a dry run: no remote change is made.
php artisan appleads:campaigns:update 123456789 --daily-budget=25.50 --status=PAUSED --json

# This applies exactly the shown payload.
php artisan appleads:campaigns:update 123456789 --daily-budget=25.50 --status=PAUSED --confirm --json
```

The mutable campaign fields are `--name`, `--daily-budget`, `--status` (`ENABLED` or `PAUSED`), and repeated `--country=ES` options. The client sends Apple’s required `{"campaign": ...}` partial-update envelope.

## Platform operations for agents

`appleads:platform` accepts Apple’s documented Platform API JSON bodies unchanged. It is intentionally a thin, auditable interface: read operations execute immediately, while every create or update is a dry run unless `--confirm` is present.

```sh
# Performance and keyword discovery
php artisan appleads:platform accounts:discover --json
php artisan appleads:platform adgroups:list --campaign-id=123 --json
php artisan appleads:platform reports:campaigns --start=2026-11-01 --end=2026-11-30 --json
php artisan appleads:platform reports:adgroups --campaign-id=123 --start=2026-11-01 --end=2026-11-30 --json
php artisan appleads:platform reports:campaigns --org=tmr --campaign-id=123 --start=2026-11-01 --end=2026-11-30 --json
php artisan appleads:platform reports:keywords --campaign-id=123 --start=2026-11-01 --end=2026-11-30 --json
php artisan appleads:platform keywords:list --campaign-id=123 --json

# The payload is sent unchanged to the Platform API only with --confirm.
php artisan appleads:platform keywords:update --keyword-id=456 --payload='{"bid":{"amount":"1.20","currency":"EUR"},"status":"ENABLED"}' --confirm --json
php artisan appleads:platform keywords:create --payload='{"adGroupId":789,"text":"productivity","matchType":"EXACT","status":"ENABLED","bid":{"amount":"1.20","currency":"EUR"}}' --confirm --json
php artisan appleads:platform negative-keywords:create --payload='{"campaignId":123,"text":"unrelated game","matchType":"EXACT","status":"ENABLED"}' --confirm --json
php artisan appleads:platform campaigns:create --payload=@campaign.json --confirm --json
php artisan appleads:platform adgroups:create --payload=@adgroup.json --confirm --json
```

`accounts:discover` calls the unscoped Platform API ACL endpoint and returns the accessible ad accounts and their roles. Use the returned account ID to populate `APPLE_ADS_AD_ACCOUNT_ID` or the matching entry in `APPLE_ADS_AD_ACCOUNTS`; do not reuse a v5 organization ID as an ad account ID.

For `campaigns:create` and `adgroups:create`, compose the complete payload from Apple’s current schema. This permits individual-country campaigns and independent daily budgets, while avoiding unsafe defaults for promoted app, targeting, bid strategy, creative, or currency.

## Apple API migration

Apple has deprecated Campaign Management API v5 and says it will sunset on 26 January 2027. This client uses the Platform API by default; legacy v5 remains an opt-in transition setting. See [Apple’s Platform API](https://developer.apple.com/documentation/apple-ads-platform-api).

## App Store Connect sales context

Use the App Store Connect commands alongside Apple Ads to assess units and developer proceeds by country. These are read-only:

```sh
# Direct, unmodified daily Sales and Trends report from Apple.
php artisan appstoreconnect:sales:report --date=2026-12-10 --json

# Locally synced data, grouped by market or app. Proceeds are kept separate by currency.
php artisan appstoreconnect:sales:summary --from=2026-11-01 --to=2026-11-30 --app-id=6740811766 --group-by=country --json
php artisan appstoreconnect:sales:summary --from=2026-11-01 --to=2026-11-30 --group-by=app --json
```

Run the existing `sales:sync --date=YYYY-MM-DD` job to persist a daily report before requesting a local summary. `Units` are reported by Apple product type; filter with `--product-type` when comparing downloads to ads.
