# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 13 application using Prezet (a markdown-based blogging system) with Livewire 4, Tailwind CSS v4 and Alpine.js for the frontend. The application is served locally via Flock. Its quality tooling follows Nuno Maduro's Laravel starter kit: Rector, PHPStan (Larastan) at level max, strict Pint, 100% type coverage, 100% code coverage and Pest arch presets.

## Common Commands

### Development
```bash
# Start the development server (runs server, queue, logs, and vite concurrently)
composer run dev

# Build frontend assets
npm run build

# Watch frontend assets for changes
npm run dev
```

### Testing
```bash
# Full CI pipeline: lint check, PHPStan, type coverage (100%), tests with coverage (exactly 100%)
composer test

# Individual stages
composer test:lint           # pint --test + rector --dry-run
composer test:types          # phpstan (level max)
composer test:type-coverage  # pest --type-coverage --min=100
composer test:unit           # pest --parallel --coverage --exactly=100.0

# Run all tests (no coverage)
php artisan test

# Run tests in a specific file
php artisan test tests/Feature/ExampleTest.php

# Run specific test by name
php artisan test --filter=testName
```

### Code Quality
```bash
# Apply Rector refactors and Pint formatting (run before finalizing changes)
composer lint

# Format only changed files
vendor/bin/pint --dirty
```

### Initial Setup
```bash
# Complete project setup (install dependencies, generate key, migrate, build assets)
composer setup
```

## Architecture

### Prezet Blogging System

Prezet is the primary feature of this application. It provides a markdown-based blogging system with:

- **Content Storage**: Markdown files stored in `storage/prezet/` (via the 'prezet' filesystem disk)
- **Routes**: All Prezet routes are defined in `routes/prezet.php` and prefixed with `/prezet`
- **Controllers**: Located in `app/Http/Controllers/Prezet/` handling index, show, search, images, and og:images
- **Views**: Blade templates in `resources/views/prezet/` and components in `resources/views/components/prezet/`
- **Configuration**: `config/prezet.php` controls markdown parsing, image handling, authors, and SEO

Key Prezet features:
- CommonMark markdown parser with extensions for headings, external links, front matter
- Responsive image generation with configurable widths
- Syntax highlighting via Phiki (NightOwl theme)
- Structured data (JSON-LD) for SEO with author and publisher metadata
- Sitemap generation

### Frontend Stack

- **Tailwind CSS v4**: Uses `@import "tailwindcss"` syntax (not `@tailwind` directives)
- **Alpine.js**: For interactive components
- **Vite**: Asset bundler configured in `vite.config.js`

### Laravel 13 Structure

This project uses Laravel's streamlined structure:
- Middleware, exceptions, and routing configured in `bootstrap/app.php`
- Service providers in `bootstrap/providers.php`
- No `app/Http/Middleware/` or `app/Console/Kernel.php`
- Console commands auto-register from `app/Console/Commands/`
- `nunomaduro/essentials` (configured in `config/essentials.php`) enables strict models, immutable dates (`CarbonImmutable`), forced HTTPS in production, prohibited destructive commands and more

### Routes

- `routes/web.php`: Main application routes (currently just homepage and includes Prezet routes)
- `routes/prezet.php`: All Prezet-related routes (search, images, blog index/show)
- `routes/console.php`: Artisan console commands

## Key Conventions

### Prezet Content

When working with blog content:
- Markdown files use front matter for metadata (title, slug, author, category, tags, etc.)
- Authors are defined in `config/prezet.php` under the 'authors' key (francisco, bob, jane, prezet)
- Images should be placed relative to content and reference authors/metadata from config
- Slugs can be generated from filepath or title (configured in `config/prezet.php`)

### Frontend

- Dark mode should be supported using Tailwind's `dark:` prefix
- Use gap utilities for spacing in flex/grid layouts, not margins
- Follow existing Prezet component patterns in `resources/views/components/prezet/`

### Testing

- All tests use Pest v5; every test runs with stray HTTP requests and processes prevented, `Sleep` faked and time frozen (see `tests/Pest.php`)
- Feature tests in `tests/Feature/`, unit tests in `tests/Unit/`
- Browser tests go in `tests/Browser/` (Pest browser plugin + Playwright Chromium; run `npx playwright install chromium` once locally). Open overlays with the `openLauncher()` / `openThemePicker()` helpers in `tests/Pest.php`: they wait for Alpine to finish opening, so key presses aren't lost to the open watchers. Use `waitUntil()` for other async UI state; `assertScript()` does not retry
- `tests/Unit/ArchTest.php` enforces the php, strict, laravel and security arch presets: classes are `final`, use `declare(strict_types=1)`, and have no protected methods
- Code coverage must stay at exactly 100%; use the `writeDocument()` helper in `tests/Pest.php` with `Storage::fake('prezet')` to test Prezet pages

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== livewire/core rules ===

# Livewire

- Livewire allows you to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
