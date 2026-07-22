# Refactor summary

## Implemented
- Removed Laravel Sanctum and Breeze dependencies from `composer.json`.
- Added custom hashed bearer-token authentication with expiration and revocation.
- Converted the application into a JSON-only API.
- Added global JSON exception rendering.
- Moved validation to dedicated Form Request classes.
- Removed nested controller directories.
- Added separate route files for auth, companies, teams, channels, and messages.
- Removed URL parameters. Resource IDs are accepted in JSON request bodies.
- Standardized resource actions and route names to create, read, update, and delete.
- Added service classes so controllers only coordinate requests and responses.
- Unified direct, public, and private messaging under one Channel model and one MessageController.
- Direct channels are company-wise. Public and private channels are team-wise.
- Removed the Blade application. Mail may still use Blade templates when added.
- Removed `.env`, `.git`, `vendor`, and `node_modules` from the deliverable.

## Verification performed
- PHP syntax lint passed for application, bootstrap, config, and route files.
- Confirmed no dynamic URL parameters exist in API route files.
- Confirmed only top-level controllers remain.
- Confirmed no Sanctum, DirectMessage, Blade response, redirect, or controller try-catch references remain.

## Local runtime requirements
- PHP 8.2+
- Composer
- MongoDB Community Server or MongoDB Atlas
- PHP MongoDB extension

Run `composer install` before starting the project because vendor files are intentionally excluded.
