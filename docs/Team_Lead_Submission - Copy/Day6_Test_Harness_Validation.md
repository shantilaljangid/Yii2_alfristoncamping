# Day 6: Test Harness & Code Validation

**Project:** Alfriston Camping (Yii2)  |  **Status:** Plan drafted. Tests are not written or run yet.


Status: **plan only. No tests exist or have been run yet.**

## Setup (first task)

- `composer.json` already lists Codeception and PHPUnit; `codeception.yml` exists; `tests/` does not.
- Create a Codeception unit suite, confirm `vendor/bin/codecept run unit` works, and write the exact command into `CLAUDE.md` under "Tests".

## Areas to test

### 1. `PlateHelper` (`common/helpers/PlateHelper.php`)

- `normalise`: spaces, dashes, lower case, empty string.
- `isValid`: length 1, 2, 8 and 9.
- `matchKey`: `AB12 XYZ` equals `AB12XYZ`; look-alike pairs (O and 0, I and 1, S and 5, B and 8, Z and 2, G and 6) give the same key.
- Document the cases where two different real plates give the same key (first review: the key is loose). These are findings, not failures to hide.

### 2. `AnprService::window()` (`common/components/AnprService.php`)

- Normal stay: entry from and until, with `exitGraceHours` 0 and 12.
- `exitPolicy` Booked and Any.
- Same-day stay when "Entry from" is later than "Entry until" (first review: this can break).
- Time zone: results around midnight and the clock change days.

## Method

1. Write the tests first and run them **before** changing any code. Record the failures.
2. Fix one issue at a time. Run the tests after every change.
3. Human review of the final diff and tests before commit.

## Results (fill in)

| Run | Passed | Failed | Notes |
|---|---|---|---|
| Before changes | | | |
| After changes | | | |

## Issues found and fixed

| # | Issue | Fixed? | How |
|---|---|---|---|
| | | | |
