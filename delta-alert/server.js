const express = require("express");
const axios = require("axios");
const WebSocket = require("ws");
require("dotenv").config();

const app = express();
const PORT = process.env.PORT || 3000;
const STATIC_URL = 'http://localhost:3000'

const DELTA_API = "https://api.india.delta.exchange";
const DELTA_WS = "wss://public-socket.india.delta.exchange";

const TELEGRAM_BOT_TOKEN = process.env.TELEGRAM_BOT_TOKEN;
const TELEGRAM_CHAT_ID = process.env.TELEGRAM_CHAT_ID;

// In-memory alerts.
// For a production deployment, use a database if you need alerts to survive restarts.
const alerts = new Map();

let ws = null;
let reconnectTimer = null;
let heartbeatTimer = null;

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// ---------------------------------------------------------
// HTML DASHBOARD
// ---------------------------------------------------------
app.get("/", (req, res) => {
  res.send(`<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Delta Price Alert</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #0b1020;
      color: #fff;
    }
    .wrap {
      max-width: 1100px;
      margin: auto;
      padding: 24px;
    }
    h1 { margin: 0 0 6px; }
    .sub { color: #9ca8c7; margin-bottom: 24px; }
    .card {
      background: #121a2e;
      border: 1px solid #263250;
      border-radius: 16px;
      padding: 18px;
      margin-bottom: 18px;
    }
    .form {
      display: grid;
      grid-template-columns: 1fr 1fr auto;
      gap: 12px;
    }
    input, button {
      width: 100%;
      border: 0;
      border-radius: 10px;
      padding: 13px 14px;
      font-size: 15px;
    }
    input {
      background: #080d19;
      color: #fff;
      border: 1px solid #2a3656;
    }
    button {
      cursor: pointer;
      background: #18d26e;
      color: #04130b;
      font-weight: 700;
    }
    button:hover { opacity: .9; }
    .danger {
      background: #ff4d5e;
      color: #fff;
      padding: 8px 12px;
      width: auto;
    }
    .secondary {
      background: #34415f;
      color: #fff;
      padding: 8px 12px;
      width: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      text-align: left;
      padding: 12px 8px;
      border-bottom: 1px solid #263250;
    }
    th { color: #9ca8c7; font-size: 13px; }
    .green { color: #18d26e; }
    .yellow { color: #ffd84d; }
    .red { color: #ff6675; }
    .status {
      display: inline-block;
      padding: 5px 9px;
      border-radius: 999px;
      background: #203a2b;
      color: #18d26e;
      font-size: 12px;
      font-weight: 700;
    }
    .triggered {
      background: #3a2529;
      color: #ff6675;
    }
    .small { color: #8995b3; font-size: 12px; margin-top: 10px; }
    #message { min-height: 22px; margin-top: 12px; }
    @media (max-width: 700px) {
      .form { grid-template-columns: 1fr; }
      table { font-size: 13px; }
      th:nth-child(4), td:nth-child(4) { display: none; }
    }
    .symbol-box {
      position: relative;
    }
    
    .suggestions {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      z-index: 1000;
      background: #121a2e;
      border: 1px solid #2a3656;
      border-radius: 10px;
      max-height: 300px;
      overflow-y: auto;
    }
    
    .suggestion {
      padding: 12px 14px;
      cursor: pointer;
      border-bottom: 1px solid #263250;
    }
    
    .suggestion:hover {
      background: #1c2945;
    }
    
    .suggestion-symbol {
      font-weight: bold;
    }
    
    .suggestion-name {
      color: #8995b3;
      font-size: 12px;
      margin-left: 8px;
    }
  </style>
</head>
<body>
<div class="wrap">
  <h1>⚡ Delta Exchange Price Alerts</h1>
  <div class="sub">Enter a Delta symbol and your desired price. Telegram will alert you when price reaches the level.</div>

  <div class="card">
    <h3>Add price alert</h3>
    <div class="form"> 
      <div class="symbol-box">
        <input
          id="symbol"
          placeholder="Search coin e.g. BTC, ETH, SOL..."
          autocomplete="off"
          oninput="searchSymbols()"
        >
        <div id="symbolSuggestions" class="suggestions"></div>
      </div>
      <input id="target" type="number" step="any" placeholder="Desired price">
      <button onclick="addAlert()">➕ Add Alert</button>
    </div>
    <div class="small">
      If target is below the current price, the alert triggers when price falls to or below it.
      If target is above the current price, it triggers when price rises to or above it.
    </div>
    <div id="message"></div>
    <button class="secondary" style="margin-top:12px" onclick="testTelegram()">📲 Test Telegram</button>
  </div>

  <div class="card">
    <h3>Active alerts</h3>
    <div style="overflow-x:auto">
      <table>
        <thead>
          <tr>
            <th>Symbol</th>
            <th>Target</th>
            <th>Live Price</th>
            <th>Direction</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="alertsBody"></tbody>
      </table>
    </div>
  </div>
</div>

<script>
async function loadAlerts() {
  const r = await fetch("/api/alerts");
  const data = await r.json();

  const body = document.getElementById("alertsBody");
  body.innerHTML = "";

  if (!data.length) {
    body.innerHTML = '<tr><td colspan="6" style="color:#8995b3">No alerts added.</td></tr>';
    return;
  }

  for (const a of data) {
    const direction = a.direction === "DOWN" ? "↓ BELOW" : "↑ ABOVE";
    const statusClass = a.triggered ? "triggered" : "";
    const statusText = a.triggered ? "TRIGGERED" : "WAITING";

    body.innerHTML +=
      '<tr>' +
        '<td><b>' + escapeHtml(a.symbol) + '</b></td>' +
        '<td>' + a.target + '</td>' +
        '<td class="green">' + (a.price ?? "-") + '</td>' +
        '<td>' + direction + '</td>' +
        '<td><span class="status ' + statusClass + '">' + statusText + '</span></td>' +
        '<td>' +
          '<button class="secondary" onclick="resetAlert(\\'' + encodeURIComponent(a.symbol) + '\\')">Reset</button>' +
          '<button class="danger" onclick="deleteAlert(\\'' + encodeURIComponent(a.symbol) + '\\')">Delete</button>' +
        '</td>' +
      '</tr>';
  }
}

async function testTelegram() {
  const msg = document.getElementById("message");
  const r = await fetch("/api/test-telegram", { method: "POST" });
  const data = await r.json();
  msg.innerHTML = data.success
    ? '<span class="green">Telegram test message sent.</span>'
    : '<span class="red">Telegram test failed. Check .env credentials.</span>';
}

async function addAlert() {
  const symbol = document.getElementById("symbol").value.trim().toUpperCase();
  const target = Number(document.getElementById("target").value);
  const msg = document.getElementById("message");

  if (!symbol || !Number.isFinite(target) || target <= 0) {
    msg.innerHTML = '<span class="red">Enter a valid symbol and target price.</span>';
    return;
  }

  const r = await fetch("/api/alerts", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ symbol, target })
  });

  const data = await r.json();

  if (!r.ok) {
    msg.innerHTML = '<span class="red">' + escapeHtml(data.error || "Failed") + '</span>';
    return;
  }

  msg.innerHTML = '<span class="green">Alert added successfully.</span>';
  document.getElementById("symbol").value = "";
  document.getElementById("target").value = "";
  await loadAlerts();
}

async function resetAlert(symbol) {
  await fetch("/api/alerts/" + symbol + "/reset", { method: "POST" });
  await loadAlerts();
}

async function deleteAlert(symbol) {
  await fetch("/api/alerts/" + symbol, { method: "DELETE" });
  await loadAlerts();
}

function escapeHtml(value) {
  return String(value)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}

loadAlerts();

let allSymbols = [];
let selectedSymbol = null;

async function loadSymbols() {
  try { 
    const response = await fetch('/api/symbols');
    //console.log('response : ',response)
    allSymbols = await response.json();

    console.log("Loaded Delta symbols:", allSymbols.length);

  } catch (error) {
    console.error("Unable to load symbols:", error);
  }
}

function searchSymbols() {
  const input = document.getElementById("symbol");
  const box = document.getElementById("symbolSuggestions");

  const query = input.value.trim().toUpperCase();

  selectedSymbol = null;

  if (!query) {
    box.innerHTML = "";
    return;
  }

  const matches = allSymbols
    .filter(item =>
      item.symbol.includes(query) ||
      item.underlying.toUpperCase().includes(query) ||
      item.description.toUpperCase().includes(query)
    )
    .slice(0, 15);

  if (!matches.length) {
    box.innerHTML =
      '<div class="suggestion">No Delta symbol found</div>';
    return;
  }

  box.innerHTML = matches.map((item) => {
    return (
      '<div class="suggestion" data-symbol="' +
        escapeHtml(item.symbol) +
      '">' +
  
        '<span class="suggestion-symbol">' +
          escapeHtml(item.symbol) +
        '</span>' +
  
        '<span class="suggestion-name">' +
          escapeHtml(item.description) +
        '</span>' +
  
      '</div>'
    );
  }).join("");
  
  box.querySelectorAll(".suggestion").forEach((element) => {
    element.addEventListener("click", function () {
      const symbol = this.getAttribute("data-symbol");
      selectSymbol(symbol);
    });
  });

}

function selectSymbol(symbol) {
  console.log('symbol : ', symbol)
  selectedSymbol = symbol;

  document.getElementById("symbol").value = symbol;

  document.getElementById("symbolSuggestions").innerHTML = "";

  getLivePrice(symbol);
}
loadSymbols();
async function getLivePrice(symbol) {

  try {

    const response = await fetch(
      '/api/price/' + encodeURIComponent(symbol)
    );

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.error || "Price unavailable");
    }

    

  } catch (error) {

    console.error("Price error:", error);

  }
} 

setInterval(loadAlerts, 2000);
</script>
</body>
</html>`);
});

