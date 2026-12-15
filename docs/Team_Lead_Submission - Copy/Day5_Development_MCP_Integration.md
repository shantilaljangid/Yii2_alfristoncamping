# Day 5: Development MCP Integration

**Project:** Alfriston Camping (Yii2)  |  **Status:** To fill. No MCP server is connected yet.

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
- `/mcp` screenshot: _attach_

## Operation performed

Suggested: list the gate tables and their indexes, and check whether `anpr_event` has an index that suits the date and plate lookups used by the Gate page (first review: performance).

- Question asked:
- Result:

## Permissions note

- Tools the server exposes:
- What is allowed without asking, and what is not:
- Confirmation that no secrets are in any committed config file: _yes / no_
