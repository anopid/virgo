# Veridict Backend - Laravel API

Laravel 12.x REST API for the crypto trading platform with real-time broadcasting via Pusher.

## Requirements

### PHP Version

- **PHP 8.2+** (recommended: PHP 8.4)

### Required PHP Extensions

```
bcmath
ctype
curl
dom
fileinfo
filter
hash
json
mbstring
openssl
pcre
pdo
pdo_mysql   # For MySQL database
session
tokenizer
xml
```

### Check PHP Extensions

```bash
php -m | grep -E "bcmath|pdo_mysql|mbstring|openssl|curl"
```

### Install Missing Extensions (Ubuntu/Debian)

```bash
sudo apt-get update
sudo apt-get install php8.4-bcmath php8.4-mysql php8.4-mbstring php8.4-curl php8.4-xml
```

### Install Missing Extensions (macOS with Homebrew)

```bash
brew install php
# Extensions are typically included
```

## Installation

### 1. Install Dependencies

```bash
composer install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure `.env`

```env
# Application
APP_NAME=Veridict
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=veridict
DB_USERNAME=root
DB_PASSWORD=your_password

# Queue (required for order matching)
QUEUE_CONNECTION=database

# Broadcasting (Pusher)
BROADCAST_CONNECTION=pusher

PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=eu

# Sanctum (for SPA authentication)
SANCTUM_STATEFUL_DOMAINS=localhost:5173,localhost:3000
```

### 4. Publish Required Configurations

```bash
# Sanctum (authentication)
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Broadcasting
php artisan vendor:publish --tag=laravel-broadcasting
```

### 5. Run Migrations

```bash
# Create all tables
php artisan migrate

# Or fresh migration (drops all tables first)
php artisan migrate:fresh
```

### 6. Seed Database (Optional)

```bash
# Seed with test data
php artisan db:seed

# Or fresh migration with seeding
php artisan migrate:fresh --seed
```

## Running the Application

### Development Server

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

The API will be available at `http://localhost:8000`

### Queue Worker (REQUIRED)

The queue worker is required for order matching to work:

```bash
php artisan queue:work
```

For development with auto-restart on code changes:

```bash
php artisan queue:listen
```

### Run Everything Together

```bash
composer dev
```

This runs the server, queue worker, and log viewer concurrently.

## API Endpoints

### Authentication

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/register` | Register new user | No |
| POST | `/api/login` | Login and get token | No |
| POST | `/api/logout` | Logout | Yes |

### Profile & Wallet

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/profile` | Get user profile & wallet balances | Yes |

### Trading

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/orders` | Get user's orders | Yes |
| POST | `/api/orders` | Place new limit order | Yes |
| POST | `/api/orders/{id}/cancel` | Cancel open order | Yes |
| GET | `/api/orderbook?symbol=BTC` | Get orderbook for symbol | Yes |

### Broadcasting Auth

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/broadcasting/auth` | Pusher channel auth | Yes |

## Request/Response Examples

### Register

```bash
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

### Login

```bash
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password"
}
```

Response:
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "token": "1|abc123..."
}
```

### Place Order

```bash
POST /api/orders
Authorization: Bearer <token>
Content-Type: application/json

{
  "symbol": "BTC",
  "side": "buy",
  "price": "95000.00",
  "amount": "0.01"
}
```

## Database Schema

### Tables

- `users` - User accounts with USD balance
- `assets` - User cryptocurrency holdings (amount + locked_amount)
- `orders` - Order book entries
- `trades` - Executed trade history
- `jobs` - Queue jobs table
- `personal_access_tokens` - Sanctum tokens

### Key Relationships

```
User 1:N Assets
User 1:N Orders
Order N:1 Trade (as buy_order or sell_order)
```

## Pusher Events

### Private Channels (`private-user.{userId}`)

| Event | Description |
|-------|-------------|
| `OrderCreated` | New order placed |
| `OrderMatched` | Order matched/filled |
| `OrderCancelled` | Order cancelled |

### Public Channels (`orderbook.{symbol}`)

| Event | Description |
|-------|-------------|
| `OrderbookUpdated` | Orderbook changed |

## Code Quality

### Run Linter

```bash
./vendor/bin/pint
```

### Run Tests

```bash
php artisan test
```

## Troubleshooting

### "bcmul/bcadd undefined function"

Install the bcmath extension:

```bash
# Ubuntu/Debian
sudo apt-get install php8.4-bcmath

# Restart PHP-FPM if applicable
sudo systemctl restart php8.4-fpm
```

### "personal_access_tokens table not found"

Publish and run Sanctum migrations:

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

### Queue jobs not processing

Make sure the queue worker is running:

```bash
php artisan queue:work
```

### Pusher events not broadcasting

1. Check `.env` has correct Pusher credentials
2. Ensure `BROADCAST_CONNECTION=pusher`
3. Ensure queue worker is running (events are queued)

## Project Structure

```
app/
├── Domain/
│   ├── Auth/           # Authentication logic
│   │   ├── Actions/
│   │   ├── Data/
│   │   └── Services/
│   ├── Wallet/         # Balance management
│   │   ├── Actions/
│   │   ├── Data/
│   │   ├── Exceptions/
│   │   └── Services/
│   ├── Trading/        # Order & matching
│   │   ├── Actions/
│   │   ├── Data/
│   │   ├── Enums/
│   │   ├── Events/
│   │   ├── Exceptions/
│   │   ├── Jobs/
│   │   ├── Queries/
│   │   └── Services/
│   └── Shared/         # Common utilities
├── Http/
│   └── Controllers/Api/
├── Models/
└── Providers/
```

## License

Copyright (c) 2025 Rosen Anastasov

Permission is hereby granted to view this code solely for evaluation.

No permission is granted to:
- use this code in production
- copy or redistribute it
- modify or derive works from it

All other rights are reserved.
