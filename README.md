# Team API. Laravel 12 + MongoDB

JSON-only backend with custom bearer-token authentication.

## Requirements
- PHP 8.2+
- Composer
- MongoDB Community Server or Atlas
- PHP MongoDB extension

## Setup
```bash
copy .env.example .env
composer install
php artisan key:generate
php artisan serve
```

Set `DB_URI` and `DB_DATABASE` in `.env`.

## API conventions
- Base URL: `/api/v1`
- All endpoints use `POST` and JSON bodies.
- No IDs are passed in URLs.
- CRUD method and route names are aligned: `create`, `read`, `update`, `delete`.
- Protected endpoints require `Authorization: Bearer <token>`.

## Channel scoping
- `direct`: company-wise, no `team_id`, unique participant set per company.
- `public`: team-wise, team members may read it.
- `private`: team-wise, explicit channel members only.
- All messages use `MessageController` and the `messages` collection.

See `API.md` for request examples.
