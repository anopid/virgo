# Veridict Frontend - Vue.js SPA

Vue.js 3.x Single Page Application for the crypto trading platform with real-time updates via Pusher.

## Requirements

- **Node.js 20+** (recommended: Node.js 22+)
- **npm 9+** or **yarn 1.22+**

### Check Versions

```bash
node --version   # Should be v18.0.0 or higher
npm --version    # Should be v9.0.0 or higher
```

## Installation

### 1. Install Dependencies

```bash
npm install
```

### 2. Environment Configuration

```bash
cp .env.example .env
```

### 3. Configure `.env`

```env
# Backend API URL
VITE_API_URL=http://localhost:8000/api

# Pusher Configuration (must match backend)
VITE_PUSHER_APP_KEY=your_pusher_app_key
VITE_PUSHER_APP_CLUSTER=eu
```

## Running the Application

### Development Server

```bash
npm run dev
```

The application will be available at `http://localhost:5173`

### Production Build

```bash
npm run build
```

Built files will be in the `dist/` directory.

### Preview Production Build

```bash
npm run preview
```

## Technology Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| Vue.js | 3.5.x | UI Framework |
| TypeScript | 5.9.x | Type Safety |
| Vite | 7.x | Build Tool |
| Vue Router | 4.6.x | Routing |
| Pinia | 3.x | State Management |
| Axios | 1.13.x | HTTP Client |
| Pusher.js | 8.4.x | Real-time |
| Tailwind CSS | 4.x | Styling |

## Project Structure

```
src/
├── domains/                 # Feature-based modules
│   ├── auth/
│   │   ├── components/      # LoginForm, RegisterForm
│   │   ├── services/        # authService.ts
│   │   ├── stores/          # authStore.ts
│   │   ├── types/           # auth.types.ts
│   │   └── views/           # LoginView, RegisterView
│   ├── wallet/
│   │   ├── components/      # WalletOverview, BalanceCard
│   │   ├── services/        # walletService.ts
│   │   ├── stores/          # walletStore.ts
│   │   └── types/           # wallet.types.ts
│   └── trading/
│       ├── components/      # LimitOrderForm, OrderBook, OrderList
│       ├── services/        # orderService.ts, orderbookService.ts
│       ├── stores/          # ordersStore.ts, orderbookStore.ts
│       ├── types/           # order.types.ts, orderbook.types.ts
│       └── views/           # TradingView.vue
├── shared/
│   ├── components/
│   │   ├── layout/          # AppLayout, AppHeader
│   │   ├── ui/              # AppButton, AppInput, AppCard
│   │   └── feedback/        # ToastContainer
│   ├── composables/         # usePusher, useToast
│   ├── services/            # apiClient, pusherClient
│   └── types/               # common types
├── router/                  # Vue Router config
├── App.vue
├── main.ts
└── style.css
```

## Features

### Authentication

- User registration with validation
- Login with token-based auth (Sanctum)
- Automatic token persistence in localStorage
- Protected routes with navigation guards

### Trading Dashboard

- Real-time orderbook display
- Limit order form (BUY/SELL)
- Order list with filtering
- Order cancellation

### Wallet

- USD balance display
- Cryptocurrency holdings (amount + locked)
- Real-time balance updates

### Real-time Updates

All updates happen automatically via Pusher:

| Event | UI Update |
|-------|-----------|
| `OrderCreated` | Add order to list, update balance |
| `OrderMatched` | Update order status, update balance, show toast |
| `OrderCancelled` | Update order status, update balance, show toast |
| `OrderbookUpdated` | Refresh orderbook display |

## Available Scripts

| Command | Description |
|---------|-------------|
| `npm run dev` | Start development server |
| `npm run build` | Build for production |
| `npm run preview` | Preview production build |

## Environment Variables

| Variable | Description | Example |
|----------|-------------|---------|
| `VITE_API_URL` | Backend API base URL | `http://localhost:8000/api` |
| `VITE_PUSHER_APP_KEY` | Pusher application key | `abc123...` |
| `VITE_PUSHER_APP_CLUSTER` | Pusher cluster region | `eu` |


## Deployment

### Static Hosting (Netlify, Vercel, etc.)

1. Build the project:
   ```bash
   npm run build
   ```

2. Deploy the `dist/` folder

3. Configure redirects for SPA routing:

   **Netlify** (`_redirects` in `public/`):
   ```
   /*    /index.html   200
   ```

   **Vercel** (`vercel.json`):
   ```json
   {
     "rewrites": [{ "source": "/(.*)", "destination": "/index.html" }]
   }
   ```

### Docker

```dockerfile
FROM node:20-alpine as build
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM nginx:alpine
COPY --from=build /app/dist /usr/share/nginx/html
COPY nginx.conf /etc/nginx/nginx.conf
EXPOSE 80
CMD ["nginx", "-g", "daemon off;"]
```

### Environment Variables in Production

For production builds, set environment variables before building:

```bash
VITE_API_URL=https://api.example.com VITE_PUSHER_APP_KEY=xxx npm run build
```

Or use `.env.production`:

```env
VITE_API_URL=https://api.example.com
VITE_PUSHER_APP_KEY=your_production_key
VITE_PUSHER_APP_CLUSTER=eu
```

## License

Copyright (c) 2025 Rosen Anastasov

Permission is hereby granted to view this code solely for evaluation.

No permission is granted to:
- use this code in production
- copy or redistribute it
- modify or derive works from it

All other rights are reserved.
