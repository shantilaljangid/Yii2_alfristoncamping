# Day 3: Predefined AI Skills

**Project:** Alfriston Camping (Yii2)  |  **Status:** Custom skill drafted. The skill log is to be filled from real runs.

## 1. Custom skill (.claude/skills/yii2-controller-review/SKILL.md)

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

## 2. Skill log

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
