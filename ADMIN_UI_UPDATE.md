# Admin dashboard UI update

The administrator interface has been refreshed while keeping the existing Laravel routes, controllers, role checks, employee permissions, forms, and data operations intact.

## What changed

- Added a calm library identity built around deep evergreen, warm ivory, and muted brass.
- Refined the responsive sidebar, mobile overlay, active navigation state, user area, language switch, and notification indicator.
- Rebuilt the dashboard welcome area and KPI cards, and improved the visual balance of latest orders and low-stock books.
- Unified shared panels, page headers, buttons, badges, alerts, empty states, form controls, and pagination.
- Applied the same design language to the login screen while retaining its black submit button.

## Main files

- `resources/views/layouts/app.blade.php`
- `resources/views/dashboard.blade.php`
- `resources/views/layouts/guest.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/components/*.blade.php`
- `resources/views/vendor/pagination/tailwind.blade.php`
- The existing admin list/detail Blade views, for consistent table and divider styling.

## Local setup

1. Copy `.env.example` to `.env`.
2. Set the database credentials in `.env` and create a MySQL database named `library` (or update `DB_DATABASE`).
3. Run `php artisan key:generate`.
4. Run your project's normal migration/seed commands when the database is ready.
5. Run `php artisan storage:link` if the project displays uploaded book covers.
6. Start Laravel with `php artisan serve`.

The `.env` file from the uploaded archive and the old `storage/logs/laravel.log` were not included in the refreshed package so local credentials and diagnostic logs are not redistributed. The project source and Composer dependencies are retained.
