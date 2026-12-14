# Project Contexts

> AI-maintained project log. Group entries by date (`YYYY-MM-DD`), newest first. Keep entries factual and never store secrets or private data. See `.ai/RULES.md`.

## 2026-12-14

### Sidebar navigation

- Replaced the header "Management" dropdown with a left sidebar in `layouts/app.blade.php`.
- Added `resources/views/components/app-sidebar.blade.php` and `resources/views/components/app-nav-link.blade.php`. The sidebar holds a Dashboard link plus a permission-gated "Management" group (Roles / Users).
- The sidebar is fixed on desktop (`lg`) and becomes an off-canvas drawer on smaller screens, opened by a header hamburger and closed by the backdrop, its close button, or Escape.
- The top header now keeps only the brand, language/theme switchers, and the profile/logout dropdown.
- Added the `navigation` word key to `lang/en/word.php` and `lang/id/word.php`.
- Verified with `composer format`, `php artisan view:cache`, and `npm run build`.

## 2026-12-12

### RBAC and management menu

- Added a lightweight in-app RBAC layer (no Composer package): `roles`, `permissions`, `permission_role`, and `role_user` tables via `2026_12_12_000000_create_rbac_tables.php`. All keys are UUIDs.
- Added `App\Models\Role` and `App\Models\Permission`; `User` now has `roles()`, `hasRole()`, `isSuperAdmin()`, `isLastSuperAdmin()`, and `hasPermission()`.
- Permission slugs live in `App\Support\Permissions` (`roles.view/create/update/delete`, `users.view/create/update/delete/unlock`). `AppServiceProvider` registers one Gate per permission and grants super admins all abilities via `Gate::before()`.
- Added `RbacSeeder` with three default roles: `super-admin` (protected, protected by slug), `administrator`, and `member`. `DatabaseSeeder` assigns `super-admin` to `test@example.com` idempotently.
- Added management routes under `/management` with one invokable controller per route under `Web\Management\Roles` and `Web\Management\Users`, matching the existing controller convention.
- Role management: list, create, edit, delete, and permission assignment. Protected roles cannot be deleted; roles assigned to users cannot be deleted; only super admins can edit the protected super admin role.
- User management: list/search/paginate, create, edit (optional password change), delete, role assignment, and unlock. Self-deletion, deleting the last super admin, and non-super-admin management of super admins are blocked.
- Added a header "Management" dropdown (Roles / Users) gated by `roles.view` / `users.view`, plus shared UI components (`badge`, `checkbox`, `select`, `textarea`, custom pagination).
- Added EN/ID translations for all new words, messages, permissions, and validation attributes.
- Fixed management checkboxes: Blade directives (`@checked`, `@disabled`) inside `<x-ui.checkbox>` tags prevented the component from compiling, leaving literal tags. `checked` and `disabled` are now component props rendered inside the component view.
- Verified against local MySQL after explicit user permission: migration and seeder succeeded (3 roles, 9 permissions, `test@example.com` has `super-admin`). HTTP smoke tests passed for role create/update/delete, user create/update/unlock/delete, and a `member` user received 403 on management routes with the menu hidden. `npm run build` and `php artisan view:cache` succeed. `composer test` still fails only on the pre-existing stock `tests/Feature/ExampleTest.php` that expects `/` to return 200.

### Route, model, and account lifecycle refinements

- Split web routes into `routes/web/auth.php`, `routes/web/dashboard.php`, and `routes/web/management.php`; `routes/web.php` keeps the locale and welcome routes and requires the three files.
- Moved the seeded user out of `DatabaseSeeder` into `database/seeders/UserSeeder.php`; `DatabaseSeeder` now only calls `RbacSeeder` and `UserSeeder`.
- Standardized all models (`User`, `Role`, `Permission`) to explicitly declare `$table`, `$fillable`, `$hidden`, and `$casts`, including empty arrays where applicable.
- Added a `users.status` string column (`active` / `inactive`, default `inactive`) via `2026_12_12_010000_add_status_to_users_table.php`, with `User::STATUS_ACTIVE`, `User::STATUS_INACTIVE`, `isActive()`, and `isInactive()`.
- New users are created inactive with an unusable random password and receive an activation email. Admins no longer set or change passwords from user management; the password fields and related validation were removed.
- Added account activation via the existing password broker and `password_reset_tokens` table: `activation.show` / `activation.update`, `AccountActivationNotification`, `AccountActivationMail`, and styled activation form/email views. Setting a password activates the account, marks the email verified, clears locks, and deletes other sessions.
- Login is blocked for inactive accounts with a dedicated message. Locked and inactive are separate states and display as separate badges in the user list.
- Added a status toggle action (`management.users.status`, guarded by `users.update`) in the user list. Active → inactive just updates status; inactive → active sends a fresh activation link. Admins cannot deactivate their own account.
- Added "Select all" controls to the user role picker and role permission picker, plus per-group "Select all in group" controls for permission groups. Selection state is managed with Alpine and still falls back to server-rendered checked values.
- Updated EN/ID words and messages for activation, status, select-all controls, and the revised user-management copy.
- Verified with local MySQL and `MAIL_MAILER=log` (shell override only; `.env` unchanged): user creation produced an inactive unverified user, activation activated and verified the account, active login worked, deactivation blocked login, reactivation restored access, and role create/delete plus checked-state rendering passed. `composer format`, `php artisan view:cache`, and `php artisan route:list` pass.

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
