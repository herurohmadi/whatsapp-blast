require('dotenv').config();

const fs = require('fs');
const express = require('express');
const QRCode = require('qrcode');
const { Client, LocalAuth } = require('whatsapp-web.js');

const PORT = process.env.PORT || 3000;
const HOST = process.env.HOST || '127.0.0.1';
const API_KEY = process.env.API_KEY;

if (!API_KEY || API_KEY.startsWith('ganti-')) {
  console.error('API_KEY belum diisi di file .env. Ubah dulu lalu jalankan ulang.');
  process.exit(1);
}

// ---------- State WhatsApp ----------
let client = null;
let starting = false;
let watchdog = null;
let restartTimer = null;

let state = {
  status: 'starting', // starting | qr | authenticating | ready | disconnected | error
  qr: null,
  number: null,
  name: null,
  error: null,
  since: Date.now(),
};

function setState(patch) {
  state = { ...state, ...patch, since: Date.now() };
}

function resetState(status, error = null) {
  state = { status, qr: null, number: null, name: null, error, since: Date.now() };
}

function clearTimers() {
  if (watchdog) { clearTimeout(watchdog); watchdog = null; }
  if (restartTimer) { clearTimeout(restartTimer); restartTimer = null; }
}

function armWatchdog(ms, reason) {
  if (watchdog) clearTimeout(watchdog);
  watchdog = setTimeout(async () => {
    if (state.status === 'ready') return;
    console.warn('[WA] Watchdog:', reason, '- mulai ulang...');
    starting = false; // izinkan start ulang
    resetState('starting', reason);
    await safeDestroy();
    scheduleStart(2000);
  }, ms);
}

function scheduleStart(delay = 3000) {
  if (restartTimer) clearTimeout(restartTimer);
  restartTimer = setTimeout(() => {
    restartTimer = null;
    startClient().catch((e) => console.error('[WA] startClient error:', e));
  }, delay);
}

function resolveBrowser() {
  if (process.env.PUPPETEER_EXECUTABLE_PATH) {
    const p = process.env.PUPPETEER_EXECUTABLE_PATH;
    if (fs.existsSync(p)) return p;
    console.warn('[WA] PUPPETEER_EXECUTABLE_PATH tidak ditemukan:', p);
  }
  if (process.platform !== 'win32') return undefined;

  const candidates = [
    process.env.PROGRAMFILES && `${process.env.PROGRAMFILES}\\Google\\Chrome\\Application\\chrome.exe`,
    process.env['PROGRAMFILES(X86)'] && `${process.env['PROGRAMFILES(X86)']}\\Google\\Chrome\\Application\\chrome.exe`,
    process.env.LOCALAPPDATA && `${process.env.LOCALAPPDATA}\\Google\\Chrome\\Application\\chrome.exe`,
    process.env.PROGRAMFILES && `${process.env.PROGRAMFILES}\\Microsoft\\Edge\\Application\\msedge.exe`,
    process.env['PROGRAMFILES(X86)'] && `${process.env['PROGRAMFILES(X86)']}\\Microsoft\\Edge\\Application\\msedge.exe`,
  ].filter(Boolean);

  return candidates.find((p) => fs.existsSync(p));
}

