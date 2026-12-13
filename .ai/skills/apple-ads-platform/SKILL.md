---
name: apple-ads-platform
description: Inspect and operate Apple Ads campaigns in this Laravel project through its agent-safe Artisan CLI. Use for campaign performance, keywords, bids, campaign creation, or Apple Ads Platform API testing.
---

# Apple Ads Platform operations

Use the project’s Artisan CLI; do not make ad-hoc HTTP calls or expose credentials. The connector targets Apple Ads Platform API by default, but this project may deliberately run the legacy v5 connector during migration. Detect the configured mode before declaring a blocker.

## Before a live test

Read [../../../docs/apple-ads.md](../../../docs/apple-ads.md) for the local configuration and command reference.

The `.env` must provide `APPLE_ADS_CLIENT_ID`, `APPLE_ADS_TEAM_ID`, `APPLE_ADS_KEY_ID`, and `APPLE_ADS_PRIVATE_KEY`. `APPLE_ADS_PRIVATE_KEY` must be a readable absolute path outside version control. Do not print or commit any of these values.

For a multi-app setup, select the intended configured alias with `--org=<alias>` on every campaign, report, keyword, or mutation command.

- With `APPLE_ADS_API_VERSION=v5`, require `APPLE_ADS_ORGANIZATIONS`; use its aliases with the v5 campaign-management commands. The known mapping for this workspace is `terminal-madness=5755220`, `tma=7413530`, and `tmr=19821691`.
- With `APPLE_ADS_API_VERSION=platform`, require `APPLE_ADS_AD_ACCOUNT_ID` or an alias in `APPLE_ADS_AD_ACCOUNTS`. Do not assume v5 `orgId` values are valid Platform API `adAccountId` values.

If the v5 alias map is absent, request that the user add it rather than falling back to the parent organization, which has no direct campaigns.

Start with non-mutating reads:

```sh
php artisan appleads:test-auth
php artisan appleads:campaigns:list --json
php artisan appleads:platform reports:campaigns --campaign-id=<id> --start=YYYY-MM-DD --end=YYYY-MM-DD --json
php artisan appleads:platform reports:keywords --campaign-id=<id> --start=YYYY-MM-DD --end=YYYY-MM-DD --json
php artisan appleads:platform keywords:list --campaign-id=<id> --json
```

For the currently configured v5 migration mode, use only these commands instead:

```sh
php artisan appleads:test-auth --org=tmr
php artisan appleads:campaigns:list --org=tmr --json
php artisan appleads:campaigns:show <campaign-id> --org=tmr --json
```

Report failed authentication or authorization without retrying repeatedly. A missing `adAccountId` or insufficient Apple API role is a configuration blocker, not a reason to guess credentials.

## Mutations

All writes are dry runs until `--confirm` is supplied. Inspect the returned payload and explain its effect before adding that flag. Use the narrow campaign update command for name, state, and daily budget. Use `appleads:platform` with a JSON payload for full Platform API resources:

```sh
php artisan appleads:campaigns:update <id> --status=PAUSED --json
php artisan appleads:platform keywords:update --keyword-id=<id> --payload='{"bid":{"amount":"1.20","currency":"EUR"}}' --json
php artisan appleads:platform campaigns:create --payload=@campaign.json --json
```

Only rerun the exact command with `--confirm` when the user has authorized the specified remote change. `campaigns:create` and `adgroups:create` require the Platform API and complete Apple payloads; do not invent targeting, promoted app, creative, or bid-strategy values.

## Official references

- [Apple Ads Platform API overview](https://developer.apple.com/documentation/apple-ads-platform-api)
- [OAuth and access setup](https://developer.apple.com/documentation/apple-ads-platform-api/implementing-oauth-for-the-apple-ads-platform-api)
- [Campaign endpoints and payload schemas](https://developer.apple.com/documentation/apple-ads-platform-api/campaigns-endpoints)
- [Keyword endpoints](https://developer.apple.com/documentation/apple-ads-platform-api/keywords-endpoints)
- [App Store reporting endpoints](https://developer.apple.com/documentation/apple-ads-platform-api/apps-reports-endpoints)

Apple’s former Campaign Management API v5 is deprecated and ends on 26 January 2027. Use it only when the project is explicitly configured with `APPLE_ADS_API_VERSION=v5` for migration work.
