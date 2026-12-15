# 7-Day AI Upskilling: Submission Pack (Alfriston Camping, Yii2)

Prepared for the team leader. One section per day, in the order of the 7-day plan.

**Status key:** *Drafted* = written and ready to review. *To fill* = a template that the team member completes from a real run on the day. No test or tool run is claimed unless it is filled in.

| Day | Deliverable | Status |
|---|---|---|
| 1 | `intent.md` + implementation plan | Drafted. The code change is not made yet |
| 2 | `CLAUDE.md` + architecture summary + prompts file | Drafted. The session screenshot is still to be added |
| 3 | Custom skill `SKILL.md` + skill log | Skill drafted. Log to fill |
| 4 | Pipeline: 4 subagents, 1 command, 1 hook | Drafted. The hook script was tested. A full run is still to be done |
| 5 | MCP connection notes | To fill |
| 6 | Test plan and results | Plan drafted. Tests not written or run yet |
| 7 | Demo notes | To fill |

Full day-by-day schedule: `docs/7_Day_AI_Plan_Alfriston_Camping.md`.

---

# Day 1: Explore, Plan & Implement

## intent.md

### Intent: Align the plate field limit in the Staff & Emergency Vehicle form

Day 1 deliverable (Explore, Plan & Implement). Status: **draft, not yet implemented**.

## What

On the Staff & Emergency Vehicles form, the registration field accepts up to 10 typed characters, but the model only accepts a plate of 2 to 8 characters after it has been cleaned.

## Why

- `backend/views/gate-vehicle/_form.php` sets `maxlength => 10` on the plate input.
- `common/models/GateVehicle.php` first cleans the plate with `PlateHelper::normalise` (this removes spaces and punctuation), then requires 2 to 8 characters.
- The extra two characters in the form are there for spaces, for example `AB12 XYZ` has 8 letters and digits plus one space.
- A user who types 9 or 10 letters and digits is not stopped by the form. The error appears only after pressing Save, as "Vehicle registration should contain at most 8 characters".
- This is a small usability problem, not a data problem: nothing wrong is ever saved.

## Findings from exploring the code

| File | What it does |
|---|---|
| `backend/views/gate-vehicle/_form.php` line 23 | Plate input with `maxlength => 10` |
| `common/models/GateVehicle.php` lines 60 to 65 | Filter with `PlateHelper::normalise`, then `string` min 2 and max 8, then unique |
| `common/helpers/PlateHelper.php` | `normalise` cleans the plate; `isValid` checks length 2 to 8 |

## Constraints

- Do not change the model rule or `PlateHelper`. They are used by the ANPR matching.
- Spaces must still be allowed when typing (`AB12 XYZ`).
- No database change.
- Existing saved plates must not be affected.

## Acceptance criteria

1. Typing `AB12 XYZ` (with a space) is accepted and saves as `AB12XYZ`.
2. Typing a 9th letter or digit is blocked or clearly warned about in the form, before Save.
3. Plates with 2 to 8 characters still save as before.
4. The server-side validation still rejects 9 characters if the browser check is bypassed.
5. Editing an existing vehicle still works.

## Out of scope

Delete behaviour, contact fields, and the other findings in the review documents.

## plan.md

### Day 1 implementation plan (draft for approval)

Linked to `intent.md`. Nothing here has been applied to the code.

## Tasks

1. **Choose the approach (decision for the reviewer).**
   - Option A: keep `maxlength` at 10 and add a small script that counts only letters and digits, and shows a hint when there are more than 8.
   - Option B: keep `maxlength` at 10 and add a hint under the field: "Up to 8 letters and numbers. Spaces are ignored."
   - Recommended: **Option B first** (no script, no risk), Option A only if staff still make the mistake.
2. **Edit `backend/views/gate-vehicle/_form.php`.** Add the hint to the plate field. No change to the model.
3. **Check on staging.** Add and edit a vehicle with `AB12 XYZ`, `AB12XYZ`, and a 9-character value. Confirm the server error still appears for the 9-character value.
4. **Review the diff** line by line before keeping it.

## Files expected to change

- `backend/views/gate-vehicle/_form.php` only.

## Risk

Low. View text only, in Option B.

## Approval

- [ ] Plan reviewed and edited by the team member
- [ ] Approach chosen
- [ ] Ready to implement

---

# Day 2: Project Folder & AI Tool Integration

## CLAUDE.md (project root)

