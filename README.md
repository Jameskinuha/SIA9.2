# Sia9.1

This is a Laravel application with Supabase job listing and job detail pages.

## Features

- Job listings fetched from Supabase
- Single job detail page loaded from Supabase
- Environment-configured `SUPABASE_URL` and `SUPABASE_KEY`
- Local session driver using files

## Setup

1. Copy `.env.example` to `.env`
2. Configure `SUPABASE_URL` and `SUPABASE_KEY`
3. Run `php artisan serve`
4. Open `http://127.0.0.1:8000/jobs`

## License

Laravel is open-sourced software licensed under the MIT license.