// ---------------------------------------------------------
// API
// ---------------------------------------------------------

app.get("/api/alerts", (req, res) => {
  res.json([...alerts.values()]);
});

app.post("/api/alerts", async (req, res) => {
  try {
    const symbol = String(req.body.symbol || "").trim().toUpperCase();
    const target = Number(req.body.target);

    if (!symbol || !Number.isFinite(target) || target <= 0) {
      return res.status(400).json({ error: "Invalid symbol or target price." });
    }

    // Verify that the Delta product exists.
    const productResponse = await axios.get(
      `${DELTA_API}/v2/products/${encodeURIComponent(symbol)}`,
      { timeout: 10000, headers: { Accept: "application/json" } }
    );

    if (!productResponse.data?.success || !productResponse.data?.result) {
      return res.status(400).json({ error: `${symbol} was not found on Delta Exchange.` });
    }

    const tickerResponse = await axios.get(
      `${DELTA_API}/v2/tickers/${encodeURIComponent(symbol)}`,
      { timeout: 10000, headers: { Accept: "application/json" } }
    );

    const ticker = tickerResponse.data?.result;
    const currentPrice = getTickerPrice(ticker);

    if (!Number.isFinite(currentPrice)) {
      return res.status(400).json({ error: `Could not get current price for ${symbol}.` });
    }

    const direction = target < currentPrice ? "DOWN" : "UP";

    alerts.set(symbol, {
      symbol,
      target,
      price: currentPrice,
      direction,
      triggered: false,
      createdAt: new Date().toISOString(),
      triggeredAt: null
    });

    reconnectWebSocket();

    res.json(alerts.get(symbol));
  } catch (err) {
    console.error("Add alert error:", err.response?.data || err.message);
    res.status(400).json({
      error: `Unable to validate symbol. ${err.response?.data?.error?.message || err.message}`
    });
  }
});

