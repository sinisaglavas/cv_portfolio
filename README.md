# CV Portfolio

A personal CV and portfolio website built with Laravel, Blade, CSS, and JavaScript. It presents software and web-development experience, a downloadable CV, and selected projects.

## Run with Docker

Requirements: Docker Engine and the Docker Compose plugin.

```bash
docker compose up --build
```

Open [http://localhost:8000](http://localhost:8000).

The application runs in one PHP/Apache container. It does not require MySQL, Redis, a queue worker, or a separate Vite container.

To stop the application:

```bash
docker compose down
```

## Run locally

Requirements: PHP 8.4 and Composer.

```bash
composer install
test -f .env || cp .env.example .env
# Run only when creating a new .env file.
php artisan key:generate
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000).

The current portfolio assets are served directly from `public/`. Install Node.js dependencies only when changing frontend dependencies or building Vite assets.
