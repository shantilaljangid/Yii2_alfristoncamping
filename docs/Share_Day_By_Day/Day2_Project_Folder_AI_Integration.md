# Day 2: Project Folder & AI Tool Integration

**Project:** Alfriston Camping (Yii2)  |  **Status:** Drafted.

## Assignment: Day 2: Project Folder & AI Tool Integration

**Goal:** give Claude lasting project context.

**Courses (Required):** Installing Claude Code; The CLAUDE.md file; Writing a CLAUDE.md that Claude actually follows.

**Steps**
1. Open Claude Code in the project folder and run `/init`.
2. Ask Claude to summarise the architecture: apps (`backend`, `frontend`, `console`, `common`), the Gate/ANPR module, DB tables (`anpr_event`, `gate_vehicle`, `gate_setting`, `gate_setting_log`, `gate_device`, `gate_command`, `gate_mail`, `gate_overstay`), and `composer.json` dependencies (Yii2 ~2.0.45, Codeception, PHPUnit 9.5).
3. Edit `CLAUDE.md` so it holds:
   - How to run: `php yii ...`, console cron commands (`gate/check-offline`, `gate/send-mails`, `gate/check-overstay`, `anpr/purge <days>`).
   - How to run tests: Codeception (`codeception.yml`, `yii_test`).
   - Standards: Yii2 style, `Html::encode` in views, UK time zone (`Europe/London`) for gate logic.
   - **Never touch:** `.env`, `common/config/main-local.php` and other `*-local.php` files, `vendor/`, `uploads/`, production credentials.
   - Note: no automated gate tests exist yet.
   - Note: backup files such as `backend/views/gate/index_*.php` are old copies, not live code.
4. Create a folder for intent files, plans and a shared prompts file (`prompts.md`).
5. Check permission settings: what Claude may read, edit and run without asking.

**Submit:** `CLAUDE.md` + architecture summary.
**Reviewer checks:** `CLAUDE.md` is short and accurate; no secrets in the workspace; the summary is correct.


## Deliverables

## 1. CLAUDE.md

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

## 2. Architecture summary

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

## 3. Shared prompts file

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

