# Day 5: Development MCP Integration

**Project:** Alfriston Camping (Yii2)  |  **Status:** To fill. No MCP server is connected yet.

## Assignment: Day 5: Development MCP Integration

**Goal:** connect one approved development MCP server with safe permissions.

**Courses (Required):** Claude Code 101: MCP; Introduction to MCP: Introducing MCP and MCP clients.

**Steps**
1. Explain in your own words: MCP server, client, tools, resources, prompts.
2. Connect one **approved, read-only** server. Suggested: a MySQL MCP pointing at a **UAT copy** of the database with a read-only user (never production).
3. Scope: project scope, read-only user, credentials outside git.
4. Do one real operation: list the gate tables and their indexes, and check `anpr_event` for an index on `created_at` / `plate_read`.
5. Run `/mcp`, and note which tools the server exposes.

**Submit:** Output of `/mcp` + the operation and result + permissions note.
**Reviewer checks:** server approved and scoped correctly; no secrets in any config file.


## Deliverables

Fill this in during the session. Nothing here has been connected yet.

## Concepts (write in your own words)

- MCP server:
- MCP client:
- Tools:
- Resources:
- Prompts:

## Connection

- Server chosen (must be team-approved): _for example a read-only MySQL MCP server_
- Target: **UAT / staging database copy only. Never production.**
- Database user: read-only (`SELECT` only). Credentials are kept outside git.
- Scope: project scope (`claude mcp add ... --scope project`) or user scope, and why.
- Output of `/mcp` (tools listed): _paste_

## Operation performed

Suggested: list the gate tables and their indexes, and check whether `anpr_event` has an index that suits the date and plate lookups used by the Gate page.

- Question asked:
- Result:

## Permissions note

- Tools the server exposes:
- What is allowed without asking, and what is not:
- Confirmation that no secrets are in any config file: _yes / no_