app.post("/api/alerts/:symbol/reset", (req, res) => {
  const symbol = decodeURIComponent(req.params.symbol).toUpperCase();
  const alert = alerts.get(symbol);

  if (!alert) {
    return res.status(404).json({ error: "Alert not found." });
  }

  alert.triggered = false;
  alert.triggeredAt = null;

  // Re-read the current price and determine direction again.
  getCurrentPrice(symbol)
    .then(price => {
      if (Number.isFinite(price)) {
        alert.price = price;
        alert.direction = alert.target < price ? "DOWN" : "UP";
      }
      res.json(alert);
    })
    .catch(() => res.json(alert));
});

app.delete("/api/alerts/:symbol", (req, res) => {
  const symbol = decodeURIComponent(req.params.symbol).toUpperCase();
  alerts.delete(symbol);
  reconnectWebSocket();
  res.json({ success: true });
});

// ---------------------------------------------------------
// DELTA PRICE HELPERS
// ---------------------------------------------------------
function getTickerPrice(ticker) {
  if (!ticker) return NaN;

  const candidates = [
    ticker.close,
    ticker.last_price,
    ticker.last_traded_price,
    ticker.price,
    ticker.mark_price
  ];

  for (const value of candidates) {
    const n = Number(value);
    if (Number.isFinite(n) && n > 0) return n;
  }

  return NaN;
}

