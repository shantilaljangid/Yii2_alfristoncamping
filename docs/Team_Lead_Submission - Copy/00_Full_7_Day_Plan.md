# 7-Day AI Upskilling Plan: Alfriston Camping (Yii2) Project

Day-by-day plan based on `7_day_AI_upskilling_plan.docx` and `7_Day_AI_Assignments 1.docx`.
The common training project is **Alfriston Camping** (Yii2 advanced: `backend`, `frontend`, `console`, `common`).
All hands-on work uses the **Gate / ANPR Events** module, with the findings from the two review documents as real requirements.

- Review 1: "ANPR Events System: Review, Bugs and Improvements"
- Review 2: "ANPR Events System: Remaining Review (Views, Emails, History, Server Checklist)"

## Rules for every day

- Session: 2 hours (concept 20 min, demo 20 min, hands-on 50 min, Q&A 15 min, outcome review 15 min).
- Before the session: finish the Required Claude Academy courses (20–40 min).
- Never paste production credentials, `.env`, guest data or real number plates into unapproved AI tools. Work on staging/UAT only.
- Review every AI change line by line before testing or committing.
- Submit the deliverable by end of day. The team lead fills Status, Course done, Assignment submitted and Score (1–5) in `Team_Progress_Tracker.xlsx`.
- Add useful prompts to `docs/ai/prompts.md`.

## Overview

| Day | Topic | Project task | Deliverable |
|---|---|---|---|
| 1 | Explore, Plan & Implement | Fix the plate length mismatch in the vehicle form | `intent.md` + approved plan + diff |
| 2 | Project folder & AI tool integration | Connect the Yii2 project, write `CLAUDE.md` | `CLAUDE.md` + architecture summary + screenshot |
| 3 | Predefined AI skills | Review the Day 1 change; make a Yii2 review skill | 3-skill log + one custom `SKILL.md` |
| 4 | AI workflow pipelines | Pipeline for the "WiFi password in history" fix | Pipeline files + one full run |
| 5 | Development MCP integration | Read-only database MCP on the UAT database | `/mcp` screenshot + result + permission note |
| 6 | Test harness & code validation | Tests for `PlateHelper` and `AnprService::window()` | Code + tests + before/after run output |
| 7 | Remote devices & complete workflow | Overstay page UK-time fix end to end, then a second project | Demo + second project note + time saved |

---

## Day 1: Explore, Plan & Implement

**Goal:** turn one real requirement into an analysed, planned and implemented change.

