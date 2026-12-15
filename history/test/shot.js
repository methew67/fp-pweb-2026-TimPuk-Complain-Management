/**
 * Ambil tangkapan layar halaman ComplainTrack pada beberapa lebar layar
 * memakai Chrome DevTools Protocol (tanpa dependensi npm).
 *
 * Jalankan: node history/test/shot.js
 * Butuh Chrome sudah listening di --remote-debugging-port=9222
 */
const fs = require('fs');
const path = require('path');

const CDP = 'http://127.0.0.1:9222';
const BASE = 'http://127.0.0.1:8080';
const OUT = path.join(__dirname, 'shot');
const SIZES = [[360, 780], [768, 1024], [1366, 900]];

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function newTarget() {
  const res = await fetch(`${CDP}/json/new?about:blank`, { method: 'PUT' });
  return res.json();
}

function connect(url) {
  return new Promise((resolve, reject) => {
    const ws = new WebSocket(url);
    let id = 0;
    const pending = new Map();
    ws.addEventListener('message', (ev) => {
      const msg = JSON.parse(ev.data);
      if (msg.id && pending.has(msg.id)) {
        const { resolve: res, reject: rej } = pending.get(msg.id);
        pending.delete(msg.id);
        msg.error ? rej(new Error(JSON.stringify(msg.error))) : res(msg.result);
      }
    });
    ws.addEventListener('error', reject);
    ws.addEventListener('open', () => {
      resolve({
        send(method, params = {}) {
          const msgId = ++id;
          ws.send(JSON.stringify({ id: msgId, method, params }));
          return new Promise((res, rej) => pending.set(msgId, { resolve: res, reject: rej }));
        },
        close: () => ws.close(),
      });
    });
  });
}

(async () => {
  fs.mkdirSync(OUT, { recursive: true });
  const target = await newTarget();
  const cdp = await connect(target.webSocketDebuggerUrl);

  await cdp.send('Page.enable');
  await cdp.send('Runtime.enable');

  async function setSize(w, h) {
    await cdp.send('Emulation.setDeviceMetricsOverride', {
      width: w, height: h, deviceScaleFactor: 1, mobile: w < 768,
    });
  }

  async function goto(url, wait = 1200) {
    await cdp.send('Page.navigate', { url });
    await sleep(wait);
  }

  async function shot(name) {
    const { data } = await cdp.send('Page.captureScreenshot', { format: 'png', captureBeyondViewport: false });
    const file = path.join(OUT, `${name}.png`);
    fs.writeFileSync(file, Buffer.from(data, 'base64'));
    console.log('  ->', path.relative(process.cwd(), file));
  }

  // Login sebagai admin lewat form.
  await goto(`${BASE}/modules/auth/login.php`);
  await cdp.send('Runtime.evaluate', {
    expression: `
      document.getElementById('username').value = 'admin';
      document.getElementById('password').value = 'Admin#2026';
      document.getElementById('form-login').submit();
    `,
  });
  await sleep(1800);

  const halaman = [
    ['landing', `${BASE}/index.php`, false],
    ['cek-status', `${BASE}/modules/publik/cek-status.php`, false],
    ['login', `${BASE}/modules/auth/login.php`, false],
    ['register', `${BASE}/modules/auth/register.php`, false],
    ['dashboard-admin', `${BASE}/modules/dashboard/index.php`, true],
    ['daftar-pengaduan', `${BASE}/modules/pengaduan/index.php`, true],
    ['detail-pengaduan', `${BASE}/modules/pengaduan/detail.php?id=1`, true],
    ['form-pengaduan', `${BASE}/modules/pengaduan/tambah.php`, true],
    ['kategori', `${BASE}/modules/kategori/index.php`, true],
    ['users', `${BASE}/modules/users/index.php`, true],
    ['profil', `${BASE}/modules/profil/index.php`, true],
    ['error-404', `${BASE}/modules/pengaduan/detail.php?id=99999`, true],
  ];

  for (const [nama, url, butuhLogin] of halaman) {
    if (butuhLogin) {
      // Pastikan sesi masih hidup (logout tidak dilakukan antar halaman).
    }
    for (const [w, h] of SIZES) {
      await setSize(w, h);
      await goto(url, 1500);
      await shot(`${nama}-${w}`);
    }
  }

  cdp.close();
  console.log('selesai');
  process.exit(0);
})().catch((e) => {
  console.error('GAGAL:', e.message);
  process.exit(1);
});