async function getCurrentPrice(symbol) {
  const r = await axios.get(
    `${DELTA_API}/v2/tickers/${encodeURIComponent(symbol)}`,
    { timeout: 10000, headers: { Accept: "application/json" } }
  );
  return getTickerPrice(r.data?.result);
}

// ---------------------------------------------------------
// TELEGRAM
// ---------------------------------------------------------
async function sendTelegram(message) {
  if (!TELEGRAM_BOT_TOKEN || !TELEGRAM_CHAT_ID) {
    console.error("Telegram credentials missing in .env");
    return false;
  }

  try {
    const url = `https://api.telegram.org/bot${TELEGRAM_BOT_TOKEN}/sendMessage`;

    await axios.post(url, {
      chat_id: TELEGRAM_CHAT_ID,
      text: message,
      parse_mode: "HTML",
      disable_web_page_preview: true
    });

    return true;
  } catch (err) {
    console.error("Telegram error:", err.response?.data || err.message);
    return false;
  }
}

async function sendTestTelegram() {
  return sendTelegram(
    "🔔 <b>Delta Price Alert Bot</b> \n\n Telegram connection is working. \n\n 📅 " 
    + new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" })
  );
}

// ---------------------------------------------------------
// ALERT ENGINE
// ---------------------------------------------------------
async function processPrice(symbol, price) {
  const alert = alerts.get(symbol);
  if (!alert || !Number.isFinite(price)) return;

  alert.price = price;

  if (alert.triggered) return;

  const hit =
    (alert.direction === "DOWN" && price <= alert.target) ||
    (alert.direction === "UP" && price >= alert.target);

  if (!hit) return;

  alert.triggered = true;
  alert.triggeredAt = new Date().toISOString();

  const arrow = alert.direction === "DOWN" ? "📉" : "📈";

  const message =
    `🚨 <b>DELTA PRICE ALERT</b>\n\n` +
    `${arrow} <b>${alert.symbol}</b>\n` +
    `🎯 Target: <b>${formatPrice(alert.target)}</b>\n` +
    `💰 Current: <b>${formatPrice(price)}</b>\n` +
    `📌 Direction: <b>${alert.direction === "DOWN" ? "PRICE REACHED / BELOW" : "PRICE REACHED / ABOVE"}</b>\n\n` +
    `⚡ <i>Check Delta Exchange now.</i>\n` +
    `🕒 ${new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" })}`;

  console.log(message.replace(/<[^>]*>/g, ""));
  await sendTelegram(message);
}

function formatPrice(n) {
  if (n >= 1000) return Number(n).toLocaleString("en-IN", { maximumFractionDigits: 2 });
  if (n >= 1) return Number(n).toFixed(4).replace(/0+$/, "").replace(/\.$/, "");
  return Number(n).toPrecision(8).replace(/0+$/, "").replace(/\.$/, "");
}

// ---------------------------------------------------------
// DELTA PUBLIC WEBSOCKET
// ---------------------------------------------------------
function reconnectWebSocket() {
  if (reconnectTimer) clearTimeout(reconnectTimer);

  if (ws) {
    try { ws.close(); } catch (_) {}
    ws = null;
  }

  if (alerts.size === 0) return;

  reconnectTimer = setTimeout(connectWebSocket, 250);
}

