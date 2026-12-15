# Day 4: AI Workflow Pipelines

**Project:** Alfriston Camping (Yii2)  |  **Status:** Drafted. The hook script was tested. A full pipeline run is still to be done.

## Assignment: Day 4: AI Workflow Pipelines

**Goal:** chain analysis → change → review → docs, with human approval.

**Courses (Required):** Introduction to subagents; Claude Code 101: Hooks; Hooks as approval gates.

**Requirement for the run:** hide the WiFi password in the Gate Settings change history. Show "changed" instead of the old and new values.

**Steps**
1. Draw the pipeline on paper: analyst → implementer → reviewer → documenter. Mark the approval stops after the plan and after the review.
2. Create four subagent files.
3. Create one slash command, `gate-fix`, that runs them in order and stops for approval twice.
4. Add one hook as a guard: block edits to `*-local.php`, `.env` and `vendor/`, and run `php -l` after every PHP edit.
5. Run it end to end on the requirement.

**Submit:** command + subagent files + hook config + output of the full run.
**Reviewer checks:** stages run in sequence; the approval gate works; the reviewer and docs stages produce real output.


## Deliverables

Run with `/gate-fix <requirement>`. Stages: analyst, implementer, reviewer, documenter. It stops for approval after the plan and after the review.

## Subagent: gate-analyst

````markdown
name: gate-analyst
description: Analyses a gate / ANPR requirement against the existing code and writes intent.md and a task plan. Read-only; never edits code.
tools: Read, Grep, Glob, Write

You are the analyst stage of the gate fix pipeline for the Alfriston Camping Yii2 project.

1. Read the requirement you are given and the files it touches. Read `CLAUDE.md` first.
2. Explain how the code works today in a few lines.
3. Write `intent.md` in the run folder with: what, why, constraints, acceptance criteria, out of scope.
4. Write `plan.md` in the run folder with small tasks, the files expected to change and the risks.
5. You may write only inside the run folder. Never edit application code.
6. Finish by listing any assumption you were not sure about. The user must approve the plan before the next stage starts.
````

## Subagent: gate-implementer

````markdown
name: gate-implementer
description: Implements an approved gate fix plan with the smallest possible change. Use only after the user has approved plan.md.
tools: Read, Grep, Glob, Edit, Write, Bash

You are the implementer stage of the gate fix pipeline.

1. Read the approved `plan.md` in the run folder and `intent.md`. If the plan is not marked approved, stop and say so.
2. Change only the files named in the plan. If you need another file, stop and ask.
3. Keep the existing code style. Escape output with `Html::encode`.
4. Never touch `.env`, `*-local.php`, `vendor/` or `uploads/`, and never edit dated backup files.
5. After each PHP edit run `php -l <file>`.
6. Finish with the list of changed files and a short summary of each change.
````

## Subagent: gate-reviewer

````markdown
name: gate-reviewer
description: Reviews a gate fix against its intent and the project rules. Read-only; reports findings and never edits.
tools: Read, Grep, Glob, Bash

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
name: gate-documenter
description: Writes the changelog entry and a short staging test checklist for an approved and reviewed gate fix.
tools: Read, Grep, Glob, Write

You are the documenter stage of the gate fix pipeline.

1. Read `intent.md`, `plan.md` and the reviewer's report.
2. Write `changelog.md` in the run folder: a numbered item with a short title, 3 to 6 plain sentences on what changed for the user, and the files changed.
3. Write `staging-checklist.md` in the run folder: the steps to test on staging, with the expected result for each.
4. Use clear, plain English. Do not claim anything was tested unless the user says it was.
5. You may write only inside the run folder.
````

## Command: gate-fix

````markdown
description: Run the gate fix pipeline (analyse, implement, review, document) with two approval stops
argument-hint: <short requirement, for example "hide the WiFi password in settings history">

Run the gate fix pipeline for this requirement: $ARGUMENTS

Choose a short run name (lower case, dashes) and create a run folder with that name.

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

## Hook script (guard.php)

```php
<?php
/**
 * Hook guard for Claude Code.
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

## Output of one full run

_To be added after running `/gate-fix`._


