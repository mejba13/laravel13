<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel 13 Logo">
</p>

<h1 align="center">Laravel 13</h1>

<p align="center">
  <strong>The PHP Framework for Web Artisans — Version 13</strong>
</p>

<img width="1879" height="1433" alt="CleanShot 2026-02-23 at 1  12 08" src="https://github.com/user-attachments/assets/06048b6e-fa3d-418e-bd21-49a80fa0c230" />


<p align="center">
  <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Version"></a>
  <a href="https://www.php.net/releases/8.3/en.php"><img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+"></a>
  <a href="https://opensource.org/licenses/MIT"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
</p>

<p align="center">
  <a href="https://laravel.com/docs">Documentation</a> •
  <a href="https://laracasts.com">Laracasts</a> •
  <a href="https://laravel-news.com">Laravel News</a> •
  <a href="https://cloud.laravel.com">Laravel Cloud</a>
</p>

---

## About This Project

This is a **Laravel 13** project featuring a modern cosmic-themed welcome page with animated stars, nebula gradients, and glassmorphism UI elements. Built on PHP 8.3+ with all the latest Laravel 13 features.

### Screenshot

<p align="center">
  <img src="https://via.placeholder.com/800x450/0b0e2a/e8713a?text=Laravel+13+Cosmic+Welcome+Page" alt="Laravel 13 Welcome Page" width="700">
</p>

---

## Requirements

| Requirement | Version |
|------------|---------|
| **PHP** | 8.3, 8.4, or 8.5 |
| **Composer** | 2.x |
| **Node.js** | 18+ (for Vite asset building) |
| **npm** | 9+ |
| **Database** | SQLite (default), MySQL 8.0+, PostgreSQL 13+, or MariaDB 10.5+ |

---

## Installation

### Option 1: Fresh Install via Laravel Installer (Recommended)

```bash
# Install the Laravel installer globally
composer global require laravel/installer

# Create a new Laravel 13 project
laravel new my-project

# Navigate into the project
cd my-project
```

### Option 2: Fresh Install via Composer

```bash
# Create a new Laravel 13 project using Composer
composer create-project laravel/laravel my-project "^13.0"

# Navigate into the project
cd my-project
```

### Option 3: Clone This Repository

```bash
# Clone the repository
git clone https://github.com/mejba13/laravel13.git

# Navigate into the project
cd laravel13

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database (default)
touch database/database.sqlite

# Run database migrations
php artisan migrate

# Install frontend dependencies
npm install

# Build frontend assets
npm run build
```

### Quick Setup (One Command)

If you cloned this repo, you can use the built-in setup script:

```bash
composer setup
```

This runs: `composer install` → `.env` copy → `key:generate` → `migrate` → `npm install` → `npm run build`

---

## Running the Application

### Development Mode (Recommended)

Start all development services concurrently (web server, queue worker, log viewer, and Vite):

```bash
composer dev
```

This launches:
- **Web Server** → `http://localhost:8000`
- **Queue Worker** → Processes background jobs
- **Laravel Pail** → Real-time log viewer
- **Vite** → Hot module replacement for frontend assets

### Individual Services

```bash
# Start only the web server
php artisan serve

# Start Vite dev server (in a separate terminal)
npm run dev

# Start queue worker (in a separate terminal)
php artisan queue:listen

# Start log viewer (in a separate terminal)
php artisan pail
```

### Using Laravel Herd (macOS)

