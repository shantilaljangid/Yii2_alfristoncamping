# Shared prompts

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
