# Day 6: Test Harness & Code Validation

**Project:** Alfriston Camping (Yii2)  |  **Status:** Plan drafted. Tests are not written or run yet.

## Assignment: Day 6: Test Harness & Code Validation

**Goal:** validate AI code with tests. The project has Codeception/PHPUnit in `composer.json`, but there is no `tests` folder yet.

**Courses (Required):** Give Claude a feedback loop; Verification skills.

**Steps**
1. Create the test setup (Codeception unit suite) and add the test command to `CLAUDE.md`.
2. Ask Claude to write unit tests for:
   - `PlateHelper::normalise` and `matchKey` (look-alike characters O/0, I/1, S/5, B/8, Z/2, G/6; two different plates must not wrongly match where avoidable).
   - `AnprService::window()` (entry and exit windows, `exitPolicy` Booked|Any, same-day stay when "Entry from" is later than "Entry until").
3. Run the tests **before** changing code and record failures. Failures here are real findings (for example, matchKey may be too loose, and the same-day window may break).
4. Fix one issue with Claude, running the tests after each change.
5. Human review of the final diff and tests.

**Submit:** code + tests + run output before and after + list of issues found and fixed.
**Reviewer checks:** tests exercise the change; all pass at the end; review notes present.


## Deliverables


Status: **plan only. No tests exist or have been run yet.**

## Setup (first task)

- `composer.json` already lists Codeception and PHPUnit; `codeception.yml` exists; `tests/` does not.
- Create a Codeception unit suite, confirm `vendor/bin/codecept run unit` works, and write the exact command into `CLAUDE.md` under "Tests".

## Areas to test

### 1. `PlateHelper` (`common/helpers/PlateHelper.php`)

- `normalise`: spaces, dashes, lower case, empty string.
- `isValid`: length 1, 2, 8 and 9.
- `matchKey`: `AB12 XYZ` equals `AB12XYZ`; look-alike pairs (O and 0, I and 1, S and 5, B and 8, Z and 2, G and 6) give the same key.
- Document the cases where two different real plates give the same key (the key may be too loose). These are findings, not failures to hide.

### 2. `AnprService::window()` (`common/components/AnprService.php`)

- Normal stay: entry from and until, with `exitGraceHours` 0 and 12.
- `exitPolicy` Booked and Any.
- Same-day stay when "Entry from" is later than "Entry until" (this may break).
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


