# Intent: Align the plate field limit in the Staff & Emergency Vehicle form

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
