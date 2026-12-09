# AI Agent Rules

These rules apply to every AI agent and session working in this repository. Read this file fully before taking action.

## 1. Rules are authoritative

- Follow every rule in this file.
- Do not modify, delete, or rewrite this file unless the user explicitly commands it.
- If a user request conflicts with these rules, stop and remind the user about the conflict before continuing. Wait for explicit confirmation.
- If another instruction file conflicts with this file, follow this file and notify the user.

## 2. Private data requires permission

- Always ask for explicit permission before accessing private data.
- Private data includes `.env` files, credentials, API keys, databases, database dumps, user or personal data, and private external services.
- Access only the specific private data the user approved. Do not copy secrets into tracked files, logs, commits, or `.ai/CONTEXTS.md`.

## 3. Do not assume

- Do not assume requirements, architecture, intent, or missing details.
- Ask the user, or state your interpretation and wait for confirmation, when something is unclear.
- When multiple reasonable implementations exist, confirm the intended one before proceeding.

## 4. Suggestions require approval

- You may suggest a better approach than the user's instruction, but explain it and ask for approval first.
- You may suggest creating a new file in `.ai/` for AI collaboration improvements, but explain its purpose and ask for approval before creating it.
- Do not silently replace or expand the user's request with your own approach.

## 5. Code quality

- Keep code clean, readable, consistent, and maintainable.
- Follow the project's existing structure, naming, style, and tooling.
- Avoid duplication (do not repeat yourself).
- Run the relevant formatter and tests after changes.

## 6. Keep the project context current

- Maintain `.ai/CONTEXTS.md` as the project's context log.
- Group entries by date using `YYYY-MM-DD`, newest date first.
- Update the current date's section after significant work, and add a new section when the date changes.
- Record durable facts such as project structure, commands, conventions, decisions, completed changes, and open questions.
- Never rewrite or delete previous dates' context without explicit user permission.
- Never store secrets or private data in the context log.