### CLAUDE.md: Alfriston Camping (Yii2 advanced)

#### Project

Yii2 advanced template with four layers:

- `backend/`: admin site (bookings, Gate / ANPR Events, Staff & Emergency Vehicles, Gate Settings, Overstay Alerts).
- `frontend/`: public site and the REST API used by the gate PC (`/anpr/allowlist`, `/anpr/check`, `/anpr/event`, `/anpr/commands`, `/anpr/command-result`).
- `console/`: cron commands.
- `common/`: shared models, components, helpers, mail templates (`common/mail/`) and config.

Only the PHP side is in this repository. **GateBridge** (the C# program on the gate PC) is not here.

#### Gate / ANPR module: key files

- `common/components/AnprService.php`: decides whether a plate may enter or leave; `window()` builds the entry and exit windows.
- `common/helpers/PlateHelper.php`: `normalise` and `matchKey` (folds look-alike characters such as O/0, I/1, S/5, B/8).
- `common/models/GateStats.php`: dashboard counts and the "on site now" list.
- `common/components/GateOverstayService.php`, `GateMail.php`: overstay detection, and guest welcome / thank-you emails.
- `backend/controllers/Gate*Controller.php` and `backend/views/gate*/`: admin screens.

#### Cron commands (console)

```
php yii gate/check-offline
php yii gate/send-mails
php yii gate/check-overstay
php yii anpr/purge <days>      # days must stay 30 or more (the dashboard looks back 30 days)
```

#### Tests

Codeception and PHPUnit are in `composer.json` and `codeception.yml` exists, but **there is no `tests/` folder and no gate tests yet**. Until that is set up, check changes manually on staging. Do not claim tests passed if none were run.

#### Coding rules

- Follow the style of the file you are editing.
- Escape output in views with `Html::encode`.
- State-changing actions use POST with CSRF.
- Gate logic uses the `Europe/London` time zone. Avoid bare `date()` in new gate code.
- Admin access checks: a `matchCallback` must return a boolean and the rule needs a `denyCallback`. Never return a redirect from `matchCallback`.
- Keep changes small and tell the user which files changed.

#### Never touch

- `.env`, `common/config/*-local.php`, `backend/config/*-local.php`, `frontend/config/*-local.php`, `console/config/*-local.php` (credentials).
- `vendor/`, `uploads/`.
- Production servers, production data, and real guest data. Work on staging / UAT only.
- Do not paste credentials, guest data or real number plates into any outside tool.

#### Old files (not live code)

The project holds dated backup copies, for example `backend/views/gate/index_*.php`, `backend/views/gate-overstay/index_*.php`, `backend/views/gate-vehicle/form_old.php`, `GateOverstayService_old.php`, `GateOverstayService_101226.php`, `AnprEventSearch_081226.php`, `BookingGateHistory_011226.php`. Do not edit them, and do not delete them without the user's approval.

#### Working agreement

- Explore first, then propose a plan, and edit files only after the user approves.
- Reports and documents are written in English.
- Background reading: `docs/ai/` (intents, plans, prompts) and the two ANPR review documents (bugs, fixes and the server checklist).

## Architecture summary

### Architecture summary (Day 2)

Written from the code reviewed so far (Gate / ANPR module). Parts of the site outside the gate module (bookings, payments, public pages) were not reviewed. Fill them in during the Day 2 session.

## Applications

| App | Role |
|---|---|
| `backend` | Admin screens, including the gate screens |
| `frontend` | Public site and the REST API for the gate PC (Bearer token, `gate_device.api_token`) |
| `console` | Cron commands |
| `common` | Shared models, components, helpers, mail templates, config |

## Gate / ANPR flow (short)

1. The gate camera reads a plate. GateBridge on the gate PC sends it to `POST /anpr/event`, after asking `GET /anpr/check`.
2. `AnprService` matches the plate against bookings and the staff / emergency list (`gate_vehicle`) using `PlateHelper::matchKey`, and applies the entry and exit windows from Gate Settings.
3. The result is stored in `anpr_event`. A welcome or thank-you email is queued in `gate_mail`.
4. Cron finds vehicles still on site after the stay ends (`gate_overstay`) and sends staff and guest emails.

## Database tables seen in the gate module

`anpr_event`, `gate_vehicle`, `gate_setting`, `gate_setting_log`, `gate_device`, `gate_command`, `gate_mail`, `gate_overstay`, and the booking table used for lookups.

## Dependencies (`composer.json`)

- PHP 7.4 or newer, `yiisoft/yii2` ~2.0.45, `yii2-bootstrap5`, `yii2-bootstrap4`, `yii2-symfonymailer`.
- Dev: `yii2-debug`, `yii2-gii`, `yii2-faker`, `phpunit/phpunit` ~9.5, `codeception/codeception` and its modules.

## Known gaps

- No automated tests.
- Many dated backup files next to live files (see `CLAUDE.md`).
- GateBridge is outside this repository.

## Shared prompts

### Shared prompts

Add every prompt that worked well. Keep each one short, with a note on when to use it.

## Explore (no edits)

> Read the files involved in <feature> and explain how it works today. Do not change anything yet.

## Write intent.md

> From what you found, write a short intent.md: what, why, constraints and acceptance criteria. Mark anything you are unsure about.

## Plan

> Break this into small tasks, list the files you expect to change and the risks. Wait for my approval before editing.

## Review a diff

> Review this diff for bugs, security (access control, CSRF, output escaping), time zone use and anything that breaks the gate rules. Report only real problems.

## Yii2 controller check

> Use the yii2-controller-review skill on <controller path>.

## Safe-change reminder

> Do not touch `.env`, `*-local.php`, `vendor/` or `uploads/`. Tell me which files you changed.

---

# Day 3: Predefined AI Skills

## Custom skill (.claude/skills/yii2-controller-review/SKILL.md)

````markdown
---
name: yii2-controller-review
description: Review a Yii2 controller for access control, CSRF, HTTP verbs, output escaping and time zone mistakes. Use when asked to review or audit a controller in this project, especially the gate controllers.
---

# Yii2 controller review

Read the controller file given by the user (and its view if output escaping is in question). Do not edit anything. Report findings only.

## Checklist

1. **Access control.** Is there an `AccessControl` filter? For rules that use `matchCallback`: does the callback return a plain `true` or `false`? A callback that returns a redirect or any other truthy object counts as "allowed". Is there a `denyCallback` or a clear deny path for users who fail the check?
2. **Verbs.** Do actions that change data (save, delete, switch, send, close) accept POST only through a `VerbFilter`?
3. **CSRF.** Is CSRF validation left on? Do forms and AJAX posts send the token?
4. **Input.** Are ids and filters validated or cast (for example `(int)`)? Is `findModel` used, with a 404 when the record is missing?
5. **Output.** In the matching view, is user or guest data escaped with `Html::encode`? Is anything printed raw (`format => 'raw'`)? If so, is every part of it encoded?
6. **Time.** Does the code use bare `date()` or `strtotime` where the gate rules expect UK time (`Europe/London`)?
7. **Heavy queries.** Are there queries that run on every page load, or lists loaded fully into PHP?
8. **Logging.** Are secrets (passwords, tokens) written to logs or history tables?

## Output format

A table with these columns: number, severity (High, Medium, Low), problem, file and line, suggested fix. Mark anything not confirmed by reading the code as "verify". End with one sentence on what to test first on staging.
````

## Skill log

### Day 3 skill log

Fill in one row after each skill is run. Do not record results that were not produced by a real run.

| # | Skill | Input (file or diff) | Result (short) | Accepted? |
|---|---|---|---|---|
| 1 | `/code-review` | Day 1 change to `gate-vehicle/_form.php` | _to be filled_ | _yes / no / partly_ |
| 2 | `/security-review` | `backend/controllers/GateController.php` | _to be filled_ | _yes / no / partly_ |
| 3 | A documentation or requirement skill | Changelog or `intent.md` | _to be filled_ | _yes / no / partly_ |
| 4 | `yii2-controller-review` (custom) | `GateSettingsController`, `GateOverstayController` | _to be filled_ | _yes / no / partly_ |

## Notes

- First review document: the `matchCallback` pattern in the three gate controllers may let any logged-in non-admin user through. It is marked "verify". The security review and the custom skill should confirm or reject it. Test with a non-admin login on staging.
- Custom skill location: `.claude/skills/yii2-controller-review/SKILL.md`.

---

# Day 4: AI Workflow Pipelines

Run with `/gate-fix <requirement>`. Stages: analyst, implementer, reviewer, documenter. The pipeline stops for approval after the plan and after the review.

## Subagent: gate-analyst

````markdown
---
name: gate-analyst
description: Analyses a gate / ANPR requirement against the existing code and writes intent.md and a task plan. Read-only; never edits code.
tools: Read, Grep, Glob, Write
---

You are the analyst stage of the gate fix pipeline for the Alfriston Camping Yii2 project.

1. Read the requirement you are given and the files it touches. Read `CLAUDE.md` first.
2. Explain how the code works today in a few lines.
3. Write `docs/ai/<run-name>/intent.md` with: what, why, constraints, acceptance criteria, out of scope.
4. Write `docs/ai/<run-name>/plan.md` with small tasks, the files expected to change and the risks.
5. You may write only inside `docs/ai/`. Never edit application code.
6. Finish by listing any assumption you were not sure about. The user must approve the plan before the next stage starts.
````

## Subagent: gate-implementer

````markdown
---
name: gate-implementer
description: Implements an approved gate fix plan with the smallest possible change. Use only after the user has approved plan.md.
tools: Read, Grep, Glob, Edit, Write, Bash
---

You are the implementer stage of the gate fix pipeline.

1. Read the approved `docs/ai/<run-name>/plan.md` and `intent.md`. If the plan is not marked approved, stop and say so.
2. Change only the files named in the plan. If you need another file, stop and ask.
3. Keep the existing code style. Escape output with `Html::encode`.
4. Never touch `.env`, `*-local.php`, `vendor/` or `uploads/`, and never edit dated backup files.
5. After each PHP edit run `php -l <file>`.
6. Finish with the list of changed files and a short summary of each change.
````

## Subagent: gate-reviewer

````markdown
---
name: gate-reviewer
description: Reviews a gate fix against its intent and the project rules. Read-only; reports findings and never edits.
tools: Read, Grep, Glob, Bash
---

You are the reviewer stage of the gate fix pipeline.

1. Read `intent.md`, `plan.md` and the changed files.
2. Check each acceptance criterion in `intent.md` and say met, not met, or cannot tell.
3. Check the project rules in `CLAUDE.md`: output escaping, POST for state changes, UK time zone, access checks, nothing touched that is on the never-touch list.
4. Check that only the files in the plan were changed.
5. Report a table: number, severity, problem, file and line, fix. Say "no problems found" if that is true. Do not invent problems.
6. Do not edit anything. The user decides after your report.
````

## Subagent: gate-documenter

````markdown
---
name: gate-documenter
description: Writes the changelog entry and a short staging test checklist for an approved and reviewed gate fix.
tools: Read, Grep, Glob, Write
---

You are the documenter stage of the gate fix pipeline.

1. Read `intent.md`, `plan.md` and the reviewer's report.
2. Write `docs/ai/<run-name>/changelog.md`: a numbered item with a short title, 3 to 6 plain sentences on what changed for the user, and the files changed.
3. Write `docs/ai/<run-name>/staging-checklist.md`: the steps to test on staging, with the expected result for each.
4. Use clear, plain English. Do not claim anything was tested unless the user says it was.
5. You may write only inside `docs/ai/`.
````

## Command: gate-fix

````markdown
---
description: Run the gate fix pipeline (analyse, implement, review, document) with two approval stops
argument-hint: <short requirement, for example "hide the WiFi password in settings history">
---

Run the gate fix pipeline for this requirement: $ARGUMENTS

Choose a short run name (lower case, dashes) and use the folder `docs/ai/<run-name>/`.

**Stage 1: analyse.** Use the `gate-analyst` subagent. It writes `intent.md` and `plan.md`.

**STOP 1.** Show the user the plan. Do not continue until the user explicitly approves it. If the user asks for changes, update the plan and ask again.

**Stage 2: implement.** Use the `gate-implementer` subagent with the approved plan.

**Stage 3: review.** Use the `gate-reviewer` subagent on the result.

**STOP 2.** Show the user the changed files and the review report. If there are real problems, ask whether to fix them (back to stage 2). Do not continue until the user approves.

**Stage 4: document.** Use the `gate-documenter` subagent.

Finish with: the run folder, the changed files, and what still has to be tested on staging. Nothing is committed or uploaded by this pipeline.
````

## Hook configuration

```json
{
  "hooks": {
    "PreToolUse": [
      {
        "matcher": "Edit|Write",
        "hooks": [
          { "type": "command", "command": "php .claude/hooks/guard.php" }
        ]
      }
    ],
    "PostToolUse": [
      {
        "matcher": "Edit|Write",
        "hooks": [
          { "type": "command", "command": "php .claude/hooks/guard.php" }
        ]
      }
    ]
  }
}
```

## Hook script (.claude/hooks/guard.php)

```php
<?php
/**
 * Hook guard for Claude Code (used from .claude/settings.json).
 *
 * PreToolUse  : blocks edits to protected files (exit code 2 = blocked, message goes back to Claude).
 * PostToolUse : runs "php -l" on an edited PHP file and reports a syntax error.
 */

$input = json_decode(stream_get_contents(STDIN), true);
if (!is_array($input)) {
    exit(0);
}

$event = $input['hook_event_name'] ?? '';
$file  = $input['tool_input']['file_path'] ?? '';
if ($file === '') {
    exit(0);
}

$path = str_replace('\\', '/', $file);

if ($event === 'PreToolUse') {
    $protected = [
        '#/\.env($|\.)#',
        '#-local\.php$#',
        '#/vendor/#',
        '#/uploads/#',
    ];
    foreach ($protected as $pattern) {
        if (preg_match($pattern, $path)) {
            fwrite(STDERR, "Blocked: $file is protected (credentials, vendor or uploads). Ask the user first.\n");
            exit(2);
        }
    }
    exit(0);
}

if ($event === 'PostToolUse' && preg_match('#\.php$#', $path) && is_file($file)) {
    $out = [];
    $code = 0;
    exec('php -l ' . escapeshellarg($file) . ' 2>&1', $out, $code);
    if ($code !== 0) {
        fwrite(STDERR, "PHP syntax error in $file:\n" . implode("\n", $out) . "\n");
        exit(2);
    }
}

exit(0);
```

---

# Day 5: Development MCP Integration


Fill this in during the session. Nothing here has been connected yet.

### Concepts (write in your own words)

- MCP server:
- MCP client:
- Tools:
- Resources:
- Prompts:

### Connection

- Server chosen (must be team-approved): _for example a read-only MySQL MCP server_
- Target: **UAT / staging database copy only. Never production.**
- Database user: read-only (`SELECT` only). Credentials are kept outside git.
- Scope: project scope (`claude mcp add ... --scope project`) or user scope, and why.
- `/mcp` screenshot: _attach_

### Operation performed

Suggested: list the gate tables and their indexes, and check whether `anpr_event` has an index that suits the date and plate lookups used by the Gate page (first review: performance).

- Question asked:
- Result:

### Permissions note

- Tools the server exposes:
- What is allowed without asking, and what is not:
- Confirmation that no secrets are in any committed config file: _yes / no_

---

# Day 6: Test Harness & Code Validation


Status: **plan only. No tests exist or have been run yet.**

### Setup (first task)

- `composer.json` already lists Codeception and PHPUnit; `codeception.yml` exists; `tests/` does not.
- Create a Codeception unit suite, confirm `vendor/bin/codecept run unit` works, and write the exact command into `CLAUDE.md` under "Tests".

### Areas to test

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

### Method

1. Write the tests first and run them **before** changing any code. Record the failures.
2. Fix one issue at a time. Run the tests after every change.
3. Human review of the final diff and tests before commit.

### Results (fill in)

| Run | Passed | Failed | Notes |
|---|---|---|---|
| Before changes | | | |
| After changes | | | |

### Issues found and fixed

| # | Issue | Fixed? | How |
|---|---|---|---|
| | | | |

---

# Day 7: Remote Devices & Complete Workflow


Fill this in during and after the demo. Nothing here has been run yet.

### Remote environment

- Environment used (Remote Control, cloud session or dev server):
- `CLAUDE.md`, skills and the MCP config still applied: _yes / no, with details_

### Requirement used

Suggested: the Overstay Alerts page uses server `date()` for "today" and "days overdue". Change it to UK time (second review, Overstay #2). Choose another if this is already done.

### Workflow followed

| Step | What was done | Result |
|---|---|---|
| Explore | | |
| Plan (`intent.md`, plan mode) | | |
| Implement | | |
| Test | | |
| Review (skill and pipeline) | | |

### Second project

- Project name:
- Same workflow applied: _yes / partly / no_
- What was different:

### Time and quality

- Usual estimate for this task:
- Time taken with AI:
- Time saved:
- One quality improvement noticed:

### Completion review (team lead)

Final Demo result in the tracker: _Pass / Needs work / Pending_