function connectWebSocket() {
  if (alerts.size === 0) return;

  const symbols = [...alerts.keys()];

  console.log("Connecting Delta WebSocket:", symbols.join(", "));

  ws = new WebSocket(DELTA_WS);

  ws.on("open", () => {
    console.log("Delta WebSocket connected.");

    ws.send(JSON.stringify({
      type: "subscribe",
      payload: {
        channels: [
          {
            name: "trades",
            symbols
          }
        ]
      }
    }));

    if (heartbeatTimer) clearInterval(heartbeatTimer);

    heartbeatTimer = setInterval(() => {
      if (ws && ws.readyState === WebSocket.OPEN) {
        ws.send(JSON.stringify({ type: "ping" }));
      }
    }, 30000);
  });

  ws.on("message", async raw => {
    try {
      const data = JSON.parse(raw.toString());

      if (data.type === "trades") {
        const symbol = data.sy;
        const price = Number(data.p);

        if (symbol && Number.isFinite(price)) {
          await processPrice(symbol, price);
        }
      }

      // Some deployments/feed versions can return heartbeat messages.
      if (data.type === "heartbeat") {
        // Feed is alive.
      }
    } catch (err) {
      console.error("WebSocket message error:", err.message);
    }
  });

  ws.on("error", err => {
    console.error("Delta WebSocket error:", err.message);
  });

  ws.on("close", () => {
    console.log("Delta WebSocket closed.");

    if (heartbeatTimer) {
      clearInterval(heartbeatTimer);
      heartbeatTimer = null;
    }

    if (alerts.size > 0) {
      reconnectTimer = setTimeout(connectWebSocket, 3000);
    }
  });
}

// ---------------------------------------------------------
// OPTIONAL TELEGRAM TEST ENDPOINT
// ---------------------------------------------------------
app.post("/api/test-telegram", async (req, res) => {
  const ok = await sendTestTelegram();
  res.json({ success: ok });
});


app.get("/api/symbols", async (req, res) => {
  try {
    const response = await axios.get(
      `${DELTA_API}/v2/products`,
      {
        params: {
          contract_types: "perpetual_futures",
          states: "live",
          page_size: 300
        },
        timeout: 10000,
        headers: {
          Accept: "application/json"
        }
      }
    );

    const products = response.data?.result || [];

    const symbols = products
      .filter(p => p.symbol)
      .map(p => ({
        symbol: p.symbol,
        description: p.description || "",
        underlying: p.underlying_asset_symbol || "",
        contractType: p.contract_type || ""
      }))
      .sort((a, b) => a.symbol.localeCompare(b.symbol));

    res.json(symbols);

  } catch (error) {
    console.error(
      "Symbol fetch error:",
      error.response?.data || error.message
    );

    res.status(500).json({
      error: "Unable to load Delta symbols"
    });
  }
});

app.get("/api/price/:symbol", async (req, res) => {

  try {

    const symbol = req.params.symbol.toUpperCase();

    const response = await axios.get(
      `${DELTA_API}/v2/tickers/${encodeURIComponent(symbol)}`,
      {
        timeout: 10000,
        headers: {
          Accept: "application/json"
        }
      }
    );

    const ticker = response.data?.result;

    const price = getTickerPrice(ticker);

    if (!Number.isFinite(price)) {
      return res.status(404).json({
        error: "Price unavailable"
      });
    }

    res.json({
      symbol,
      price
    });

  } catch (error) {

    res.status(404).json({
      error: "Symbol not found"
    });

  }
});


app.listen(PORT, () => {
  console.log(`\n🚀 Delta Price Alert running on http://localhost:${PORT}`);
  console.log(`📡 Delta WebSocket: ${DELTA_WS}`);
  console.log(`📲 Telegram configured: ${Boolean(TELEGRAM_BOT_TOKEN && TELEGRAM_CHAT_ID)}\n`);
});
