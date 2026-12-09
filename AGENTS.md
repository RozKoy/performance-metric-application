# AGENTS.md

Before any work, read and follow `.ai/RULES.md`. Keep `.ai/CONTEXTS.md` updated as required there.

## Project state

- Laravel 12 monolith named "Performance Metric Application". No domain features exist yet: the only route is `/`, rendered by `WelcomeBaseController`.
- `README.md` is stock Laravel boilerplate; trust `composer.json`, `package.json`, and config over it.
- Local `.env` uses MySQL (`performance_metric_app`); tests use in-memory SQLite via `phpunit.xml`.
- No Docker/Sail or CI setup, even though `laravel/sail` is installed. Run PHP/MySQL locally and verify changes with local commands.

## Setup

- First run: `composer run setup` (PHP deps, `.env` copy, app key, migrations, npm install, asset build).
- Create the `performance_metric_app` MySQL database before migrating. `.env` is gitignored.
- `composer install/update` runs `scripts/git_hooks.sh`, which installs `.github/hooks/pre-commit`. That hook formats staged PHP files with Pint and re-stages them.

## Commands

- Full dev stack: `composer run dev` (artisan serve + queue listener + Pail + Vite via `concurrently`).
- Frontend only: `npm run dev`, production assets with `npm run build`.
- Format: `composer format` (Pint, PSR-12 plus `pint.json` rules). Run before finishing; imports are sorted by length and `=>` alignment is enforced.
- Tests: `composer test` clears cached config, then runs `php artisan test`.
- Single test: `php artisan test --filter=ExampleTest` or `php artisan test tests/Feature/ExampleTest.php`.
- Tests need no external services. `RefreshDatabase` is available but commented out in the example; enable it for any test that touches the DB.

## Architecture and conventions

- Laravel 12 wiring lives in `bootstrap/app.php` (routing, middleware, exceptions) and `bootstrap/providers.php` (providers); there are no `app/Http/Kernel.php` or `config/app.php` provider lists to edit.
- Web controllers live under `app/Http/Controllers/Web/`. The existing example is an invokable `Web/Base/WelcomeBaseController`, routed with a dotted area name (`base.welcome`); follow this structure for new pages.
- Blade views live in `resources/views`. Lucide icons come from `mallardduck/blade-lucide-icons` with prefix `lucide` (for example `<x-lucide-* />`).

## Frontend quirks

- Tailwind is v4 CSS-first: there is no `tailwind.config.js`. Put theme tokens in `@theme` in `resources/css/app.css`; `@source` globs there control which templates are scanned.
- Alpine.js is imported and started in `resources/js/bootstrap.js`. Do not call `Alpine.start()` again.
- `x-cloak` styling is already defined in `resources/css/app.css`.
- Vite inputs are only `resources/css/app.css` and `resources/js/app.js` in `vite.config.js`. Add new entrypoints there and include them with `@vite`.
