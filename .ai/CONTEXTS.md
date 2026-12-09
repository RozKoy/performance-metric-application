# Project Contexts

> AI-maintained project log. Group entries by date (`YYYY-MM-DD`), newest first. Keep entries factual and never store secrets or private data. See `.ai/RULES.md`.

## 2026-12-09

### Project snapshot

- Laravel 12 monolith named "Performance Metric Application".
- PHP requirement is `^8.2`; PHP 8.4 is installed in the local environment.
- Local development uses MySQL (`performance_metric_app`); tests use in-memory SQLite from `phpunit.xml`.
- No domain features exist yet. The only route is `GET /`, handled by the invokable `App\Http\Controllers\Web\Base\WelcomeBaseController` and rendering `resources/views/welcome.blade.php`.
- `README.md` is stock Laravel boilerplate; `composer.json`, `package.json`, and config are the source of truth.

### Tooling and commands

- Setup: `composer run setup`.
- Full dev stack: `composer run dev` (artisan serve, queue listener, Pail, Vite).
- Tests: `composer test`; single test: `php artisan test --filter=ExampleTest`.
- Formatting: `composer format` (Pint with PSR-12 plus `pint.json` rules).
- Frontend: `npm run dev` and `npm run build`.
- Git pre-commit hook is installed by `scripts/git_hooks.sh` through Composer; it runs Pint on staged PHP files and re-stages them.
- Tailwind is v4 CSS-first with no `tailwind.config.js`; theme tokens live in `resources/css/app.css`.
- Alpine.js is started in `resources/js/bootstrap.js`.

### Decisions

- Collaboration rules live in `.ai/RULES.md` and may only be changed on explicit user command.
- `.ai/CONTEXTS.md` is the date-grouped project context log and must be kept current.

### Changes

- Created `AGENTS.md` with repository setup, commands, architecture, and tooling notes.
- Created `.ai/RULES.md` with mandatory AI collaboration rules.
- Created `.ai/CONTEXTS.md` and added a pointer to `.ai/RULES.md` from `AGENTS.md`.
