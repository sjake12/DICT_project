# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Development Commands

### Backend (Laravel/PHP)

- Install PHP dependencies: `composer install`
- Install Node.js dependencies: `npm install`
- Generate application key: `php artisan key:generate`
- Run database migrations: `php artisan migrate`
- Rollback the last migration: `php artisan migrate:rollback`
- Run all tests: `php artisan test` or `vendor/bin/phpunit`
- Run a specific test class: `php artisan test --filter=TestClassName`
- Run a specific test method: `php artisan test --filter=TestClassName::testMethod`
- Start the development server: `php artisan serve`
- Start the queue worker: `php artisan queue:work`
- Clear application cache: `php artisan cache:clear`
- Clear route cache: `php artisan route:clear`
- Clear config cache: `php artisan config:clear`
- Run PHP Pint (code style fixer): `./vendor/bin/pint`
- Run Pint on specific files: `./vendor/bin/pint app/Http/Controllers`

### Frontend (Vite/Tailwind)

- Start Vite development server: `npm run dev`
- Build for production: `npm run build`
- Run Prettier on Blade templates: `npx prettier --write resources/**/*.blade.php`
- Run Prettier on JavaScript/TypeScript: `npx prettier --write resources/js/**/*.{js,ts,tsx}` (adjust path as needed)

## Code Architecture

This is a Laravel application following the Model-View-Controller (MVC) pattern.

### Directory Structure

- `app/Http/Controllers` - Contains HTTP controllers handling request logic (e.g., AuthController, BookController, MovieController)
- `app/Models` - Eloquent models representing database tables (e.g., User, Book, Movie, Author, Profile, Member, Borrowing)
- `resources/views` - Blade templates for server-rendered HTML views (e.g., books.blade.php, movies.blade.php, layout.blade.php)
- `routes/web.php` - Defines web routes mapping URLs to controller actions or closures
- `database/migrations` - Database schema version control (tables for users, books, movies, authors, profiles, members, borrowings)
- `database/seeders` - Database seeders for initial data (not shown in initial listing but present per composer autoload)
- `config` - Application configuration files
- `public` - Compiled assets served directly (built by Vite)
- `resources/js` and `resources/css` - Frontend source assets (if present, managed by Vite)
- `tests` - PHPUnit tests split into `Feature` (integration-like) and `Unit` (isolated) categories

### Key Conventions

- Controllers follow RESTful naming patterns (index, create, store, edit, update, destroy)
- Blade templates use snake_case naming matching controller methods (e.g., `books.create` route maps to `resources/views/books_form.blade.php` for form display)
- Models typically correspond to database tables (e.g., `Book` model for `books` table)
- Authentication uses Laravel's session-based auth with custom `AuthController` (note: not using Laravel Breeze/Jetstream/Fortify)
- Frontend tooling uses Vite with Tailwind CSS and Laravel Blade templating via `laravel-vite-plugin`
- Environment variables are managed via `.env` file (see `.env.example` for template)

### Common Tasks

- Adding a new resource: Create migration, model, controller, views, and register routes in `web.php`
- Modifying database schema: Generate new migration with `php artisan make:migration`
- Adding a test: Create test file in `tests/Feature` or `tests/Unit` and run with `php artisan test`
- Updating frontend assets: Edit files in `resources` directory and run `npm run dev` to see changes or `npm run build` for production

## Notes

- This application uses SQLite as the default database connection (configured in `.env.example` and `phpunit.xml` for testing)
- Session storage is set to database driver (`SESSION_DRIVER=database`)
- Queue connections use database driver (`QUEUE_CONNECTION=database`)
- Cache and broadcast drivers are set to database and log respectively for simplicity in development

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code. To supercharge your AI workflow, consider installing Laravel Boost:

```bash
composer require laravel/boost --dev
php artisan boost:install
```

Boost provides your agent with 15+ tools and skills that help agents build Laravel applications while following best practices.