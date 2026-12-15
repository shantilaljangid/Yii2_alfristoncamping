# Architecture summary (Day 2)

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