If you use [Laravel Herd](https://herd.laravel.com/), the app is automatically available at:

```
http://your-project-folder.test
```

No need to run `php artisan serve`.

---

## Running Tests

```bash
# Run all tests
php artisan test

# Run tests in parallel (faster)
php artisan test --parallel

# Run with coverage
php artisan test --coverage

# Run a specific test file
php artisan test --filter=ExampleTest

# Using the composer shortcut
composer test
```

---

## Laravel 13 Features

### 1. PHP 8 Attributes Everywhere

Native PHP Attributes replace class properties for configuration. Fully backwards-compatible — adopt at your own pace.

**Eloquent Models:**

```php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Appends;

#[Table('users')]
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
#[Appends(['full_name'])]
class User extends Model
{
    // Class body is purely business logic — no configuration clutter

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
```

**Available Eloquent Attributes:**

| Attribute | Replaces Property |
|-----------|------------------|
| `#[Table]` | `$table` |
| `#[Fillable]` | `$fillable` |
| `#[Guarded]` | `$guarded` |
| `#[Hidden]` | `$hidden` |
| `#[Visible]` | `$visible` |
| `#[Connection]` | `$connection` |
| `#[Appends]` | `$appends` |
| `#[Touches]` | `$touches` |
| `#[Unguarded]` | New — no property equivalent |

**Queue Jobs:**

```php
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\{Connection, Queue, Tries, Timeout, Backoff, MaxExceptions, UniqueFor};

#[Connection('redis')]
#[Queue('high-priority')]
#[Tries(3)]
#[Timeout(120)]
#[Backoff([10, 30, 60])]
#[MaxExceptions(2)]
#[UniqueFor(3600)]
class ProcessPayment implements ShouldQueue
{
    public function handle(): void
    {
        // All configuration visible at the class declaration
    }
}
```

**Artisan Commands:**

```php
use Illuminate\Console\Command;
use Illuminate\Console\Attributes\{AsCommand, Description, Schedule};

#[AsCommand('reports:generate')]
#[Description('Generate monthly reports for all active clients')]
#[Schedule('monthly')]
class GenerateReports extends Command
{
    public function handle(): void
    {
        // Command logic
    }
}
```

---

### 2. Cache::touch()

Extend a cached item's TTL without reading or re-storing the value. Eliminates the wasteful get-and-put pattern.

```php
// OLD way — wasteful (reads + serializes + writes the entire value)
$data = Cache::get('user_session_123');
Cache::put('user_session_123', $data, now()->addHours(2));

// NEW way — efficient (only updates the expiration timer)
$extended = Cache::touch('user_session_123', now()->addHours(2));
// Returns true if key existed, false if not
```

**Works with all cache drivers:** Array, APC, Database, DynamoDB, File, Memcached, Redis, and Null.

**Best use cases:**
- Session keep-alive without reading payload
- Rate limit window refresh
- Distributed lock TTL extension
- Feature flag lifetime management
- Cache warming during traffic spikes

---

### 3. Reverb Database Driver

Horizontal WebSocket scaling without Redis. Your existing MySQL or PostgreSQL database handles channel and connection state.

```env
# .env — No Redis needed for WebSockets
REVERB_STATE_DRIVER=database
```

**Use database driver for:** Small-medium apps (under 500 connections), simpler infrastructure, local development.

**Keep Redis for:** Thousands of concurrent connections, sub-millisecond state operations, apps already running Redis.

---

### 4. Fully Typed Eloquent Properties

Native PHP type declarations on model attributes for IDE autocomplete, static analysis, and runtime safety.

```php
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected string $name;
    protected string $email;
    protected ?Carbon $email_verified_at;
    protected bool $is_active;
    protected int $login_count;
}
```

**Benefits:**
- Full IDE autocomplete — no more `mixed` types
- PHPStan/Psalm catch type errors automatically
- Self-documenting models — no need to check migration files
- Runtime type safety — mismatches throw errors early

---

### 5. Subdomain Routing Priority

Subdomain routes now automatically register before non-domain routes. No more workarounds with route ordering.

```php
// These work correctly regardless of definition order
Route::domain('{tenant}.app.com')->group(function () {
    Route::get('/dashboard', TenantDashboardController::class);
});

Route::get('/dashboard', MainDashboardController::class);
```

---

### 6. MySQL DELETE with JOIN

Full `DELETE ... JOIN` queries with `ORDER BY` and `LIMIT` support in the query builder.

```php
DB::table('orders')
    ->join('users', 'orders.user_id', '=', 'users.id')
    ->where('users.is_inactive', true)
    ->orderBy('orders.created_at')
    ->limit(1000)
    ->delete();
```

---

### 7. Additional Improvements

| Feature | Description |
|---------|-------------|
| **Model Boot Restrictions** | Prevents Eloquent model instantiation during `boot()` — catches recursive bugs |
| **HTTP Pool Concurrency** | `PendingRequest::pool()` defaults to concurrency of 2 instead of serial |
| **JobAttempted Event** | Exposes actual exception object instead of boolean flag |
| **Polymorphic Pivot Naming** | Morph pivot tables use plural naming convention |
| **Symfony 7.4 & 8.0** | Updated underlying Symfony dependencies |
| **String Factory Reset** | Prevents cross-test contamination |
| **Agentic Development** | Laravel Boost for AI coding agents (Claude Code, Cursor, Copilot) |

---

## Breaking Changes

Before upgrading from Laravel 12, check for these:

### Model Boot Queries

```bash
# Search your codebase
grep -rn "static function boot" app/Models/
grep -rn "static function booted" app/Models/
```

**Fix:** Move model queries from `boot()` to observers.

### JobAttempted Event API

```php
// OLD
if ($event->exceptionOccurred) { ... }

// NEW
if ($event->exception) {
    Log::error($event->exception->getMessage());
}
```

### Polymorphic Pivot Tables

Morph pivot tables now use plural names. Either rename tables or explicitly declare:

```php
return $this->morphToMany(Tag::class, 'taggable', 'taggables');
```

---

## Upgrade from Laravel 12

```bash
# Step 1: Verify PHP 8.3+
php -v

# Step 2: Update composer.json
# Change: "laravel/framework": "^13.0"

# Step 3: Run composer update
composer update

# Step 4: Run tests
php artisan test --parallel

# Step 5: Run static analysis (if using PHPStan)
./vendor/bin/phpstan analyse
```

For automated upgrades, use [Laravel Shift](https://laravelshift.com/).

---

## Release Timeline

| Milestone | Date |
|-----------|------|
| **Release** | Q1 2026 |
| **Bug Fixes Until** | Q3 2027 |
| **Security Patches Until** | Q1 2028 |
| **PHP Support** | 8.3, 8.4, 8.5 |
| **Symfony Compatibility** | 7.4, 8.0 |

---

## Project Structure

```
laravel13/
├── app/
│   ├── Http/Controllers/    # Request handlers
│   ├── Models/              # Eloquent models
│   └── Providers/           # Service providers
├── config/                  # Configuration files
├── database/
│   ├── factories/           # Model factories
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── public/                  # Public web root
├── resources/
│   ├── css/                 # Stylesheets
│   ├── js/                  # JavaScript
│   └── views/               # Blade templates
├── routes/
│   ├── web.php              # Web routes
│   ├── api.php              # API routes
│   └── console.php          # Console routes
├── storage/                 # Logs, cache, sessions
├── tests/                   # PHPUnit tests
├── composer.json            # PHP dependencies
├── package.json             # Node dependencies
└── vite.config.js           # Vite configuration
```

---

## Useful Commands

```bash
# Artisan
php artisan list                    # List all commands
php artisan make:model Post -mfc    # Model + Migration + Factory + Controller
php artisan make:controller Api/V1/PostController --api
php artisan migrate:fresh --seed    # Reset & seed database
php artisan route:list              # Show all routes
php artisan config:clear            # Clear config cache
php artisan cache:clear             # Clear application cache
php artisan optimize                # Cache config, routes, views

# Composer
composer setup                      # Full project setup
composer dev                        # Start all dev services
composer test                       # Run test suite

# npm
npm run dev                         # Vite dev server with HMR
npm run build                       # Production asset build
```

---

## Learning Resources

- [Laravel Documentation](https://laravel.com/docs) — Official docs
- [Laracasts](https://laracasts.com) — Video tutorials
- [Laravel News](https://laravel-news.com) — Community news & packages
- [Laravel Learn](https://laravel.com/learn) — Bite-sized lessons
- [Laravel Daily](https://laraveldaily.com) — Tips & tricks
- [Laravel Bootcamp](https://bootcamp.laravel.com) — Build your first app

---

## Contributing

Contributions are welcome! Please see the [Laravel contribution guide](https://laravel.com/docs/contributions) for details.

## Security Vulnerabilities

If you discover a security vulnerability, please email [taylor@laravel.com](mailto:taylor@laravel.com). All vulnerabilities will be promptly addressed.

## License

This project is open-sourced software licensed under the [MIT License](https://opensource.org/licenses/MIT).

---

## Let's Work Together

Looking to build AI systems, automate workflows, or scale your tech infrastructure? I'd love to help.

| Platform | Link |
|----------|------|
| **Fiverr** (custom builds & integrations) | [fiverr.com/s/EgxYmWD](https://www.fiverr.com/s/EgxYmWD) |
| **Portfolio** | [mejba.me](https://www.mejba.me) |
| **Ramlit Limited** (enterprise solutions) | [ramlit.com](https://www.ramlit.com) |
| **ColorPark** (design & branding) | [colorpark.io](https://www.colorpark.io) |
| **xCyberSecurity** (security services) | [xcybersecurity.io](https://www.xcybersecurity.io) |

---

<p align="center">
  <sub>Laravel 13 Explained by <a href="https://www.mejba.me">Mejba Ahmed</a></sub>
</p>
