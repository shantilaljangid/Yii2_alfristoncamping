# Day 1: Explore, Plan & Implement

**Project:** Alfriston Camping (Yii2)  |  **Status:** Drafted. The code change is not applied yet.

## Assignment: Day 1: Explore, Plan & Implement

**Goal:** turn one real requirement into an analysed, planned and implemented change.

**Requirement (small):** In `backend/views/gate-vehicle/_form.php` the plate field allows 10 typed characters, but the model accepts at most 8 letters and digits after cleaning (spaces are removed). The extra 2 characters are for spaces, so this is only a small usability gap: a user who types 9 letters or digits sees the error after pressing Save.

**Courses (Required):** Claude Code 101: What is Claude Code / How it works; the explore → plan → code → commit workflow; Context management.

**Steps**
1. Explore (no edits): "Read `gate-vehicle/_form.php`, `GateVehicle.php` and `PlateHelper.php`. Explain how plate length is validated today. Don't change anything."
2. Write an `intent.md` file: what, why, constraints, acceptance criteria. Example criteria: `AB12 XYZ` (with a space) still saves; a 9th letter or digit is warned about before saving; existing plates still save.
3. Plan mode: ask Claude for tasks, then edit the plan yourself.
4. Implement from the approved plan. Read the diff line by line.
5. Check on staging: add a vehicle with 8 and 9 characters.

**Submit:** `intent.md` + approved plan + diff.
**Reviewer checks:** explored before editing; plan has clear tasks; the change matches the plan.


## Deliverables

## 1. intent.md

### Intent: Align the plate field limit in the Staff & Emergency Vehicle form

Status: **draft, not yet implemented**.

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

Delete behaviour, contact fields.

## 2. Implementation plan

### Day 1 implementation plan (draft for approval)

Nothing here has been applied to the code.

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


