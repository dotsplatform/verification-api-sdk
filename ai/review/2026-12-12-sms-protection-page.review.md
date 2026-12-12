# Review — DEV-19187 SMS protection page: verification-api-sdk part

Client methods for the verification endpoints added in verification PR #60
(https://bitbucket.org/dotsplatform/verification/pull-requests/60).

## What changes

- `getSmsBreakerState(accountId): SmsBreakerStateDTO` — GET `/api/accounts/{a}/sms-breaker`.
- `resetSmsBreaker(accountId): SmsBreakerStateDTO` — POST `/api/accounts/{a}/sms-breaker/reset`.
- `storeSmsBreakerSettings(accountId, SmsBreakerOverridesDTO): SmsBreakerStateDTO` — PUT `.../settings` as JSON.
  The service **replaces all overrides**; always send every field (null = platform-wide value).
- `getCodesCounts(accountId, CodesCountsFiltersDTO): CodesCountsDTO` — GET `.../verification/codes/daily-counts`
  with `bucket=day|hour` and `groupByTypeAndStatus` (hour range ≤ 8 days, split ≤ 92 days).
- DTOs: `SmsBreakerStateDTO`, `SmsBreakerSettingsDTO`, `SmsBreakerSettingDTO` (value / globalValue / source),
  `SmsBreakerLiveStateDTO`, `SmsBreakerBucketDTO`, `SmsBreakerOverridesDTO`, `CodesCountsFiltersDTO`,
  `CodeCountDTO`, `CodesCountsDTO`.
- Test support: `FakeHttpVerificationClient` records sent requests (Guzzle history middleware).

## Breaking changes / migrations

None. Additive only; existing methods untouched.

## Risks

- The methods throw Guzzle exceptions on errors (no silent empty DTO): callers must catch and show "unavailable".
- Needs verification #60 deployed before a caller uses them (404 otherwise).

## Performance

One HTTP request per call, no retries, no loops. **Low.**

## Tests

`vendor/bin/phpunit`: 15 tests pass (4 new in `SmsBreakerTest`). PHPStan fails to start in this environment
(PHP 8.5 vs the bundled phpstan 1.x: "severe errors"), the same on clean master.

## Release

Tag a minor version (v2.7.0) after merge; livesite bumps `dotsplatform/verification-api-sdk` to it.
