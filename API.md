# Team API
Base URL: `http://127.0.0.1:8000/api/v1`

All requests must use `Content-Type: application/json` and `Accept: application/json`.
Protected routes require `Authorization: Bearer <token>`.

## Auth
- `POST /auth/register`
- `POST /auth/login`
- `POST /auth/profile`
- `POST /auth/logout`

## CRUD route groups
Each resource uses exactly four actions and IDs are passed in the JSON body, never in the URL.
- `/companies/create|read|update|delete`
- `/teams/create|read|update|delete`
- `/members/create|read|update|delete`
- `/channels/create|read|update|delete`
- `/messages/create|read|update|delete`

## Channels
- `direct`: company-wise and must not contain `team_id`
- `public`: team-wise
- `private`: team-wise and limited to explicit members

## Start
```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan optimize:clear
php artisan serve
```