async function startClient() {
  if (starting) return;
  starting = true;
  clearTimers();
  resetState('starting');

  try {
    await safeDestroy();

    const puppeteer = {
      headless: process.env.HEADLESS !== 'false',
      args: [
        '--no-sandbox',
        '--disable-setuid-sandbox',
        '--disable-gpu',
        '--disable-dev-shm-usage',
        '--no-first-run',
        '--no-default-browser-check',
        '--disable-extensions',
      ],
    };
    const executablePath = resolveBrowser();
    if (executablePath) {
      puppeteer.executablePath = executablePath;
      console.log('[WA] Pakai browser:', executablePath);
    } else {
      console.log('[WA] Pakai Chromium bawaan Puppeteer.');
    }

    const options = {
      authStrategy: new LocalAuth({ clientId: 'wa-blast', dataPath: './.wwebjs_auth' }),
      puppeteer,
      qrMaxRetries: 5,
      // Hindari hang saat loading WhatsApp Web
      // gunakan cache versi web bawaan whatsapp-web.js (lebih stabil)
    };

    // Opsional: paksa versi WhatsApp Web tertentu lewat WA_WEB_VERSION di .env
    if (process.env.WA_WEB_VERSION) {
      options.webVersionCache = {
        type: 'remote',
        remotePath: `https://raw.githubusercontent.com/wppconnect-team/wa-version/main/html/${process.env.WA_WEB_VERSION}.html`,
      };
      console.log('[WA] Pakai WA Web version:', process.env.WA_WEB_VERSION);
    }

    client = new Client(options);

    client.on('qr', async (qr) => {
      try {
        state.qr = await QRCode.toDataURL(qr, { width: 300 });
        state.status = 'qr';
        state.error = null;
        state.since = Date.now();
        console.log('[WA] QR siap, silakan scan.');
        armWatchdog(120000, 'QR tidak discan terlalu lama');
      } catch (e) {
        console.error('[WA] Gagal membuat QR:', e.message);
      }
    });

    client.on('authenticated', () => {
      setState({ status: 'authenticating', qr: null, error: null });
      console.log('[WA] Terautentikasi, menunggu siap...');
      // Jika setelah autentikasi tidak kunjung ready, restart otomatis
      armWatchdog(180000, 'Stuck saat autentikasi/loading (tidak kunjung ready)');
    });

    client.on('loading_screen', (percent, message) => {
      console.log(`[WA] Loading ${percent}% - ${message || ''}`);
      // tetap di authenticating, tapi perpanjang watchdog selama masih ada progres
      if (state.status !== 'ready') {
        setState({ status: 'authenticating', qr: null, error: null });
        armWatchdog(180000, 'Stuck saat loading WhatsApp Web');
      }
    });

    client.on('change_state', (s) => {
      console.log('[WA] State:', s);
      if (s === 'CONFLICT' || s === 'UNLAUNCHED') {
        // biarkan, biasanya pulih sendiri; watchdog akan menangani jika macet
      }
    });

    client.on('ready', () => {
      clearTimers();
      starting = false;
      const info = client && client.info ? client.info : {};
      resetState('ready');
      state.number = info.wid?.user || null;
      state.name = info.pushname || null;
      console.log('[WA] Siap. Nomor:', state.number || '-');
    });

    client.on('auth_failure', async (msg) => {
      console.error('[WA] Autentikasi gagal:', msg);
      starting = false;
      resetState('error', 'Autentikasi gagal: ' + msg);
      await safeDestroy();
      scheduleStart(8000);
    });

    client.on('disconnected', async (reason) => {
      console.log('[WA] Terputus:', reason);
      const wasLoggedOut = String(reason).toUpperCase().includes('LOGOUT');
      starting = false;
      resetState('disconnected', 'Terputus: ' + reason);
      await safeDestroy();
      // Jika logout, mulai ulang agar QR baru muncul
      scheduleStart(wasLoggedOut ? 2000 : 5000);
    });

    // Watchdog untuk fase awal (sebelum QR/ready)
    armWatchdog(180000, 'Gateway tidak kunjung siap (timeout mulai)');

    await client.initialize();
    // initialize() bisa resolve setelah ready; pastikan flag tidak terkunci.
    starting = false;
  } catch (err) {
    const msg = String((err && err.message) || err);
    console.error('[WA] Gagal start:', msg);
    starting = false;
    resetState('error', msg);
    await safeDestroy();
    scheduleStart(10000);
  }
}

async function safeDestroy() {
  const c = client;
  client = null;
  try {
    if (c) {
      c.removeAllListeners();
      await c.destroy();
    }
  } catch (e) {
    /* abaikan */
  }
}
// ---------- Web server ----------
const app = express();
app.use(express.json());
app.use(express.static('public'));

