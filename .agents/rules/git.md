# Git and change rules

- Do not modify the `./assets` directory. It is generated build output and is git-ignored.
- Do not modify `./src/BestProject` (framework layer), `./vendor` or `./node_modules`.
- Do not modify `./.dev/scss/index.scss`.
- Do not upgrade dependencies, change build config (`webpack.config.js`, `.dev/blocks/webpack.config.js`,
  `composer.json`, `package.json`) or rename files or hooks unless the task requires it.
  - The exception: registering a new entry point in `webpack.config.js` when the task needs one.
- Never commit secrets, API keys or `.env` files.
- Keep each change focused. Do not reformat unrelated code.
- Commit or push only when the user asks you to.
