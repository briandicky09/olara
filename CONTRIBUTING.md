# Contributing to OLARA

Thank you for your interest in contributing to OLARA!

## Local Setup

1. Clone the repository and install dependencies:
   ```bash
   composer install
   npm install
   ```
2. Copy `.env.example` to `.env`, generate an app key, and configure your local database:
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```
3. Configure Midtrans **Sandbox** keys in `.env` (`MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_MERCHANT_ID`). Never commit real credentials.

## Verification Before Opening a PR

Run the automated test suite and code style check:

```bash
php artisan test
./vendor/bin/pint --test
```

## Pull Requests

- Create a focused branch off `main`.
- Keep changes minimal and include Pest tests for bug fixes or new behavior.
- Describe what changed and paste your local test output.
