# CLAUDE.md: Alfriston Camping (Yii2 advanced)

## Project

Yii2 advanced template with four layers:

- `backend/`: admin site (bookings, Gate / ANPR Events, Staff & Emergency Vehicles, Gate Settings, Overstay Alerts).
- `frontend/`: public site and the REST API used by the gate PC (`/anpr/allowlist`, `/anpr/check`, `/anpr/event`, `/anpr/commands`, `/anpr/command-result`).
- `console/`: cron commands.
- `common/`: shared models, components, helpers, mail templates (`common/mail/`) and config.

Only the PHP side is in this repository. **GateBridge** (the C# program on the gate PC) is not here.

## Gate / ANPR module: key files

- `common/components/AnprService.php`: decides whether a plate may enter or leave; `window()` builds the entry and exit windows.
- `common/helpers/PlateHelper.php`: `normalise` and `matchKey` (folds look-alike characters such as O/0, I/1, S/5, B/8).
- `common/models/GateStats.php`: dashboard counts and the "on site now" list.
- `common/components/GateOverstayService.php`, `GateMail.php`: overstay detection, and guest welcome / thank-you emails.
- `backend/controllers/Gate*Controller.php` and `backend/views/gate*/`: admin screens.

## Cron commands (console)

```
php yii gate/check-offline
php yii gate/send-mails
php yii gate/check-overstay
php yii anpr/purge <days>      # days must stay 30 or more (the dashboard looks back 30 days)
```

## Tests

Codeception and PHPUnit are in `composer.json` and `codeception.yml` exists, but **there is no `tests/` folder and no gate tests yet**. Until that is set up, check changes manually on staging. Do not claim tests passed if none were run.

## Coding rules

- Follow the style of the file you are editing.
- Escape output in views with `Html::encode`.
- State-changing actions use POST with CSRF.
- Gate logic uses the `Europe/London` time zone. Avoid bare `date()` in new gate code.
- Admin access checks: a `matchCallback` must return a boolean and the rule needs a `denyCallback`. Never return a redirect from `matchCallback`.
- Keep changes small and tell the user which files changed.

## Never touch

- `.env`, `common/config/*-local.php`, `backend/config/*-local.php`, `frontend/config/*-local.php`, `console/config/*-local.php` (credentials).
- `vendor/`, `uploads/`.
- Production servers, production data, and real guest data. Work on staging / UAT only.
- Do not paste credentials, guest data or real number plates into any outside tool.

## Old files (not live code)

The project holds dated backup copies, for example `backend/views/gate/index_*.php`, `backend/views/gate-overstay/index_*.php`, `backend/views/gate-vehicle/form_old.php`, `GateOverstayService_old.php`, `GateOverstayService_101226.php`, `AnprEventSearch_081226.php`, `BookingGateHistory_011226.php`. Do not edit them, and do not delete them without the user's approval.

## Working agreement

- Explore first, then propose a plan, and edit files only after the user approves.
- Reports and documents are written in English.
- Background reading: `docs/ai/` (intents, plans, prompts) and the two ANPR review documents (bugs, fixes and the server checklist).
