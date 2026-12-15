# Day 1 implementation plan (draft for approval)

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