**Requirement (small):** In `backend/views/gate-vehicle/_form.php` the plate field allows 10 typed characters, but the model accepts at most 8 letters and digits after cleaning (spaces are removed). The extra 2 characters are for spaces, so this is only a small usability gap: a user who types 9 letters or digits sees the error after pressing Save (Review 2, Staff & Emergency #2).

**Courses (Required):** Claude Code 101: What is Claude Code / How it works; the explore → plan → code → commit workflow; Context management.

**Steps**
1. Explore (no edits): "Read `gate-vehicle/_form.php`, `GateVehicle.php` and `PlateHelper.php`. Explain how plate length is validated today. Don't change anything."
2. Write `docs/ai/day1/intent.md`: what, why, constraints, acceptance criteria. Example criteria: `AB12 XYZ` (with a space) still saves; a 9th letter or digit is warned about before saving; existing plates still save.
3. Plan mode: ask Claude for tasks, then edit the plan yourself.
4. Implement from the approved plan. Read the diff line by line.
5. Check on staging: add a vehicle with 8 and 9 characters.

**Submit:** `intent.md` + approved plan + diff.
**Reviewer checks:** explored before editing; plan has clear tasks; the change matches the plan.

---

## Day 2: Project Folder & AI Tool Integration

**Goal:** give Claude lasting project context.

**Courses (Required):** Installing Claude Code; The CLAUDE.md file; Writing a CLAUDE.md that Claude actually follows.

**Steps**
1. Open Claude Code in the project root and run `/init`.
2. Ask Claude to summarise the architecture: apps (`backend`, `frontend`, `console`, `common`), the Gate/ANPR module, DB tables (`anpr_event`, `gate_vehicle`, `gate_setting`, `gate_setting_log`, `gate_device`, `gate_command`, `gate_mail`, `gate_overstay`), and `composer.json` dependencies (Yii2 ~2.0.45, Codeception, PHPUnit 9.5).
3. Edit `CLAUDE.md` so it holds:
   - How to run: `php yii ...`, console cron commands (`gate/check-offline`, `gate/send-mails`, `gate/check-overstay`, `anpr/purge <days>`).
   - How to run tests: Codeception (`codeception.yml`, `yii_test`).
   - Standards: Yii2 style, `Html::encode` in views, UK time zone (`Europe/London`) for gate logic.
   - **Never touch:** `.env`, `common/config/main-local.php` and other `*-local.php` files, `vendor/`, `uploads/`, production credentials.
   - Note: no automated gate tests exist yet.
   - Note: backup files such as `backend/views/gate/index_*.php` are old copies, not live code.
4. Create `docs/ai/` with `prompts.md`, and move the Day 1 `intent.md` into `docs/ai/day1/`.
5. Check permission settings: what Claude may read, edit and run without asking.

**Submit:** committed `CLAUDE.md` + architecture summary + screenshot of the connected session.
**Reviewer checks:** `CLAUDE.md` is short and accurate; no secrets in the workspace; the summary is correct.

---

## Day 3: Predefined AI Skills

**Goal:** use three skills on real code and create one custom skill.

**Courses (Required):** Introduction to agent skills; Claude Code 101: Skills.

**Steps**
1. List the available skills and slash commands.
2. Run three on the Day 1 change and the gate module:
   - `/code-review` on the Day 1 diff.
   - `/security-review` on `backend/controllers/GateController.php`. The first review flagged that the `matchCallback` access rule may let non-admin users through (marked "verify").
   - A documentation or requirement skill to update the changelog.
3. Log each: skill, input, result, accepted or not.
4. Create a custom skill `.claude/skills/yii2-controller-review/SKILL.md`. It checks: AccessControl `matchCallback` returns a bool, `denyCallback` is set, POST for state changes, CSRF, `Html::encode`, UK time zone.
5. Invoke it on `GateSettingsController` and `GateOverstayController`.

**Submit:** skill log + committed `SKILL.md`.
**Reviewer checks:** three skills on real code; the custom skill has a clear description and works when invoked.

---

## Day 4: AI Workflow Pipelines

**Goal:** chain analysis → change → review → docs, with human approval.

**Courses (Required):** Introduction to subagents; Claude Code 101: Hooks; Hooks as approval gates.

**Requirement for the run:** hide the WiFi password in the Gate Settings change history (Review 2, Gate Settings #1). Show "changed" instead of the old and new values.

**Steps**
1. Draw the pipeline on paper: analyst → implementer → reviewer → documenter. Mark the approval stops after the plan and after the review.
2. Create four subagent files in `.claude/agents/`.
3. Create one slash command `.claude/commands/gate-fix.md` that runs them in order and stops for approval twice.
4. Add one hook as a guard: block edits to `*-local.php`, `.env` and `vendor/`, and run `php -l` after every PHP edit.
5. Run it end to end on the requirement.

**Submit:** command + subagent files + hook config + output of the full run.
**Reviewer checks:** stages run in sequence; the approval gate works; the reviewer and docs stages produce real output.

---

## Day 5: Development MCP Integration

**Goal:** connect one approved development MCP server with safe permissions.

**Courses (Required):** Claude Code 101: MCP; Introduction to MCP: Introducing MCP and MCP clients.

**Steps**
1. Explain in your own words: MCP server, client, tools, resources, prompts.
2. Connect one **approved, read-only** server. Suggested: a MySQL MCP pointing at a **UAT copy** of the database with a read-only user (never production).
3. Scope: project scope, read-only user, credentials outside git.
4. Do one real operation: list the gate tables and their indexes, and check `anpr_event` for an index on `created_at` / `plate_read` (Review 1, performance).
5. Run `/mcp`, and note which tools the server exposes.

**Submit:** `/mcp` screenshot + the operation and result + permissions note.
**Reviewer checks:** server approved and scoped correctly; no secrets in committed config.

---

## Day 6: Test Harness & Code Validation

**Goal:** validate AI code with tests. The project has Codeception/PHPUnit in `composer.json`, but there is no `tests` folder yet.

**Courses (Required):** Give Claude a feedback loop; Verification skills.

**Steps**
1. Create the test setup (Codeception unit suite) and add the test command to `CLAUDE.md`.
2. Ask Claude to write unit tests for:
   - `PlateHelper::normalise` and `matchKey` (look-alike characters O/0, I/1, S/5, B/8, Z/2, G/6; two different plates must not wrongly match where avoidable).
   - `AnprService::window()` (entry and exit windows, `exitPolicy` Booked|Any, same-day stay when "Entry from" is later than "Entry until").
3. Run the tests **before** changing code and record failures. Failures here are real findings (Review 1: matchKey too loose, same-day window).
4. Fix one issue with Claude, running the tests after each change.
5. Human review of the final diff and tests.

**Submit:** code + tests + run output before and after + list of issues found and fixed.
**Reviewer checks:** tests exercise the change; all pass at the end; review notes present.

---

## Day 7: Remote Devices & Complete Workflow

**Goal:** show the full lifecycle on a real project.

**Courses (Required):** Remote Control tutorial; Choose between a cloud session and Remote Control; Steering long sessions.

**Steps**
1. Connect to an authorised remote environment (Remote Control, cloud session or the dev server) and open the project.
2. Confirm `CLAUDE.md`, skills and the MCP config still apply there.
3. Run the full workflow with the Day 3 skill and the Day 4 pipeline on: **Overstay page uses server `date()`; change to UK time** (Review 2, Overstay #2). Explore → plan → implement → test → review.
4. Repeat the same workflow on a second, different project on your own.
5. Record time taken against your usual estimate, and one quality improvement.

**Submit:** live or 5-minute recorded demo + second project note + time-saved estimate.
**Reviewer checks:** the member can independently explore, plan, use skills and tools, implement, test and explain.

### Day 7 completion review

The member shows that they can independently: explore a requirement, plan it (plan mode, `intent.md`), use skills, the pipeline and MCP, implement, run tests and fix failures, and explain the outcome and time saved. Result in the tracker: Pass, Needs work or Pending.

---

## Scoring guide (1–5)

| Score | Meaning |
|---|---|
| 5 | Complete, correct, member explains every step unaided |
| 4 | Complete with minor gaps |
| 3 | Mostly complete; needed help |
| 2 | Partial |
| 1 | Attempted, not usable |
