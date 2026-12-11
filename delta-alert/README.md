# Delta Exchange Telegram Price Alert

## 1. Install

```bash
npm install
```

## 2. Configure Telegram

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

Put your BotFather token and Telegram chat ID in `.env`.

## 3. Start

```bash
npm start
```

Open:

http://localhost:3000

## How it works

Enter a Delta symbol, for example:

BTCUSD
ETHUSD
PAXGUSD

Then enter your desired price.

If the target is below the current price, the bot waits for price <= target.

If the target is above the current price, the bot waits for price >= target.

The alert fires once. Use Reset if you want to monitor the same target again.

The app uses Delta Exchange's public WebSocket trade feed, so Delta API keys are not required for price monitoring.

IMPORTANT:
This is a continuously running Node.js process. Do not deploy the monitoring process only as a normal Vercel serverless function because the process cannot be relied on to stay alive continuously. Use a VPS or another always-on Node.js host for 24/7 alerts.

The alerts are stored in memory in this version. Restarting the Node process clears them.
