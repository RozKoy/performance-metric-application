# Project Contexts

> AI-maintained project log. Group entries by date (`YYYY-MM-DD`), newest first. Keep entries factual and never store secrets or private data. See `.ai/RULES.md`.

## 2026-12-11

### UI and rate limiting refinements

- Moved each rate limiter into its own service provider under `App\Providers\RateLimiting` (`LoginRateLimiterServiceProvider`, `ForgotPasswordRateLimiterServiceProvider`, `ResetPasswordRateLimiterServiceProvider`), registered in `bootstrap/providers.php`. The shared email normalization lives in the `NormalizesEmail` trait.
- Added `cursor-pointer` to interactive controls: buttons, dropdown items, the password visibility toggle, toast close buttons, and auth links.
- Removed the HTML `required` attributes from the login, forgot-password, and reset-password inputs. Validation is handled entirely by the server-side FormRequests.

### Auth form behavior

- Email inputs use `type="text"`; the server-side `email` validation rule handles format checking.
- Form inputs switch to `readonly` while submitting instead of `disabled`. Disabled controls are omitted from the POST payload, which previously caused every field to fail `required` validation even when filled.
- Old input is preserved after validation errors for non-password fields, including the hidden email field on the reset-password form. Passwords and password confirmations are never flashed back or repopulated.

### Controller structure

- Refactored route controllers into one invokable controller per route under route-specific folders. Auth routes use `Web\Auth\{Login,ForgotPassword,ResetPassword,Logout}\View*Controller` and `Action*Controller`; the dashboard route uses `Web\Dashboard\ViewDashboardController`, and the locale update route uses `Web\Locale\ActionLocaleController`.

## 2026-12-10

### Authentication feature

- Added guest authentication: login, logout, forgot password, and reset password.
- `GET /` is now the authenticated dashboard (`Web\Dashboard\DashboardController`); guests are redirected to `/login`. The stock welcome page remains available at `/welcome`.
- Login locks an account permanently after 5 consecutive failed passwords. The `users.failed_login_attempts` and `users.locked_at` columns are defined in the base `create_users_table` migration; there is no separate add-columns migration. Successful login and password reset clear the lock.
- Admins unlock accounts with `php artisan auth:unlock {email}`; `--all` unlocks every locked account.
- Password reset links expire after 3 minutes (`config/auth.php`), use the custom `App\Notifications\ResetPasswordNotification` / `App\Mail\ResetPasswordMail`, and are invalidated after a successful reset.
- Login, forgot-password, and reset-password routes use named rate limiters defined in `AppServiceProvider`; throttled requests redirect back with a toast.
- Password reset and forgot-password responses avoid revealing whether an email address is registered. Login errors are generic.

### UI and localization

- Added shadcn-style UI components under `resources/views/components/ui` and layouts in `resources/views/layouts`.
- Added language switcher (English / Bahasa Indonesia) persisted in session and an encrypted `locale` cookie via `App\Http\Middleware\SetLocale` and `Web\LocaleController`.
- Added theme switcher (system / light / dark) persisted in a `theme` cookie, with an inline head script to prevent theme flash.
- Added toast notifications, field-level validation messages, submit loading states, password visibility toggles, and responsive auth/dashboard layouts.
- Language files live in `lang/en` and `lang/id` (`validation.php`, `word.php`, `message.php`), using Laravel's default `lang/` path. Keys in `word.php` and `message.php` are sorted alphabetically at every nesting level and use the `validation.php` format: a `/* ... */` header block plus `// A`, `// B`, etc. letter section comments.

### Verification

- `npm run build` succeeds.
- `php artisan view:cache` succeeds.
- 22 tests / 72 assertions passed during development when PHP's `pdo_sqlite` and `sqlite3` extensions were loaded.
- The auth and localization feature tests were removed afterwards at the user's request; test files are only to be added when explicitly requested.
- The stock `tests/Feature/ExampleTest.php` still expects `/` to return 200 and therefore fails against the new authenticated root route. It was left untouched with the other test files and should be updated only when the user requests test work.
- Local `php.ini` currently has both SQLite extensions disabled, so any future SQLite-backed suite needs them enabled or loaded per command.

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
