# Customizable LMS

A small, easy-to-customize Learning Management System built with Laravel, Blade, and Tailwind CSS. It is designed as a readable source-code starting point for final-year students: ordinary Laravel MVC, no custom architecture, and branding/config that is simple to change.

> **Project status:** foundation in place (Laravel + Breeze authentication). The LMS features (classes, materials, assignments, submissions, grading) and the complete setup guide are added in the following milestones; this README will be expanded into the full buyer guide.

## Tech stack

- Laravel 13 (PHP 8.3+)
- Laravel Breeze (Blade stack) for authentication
- Blade templates + Tailwind CSS
- Vite for asset bundling
- MySQL/MariaDB by default (SQLite optional for a quick local run)

## Requirements

- PHP 8.3 or newer with the usual Laravel extensions (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, etc.)
- Composer 2
- Node.js 20+ and npm
- MySQL or MariaDB (XAMPP/Laragon are fine) for the default configuration

## Installation

1. Install PHP dependencies and create your environment file:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. Create an empty MySQL database named `lms` (or change `DB_DATABASE` in `.env`).

3. Check the database settings in `.env` (defaults match a standard XAMPP/Laragon MySQL install):

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lms
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Run the migrations:

   ```bash
   php artisan migrate
   ```

5. Create the public storage symlink (used for uploaded files):

   ```bash
   php artisan storage:link
   ```

6. Install and build the front-end assets:

   ```bash
   npm install
   npm run build
   ```

7. Start the application:

   ```bash
   php artisan serve
   ```

   Then open <http://localhost:8000> and register an account.

### SQLite alternative

For a quick local run without MySQL, set `DB_CONNECTION=sqlite` in `.env` (and remove or ignore the other `DB_*` values), then:

```bash
touch database/database.sqlite
php artisan migrate
```

## Development

Run Vite in watch mode while developing:

```bash
npm run dev
```

In a second terminal:

```bash
php artisan serve
```

## Testing

The test suite uses an in-memory SQLite database (see `phpunit.xml`), so it does not touch your development database:

```bash
php artisan test
```

## Customization

- **App name:** set `APP_NAME` in `.env` (used in page titles and the navigation bar).
- **Logo:** replace `resources/views/components/application-logo.blade.php`.
- **Colors and styling:** edit `tailwind.config.js` and `resources/css/app.css`.
- **Labels and features:** the application uses plain Blade views, Eloquent models, and resource controllers, so changes stay traceable from route to controller to model to view.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
