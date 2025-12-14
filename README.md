# Veridict - Crypto Trading Platform

A cryptocurrency limit order trading platform with real-time order matching, WebSocket-based live updates, and a modern SPA frontend.

## Project Structure

```
/veridict
├── /backend          # Laravel 12.x API application
└── /frontend         # Vue.js 3.x SPA application
```

## Features

- User authentication (register, login, logout)
- USD and cryptocurrency wallet management
- Limit order placement (BUY/SELL)
- Real-time order matching engine
- Live orderbook updates via Pusher
- Commission calculation (1.5%)
- Real-time balance and order status updates

## Technology Stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 12.x (PHP 8.2+) |
| Frontend | Vue.js 3.x (Composition API) |
| Database | MySQL |
| Real-time | Pusher |
| CSS | Tailwind CSS 4.x |
| State | Pinia |
| Auth | Laravel Sanctum |

## Quick Start

### Prerequisites

- PHP 8.2+ with required extensions
- Composer
- Node.js 18+ & npm
- MySQL database
- Pusher account (for real-time features)

### 1. Clone the Repository

```bash
git clone <repository-url>
cd veridict
```

### 2. Backend Setup
See [backend/README.md](./backend/README.md) for detailed setup instructions.

### 3. Frontend Setup
See [frontend/README.md](./frontend/README.md) for detailed setup instructions.

## Default Test Users

After seeding, you can login with:

| Email | Password | USD Balance | BTC | ETH |
|-------|----------|-------------|-----|-----|
| user1@example.com | password | $100,000 | 1.0 | 10.0 |
| user2@example.com | password | $50,000 | 0.5 | 5.0 |

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register new user |
| POST | `/api/login` | Login |
| POST | `/api/logout` | Logout |
| GET | `/api/profile` | Get user profile & wallet |
| GET | `/api/orders` | Get user orders |
| POST | `/api/orders` | Place new order |
| POST | `/api/orders/{id}/cancel` | Cancel order |
| GET | `/api/orderbook` | Get orderbook |

## Architecture

### Backend (Domain-Driven Design)

```
app/Domain/
├── Auth/       # Authentication
├── Wallet/     # Balance & asset management
├── Trading/    # Orders, matching, commission
└── Shared/     # Common utilities
```

### Frontend (Feature-Based)

```
src/domains/
├── auth/       # Login, register
├── wallet/     # Balance display
└── trading/    # Orders, orderbook
```

## License

Copyright (c) 2025 Rosen Anastasov

Permission is hereby granted to view this code solely for evaluation.

No permission is granted to:
- use this code in production
- copy or redistribute it
- modify or derive works from it

All other rights are reserved.
