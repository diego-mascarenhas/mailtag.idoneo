<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

## mailtag.idoneo

Laravel app to manage multiple IMAP mailboxes per team, sync emails, and classify them with AI (Laravel AI SDK). UI is Filament 5 only; multi-tenancy is by Jetstream teams.

### Requirements

- PHP 8.2+
- Composer
- Node.js & NPM (for frontend assets)
- Laravel 12, Jetstream (Livewire 4 + teams), Filament 5, Webklex/laravel-imap, Laravel AI

### Setup

1. Clone and install dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```

2. Copy `.env.example` to `.env`, generate `APP_KEY`, and configure:
   - Database (e.g. MySQL or SQLite)
   - At least one AI provider key for email classification (e.g. `OPENAI_API_KEY`). See Laravel AI docs for other providers.

3. Run migrations:
   ```bash
   php artisan migrate
   ```

4. (Optional) For local development with [Herd](https://herd.laravel.com), park the project under `~/Sites` and use a `.test` domain (e.g. `mailtag.idoneo.test`). Set `APP_URL` in `.env` accordingly.

5. Run the scheduler (e.g. in production via cron or locally with `php artisan schedule:work`) so that `mailboxes:sync` runs every five minutes.

6. Open the app at `/admin`, log in (or register), create or select a team, then add mailboxes and sync. Emails are classified in the background after sync when a queue worker is running.

### Scheduler

- `mailboxes:sync` is scheduled every five minutes in `routes/console.php`. Ensure a single cron entry runs `php artisan schedule:run` (or use `schedule:work` locally).

### License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