function auth(req, res, next) {
  const key = req.get('x-api-key');
  if (key !== API_KEY) {
    return res.status(401).json({ success: false, message: 'API key salah.' });
  }
  next();
}

app.get('/status', auth, (req, res) => {
  res.json({
    success: true,
    ...state,
    uptimeSec: Math.floor(process.uptime()),
    ageSec: Math.floor((Date.now() - state.since) / 1000),
  });
});

app.post('/send', auth, async (req, res) => {
  const { phone, message } = req.body || {};
  const number = String(phone || '').replace(/\D/g, '');

  if (!number || !message) {
    return res.status(422).json({ success: false, message: 'phone dan message wajib diisi.' });
  }
  if (state.status !== 'ready' || !client) {
    return res.status(503).json({ success: false, message: 'WhatsApp belum terhubung (status: ' + state.status + ').' });
  }

  try {
    const numberId = await client.getNumberId(number);
    if (!numberId) {
      return res.status(404).json({ success: false, message: 'Nomor tidak terdaftar di WhatsApp.' });
    }
    const sent = await client.sendMessage(numberId._serialized, String(message), { sendSeen: false });
    res.json({ success: true, id: sent.id?._serialized || null });
  } catch (err) {
    const msg = String((err && err.message) || err);
    console.error('[WA] Gagal kirim:', msg);

    if (/detached Frame|Target closed|Session closed|Protocol error|Execution context was destroyed/i.test(msg)) {
      resetState('starting', 'Browser WhatsApp terputus, memulai ulang...');
      await safeDestroy();
      scheduleStart(2000);
      return res.status(503).json({
        success: false,
        message: 'Browser WhatsApp sedang dimulai ulang, coba lagi 30-60 detik.',
      });
    }

    res.status(500).json({ success: false, message: msg });
  }
});

app.post('/logout', auth, async (req, res) => {
  try {
    if (client && state.status === 'ready') await client.logout();
  } catch (e) {
    /* abaikan */
  }
  starting = false;
  clearTimers();
  await safeDestroy();
  scheduleStart(1500);
  res.json({ success: true, message: 'Logout berhasil, QR baru akan muncul sebentar lagi.' });
});

app.post('/restart', auth, async (req, res) => {
  starting = false;
  clearTimers();
  resetState('starting', 'Dimulai ulang manual...');
  await safeDestroy();
  scheduleStart(500);
  res.json({ success: true, message: 'Gateway dimulai ulang.' });
});

// Hapus sesi lokal (untuk kasus sesi rusak/stuck). Akan minta scan QR ulang.
app.post('/reset-session', auth, async (req, res) => {
  starting = false;
  clearTimers();
  await safeDestroy();
  try {
    fs.rmSync('./.wwebjs_auth', { recursive: true, force: true });
    fs.rmSync('./.wwebjs_cache', { recursive: true, force: true });
  } catch (e) {
    console.error('[WA] Gagal hapus sesi:', e.message);
  }
  resetState('starting', 'Sesi direset, menyiapkan QR baru...');
  scheduleStart(1000);
  res.json({ success: true, message: 'Sesi direset. QR baru akan muncul, silakan scan ulang.' });
});

const server = app.listen(PORT, HOST, () => {
  console.log(`Gateway jalan di http://${HOST}:${PORT} (kirim API key lewat header x-api-key)`);
  startClient().catch((e) => console.error('[WA] start error:', e));
});

server.on('error', (err) => {
  if (err && err.code === 'EADDRINUSE') {
    console.error(`[WA] Port ${PORT} sudah dipakai. Tutup proses gateway lain atau ganti PORT di .env.`);
    process.exit(1);
  }
  console.error('[WA] Server error:', err);
});

process.on('unhandledRejection', (reason) => {
  console.error('[WA] Unhandled rejection:', reason);
});
process.on('uncaughtException', (err) => {
  console.error('[WA] Uncaught exception:', err);
});




