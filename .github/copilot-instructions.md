# Copilot Instructions for BEFRESH (Laravel Bakery Project)

## Project Overview
- This is a Laravel 9 web application for a bakery e-commerce platform.
- Main features: product catalog, cart, checkout, user/admin dashboards, ratings, comments, PDF reports, and Midtrans payment integration.
- Frontend assets are managed with Vite (see `vite.config.js`, `resources/css`, `resources/js`).

## Key Architecture
- **Domain Structure:**
  - `app/Models/`: Eloquent models for all domain entities (Produk, Kategori, User, etc.)
  - `app/Http/Controllers/`: Route handlers for user/admin, cart, checkout, payment, etc.
  - `app/Services/Midtrans/`: Payment integration logic (Snap, callbacks)
  - `app/Traits/Uuid.php`: Shared trait for UUID support
  - `resources/views/landingpage/`: Blade templates for main pages
  - `routes/web.php`: Main web routes, grouped by user/admin, with middleware for auth/roles
- **Data Flow:**
  - Products, categories, ratings, and comments are loaded and filtered in route closures/controllers (see homepage logic in `routes/web.php`).
  - Checkout and payment use Midtrans via service classes and config in `config/midtrans.php`.

## Developer Workflows
- **Build Frontend:**
  - `npm run dev` (for local Vite dev server)
  - `npm run build` (for production assets)
- **Run Tests:**
  - `vendor/bin/phpunit` (uses `phpunit.xml`, tests in `tests/Feature` and `tests/Unit`)
- **Database:**
  - Migrations in `database/migrations/`, factories in `database/factories/`
  - Seeders in `database/seeders/`
- **Composer Scripts:**
  - Autoload, asset publish, env setup, key generation (see `composer.json`)

## Conventions & Patterns
- **Controllers:**
  - Use resource controllers for CRUD (e.g., `Route::resource('/data-produk', ...)`)
  - Middleware for `auth` and `admin` roles is enforced in routes
- **Models:**
  - Eloquent relationships (e.g., `Produk` has `kategori`, `ProdukRating`)
- **Views:**
  - Blade templates in `resources/views/landingpage/` for all user-facing pages
- **Payments:**
  - Midtrans integration via service classes and callback route (`/payments/midtrans-notification`)
- **PDF Generation:**
  - Admin can generate PDF reports (see `PenjualanController::cetakPdf`)

## Integration Points
- **External:**
  - Midtrans (payment gateway, see `app/Services/Midtrans/` and `config/midtrans.php`)
  - DomPDF (PDF generation, via `barryvdh/laravel-dompdf`)
  - Guzzle (HTTP client)
- **Internal:**
  - Auth via Laravel Sanctum
  - Role-based access via middleware

## Examples
- To add a new product, update `app/Models/Produk.php`, create a migration, and use `DataProdukController` for CRUD.
- To customize checkout, edit `CheckoutController` and related Blade views.
- For payment logic, see `CreateSnapTokenService.php` and `CallbackService.php`.

## References
- Main config: `config/app.php`, `config/midtrans.php`
- Main routes: `routes/web.php`, `routes/api.php`
- Main entry: `public/index.php`

---

**If any section is unclear or missing, please provide feedback so this guide can be improved.**
