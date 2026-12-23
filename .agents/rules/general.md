# General rules

These rules apply to every task.

## Agent behavior
- Read the surrounding code and follow its existing patterns before you add new ones.
- Ask before you change anything outside the scope of the request (DB schema, plugin dependencies, build tooling).
- When you finish, summarize what changed, which files you touched, and how you verified it.
- If a requirement is ambiguous, state your assumption explicitly. Do not guess silently.
- If the prompt is a question, answer it in detail and do not change the code.
- If a request is against well established industry practices, warn the user.

## Setup
1. If `vendor` directory is missing, run `composer install` to install dependencies. 
2. If `node_modules` directory is missing, run `npm ci` to install dependencies.

## Working order
1. Find the matching workflow in `../workflows/` and follow it.
2. Read the rules for every area you touch (PHP, SCSS, JS, templating, and so on).
3. Start new files from `../templates/`.
4. Finish with `../workflows/verify-changes.md` and the relevant `../checklists/`.

## Scope boundaries
- Put new PHP Classes in `./src/ThemeName` (where `ThemeName` is the name of the theme).
- Do not modify `./assets`. It is build output.
- Use four spaces for indentation in PHP, SCSS and JS (see `.prettierrc.json`).
