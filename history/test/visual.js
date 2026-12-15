/**
 * Uji visual ComplainTrack (Prioritas 5).
 *
 * Menangkap tangkapan layar pada lebar mobile / tablet / desktop sekaligus
 * memeriksa: overflow horizontal, keberadaan elemen penting, error JavaScript,
 * sumber daya gagal dimuat, dan apakah grafik dashboard benar-benar ter-render.
 *
 * Jalankan: node history/test/visual.js
 * Butuh Chrome listening di --remote-debugging-port=9222
 */
const fs = require('fs');
const path = require('path');
const { execFileSync } = require('child_process');

const CDP = 'http://127.0.0.1:9222';
const BASE = 'http://127.0.0.1:8080';
const OUT = path.join(__dirname, 'shot');
const MYSQL = 'C:/xampp/mysql/bin/mysql.exe';
const SIZES = [
  ['mobile', 360, 780],
  ['tablet', 768, 1024],
  ['desktop', 1366, 900],
];

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
let pass = 0;
let fail = 0;
const ok = (m) => { console.log('PASS | ' + m); pass++; };
const bad = (m) => { console.log('FAIL | ' + m); fail++; };

function sql(query) {
  try {
    return execFileSync(MYSQL, ['-u', 'root', '-h', '127.0.0.1', '-P', '3306', 'complaintrack', '-N', '-B', '-e', query], {
      encoding: 'utf8',
    }).trim();
  } catch (e) {
    return '';
  }
}

async function newTarget() {
  const res = await fetch(`${CDP}/json/new?about:blank`, { method: 'PUT' });
  return res.json();
}

function connect(url) {
  return new Promise((resolve, reject) => {
    const ws = new WebSocket(url);
    let id = 0;
    const pending = new Map();
    const handlers = new Map();
    ws.addEventListener('message', (ev) => {
      const msg = JSON.parse(ev.data);
      if (msg.id && pending.has(msg.id)) {
        const p = pending.get(msg.id);
        pending.delete(msg.id);
        msg.error ? p.reject(new Error(JSON.stringify(msg.error))) : p.resolve(msg.result);
        return;
      }
      const hs = handlers.get(msg.method);
      if (hs) hs.forEach((h) => h(msg.params));
    });
    ws.addEventListener('error', reject);
    ws.addEventListener('open', () => resolve({
      on(method, cb) {
        if (!handlers.has(method)) handlers.set(method, []);
        handlers.get(method).push(cb);
      },
      send(method, params = {}) {
        const msgId = ++id;
        ws.send(JSON.stringify({ id: msgId, method, params }));
        return new Promise((res, rej) => pending.set(msgId, { resolve: res, reject: rej }));
      },
      close: () => ws.close(),
    }));
  });
}

(async () => {
  fs.mkdirSync(OUT, { recursive: true });
  const target = await newTarget();
  const cdp = await connect(target.webSocketDebuggerUrl);

  await cdp.send('Page.enable');
  await cdp.send('Runtime.enable');
  await cdp.send('Network.enable');

  // Galat JavaScript (exception) dan sumber daya gagal dimuat dikumpulkan
  // per navigasi. Status dokumen utama sendiri diperiksa terpisah lewat HTTP.
  let jsErrors = [];
  let assetErrors = [];
  cdp.on('Runtime.exceptionThrown', (p) => {
    jsErrors.push(p.exceptionDetails?.exception?.description || p.exceptionDetails?.text || 'exception');
  });
  cdp.on('Network.responseReceived', (p) => {
    if (p.type !== 'Document' && p.response.status >= 400) {
      assetErrors.push(`${p.response.status} ${p.response.url}`);
    }
  });

  const evalJs = async (expression) => {
    const r = await cdp.send('Runtime.evaluate', { expression, returnByValue: true, awaitPromise: true });
    if (r.exceptionDetails) return undefined;
    return r.result?.value;
  };

  const setSize = (w, h) =>
    cdp.send('Emulation.setDeviceMetricsOverride', { width: w, height: h, deviceScaleFactor: 1, mobile: w < 768 });

  const goto = async (url, wait = 1700) => {
    jsErrors = [];
    assetErrors = [];
    await cdp.send('Page.navigate', { url });
    await sleep(wait);
  };

  const shot = async (name) => {
    const { data } = await cdp.send('Page.captureScreenshot', { format: 'png', captureBeyondViewport: false });
    fs.writeFileSync(path.join(OUT, `${name}.png`), Buffer.from(data, 'base64'));
  };

  const loginAs = async (username, password) => {
    await goto(`${BASE}/modules/auth/logout.php`, 1200);
    await goto(`${BASE}/modules/auth/login.php`, 1300);
    await evalJs(`
      const u = document.getElementById('username'), p = document.getElementById('password');
      if (u && p) { u.value = ${JSON.stringify(username)}; p.value = ${JSON.stringify(password)};
        document.getElementById('form-login').submit(); }
    `);
    await sleep(2000);
    return evalJs(`location.pathname`);
  };

  // Periksa satu halaman pada semua lebar layar.
  const periksa = async (h) => {
    for (const [label, w, hh] of SIZES) {
      await setSize(w, hh);
      await goto(h.url, 1800);
      await shot(`${h.nama}-${label}`);

      const overflow = await evalJs(`document.documentElement.scrollWidth - document.documentElement.clientWidth`);
      overflow <= 2
        ? ok(`${h.nama} (${label}) tidak ada overflow horizontal`)
        : bad(`${h.nama} (${label}) overflow horizontal ${overflow}px`);

      for (const sel of h.wajib) {
        const ada = await evalJs(`!!document.querySelector(${JSON.stringify(sel)})`);
        ada ? ok(`${h.nama} (${label}) elemen ${sel} ada`) : bad(`${h.nama} (${label}) elemen ${sel} hilang`);
      }

      const panjang = await evalJs(`document.body.innerText.trim().length`);
      panjang > 80
        ? ok(`${h.nama} (${label}) punya isi teks (${panjang} karakter)`)
        : bad(`${h.nama} (${label}) halaman nyaris kosong`);

      if (h.teks) {
        const cocok = await evalJs(`${String(h.teks)}.test(document.body.innerText)`);
        cocok ? ok(`${h.nama} (${label}) menampilkan teks yang diharapkan`) : bad(`${h.nama} (${label}) teks yang diharapkan tidak ada`);
      }

      jsErrors.length === 0
        ? ok(`${h.nama} (${label}) tidak ada exception JavaScript`)
        : bad(`${h.nama} (${label}) exception JavaScript: ${jsErrors.slice(0, 2).join(' | ')}`);

      assetErrors.length === 0
        ? ok(`${h.nama} (${label}) semua sumber daya termuat`)
        : bad(`${h.nama} (${label}) sumber daya gagal: ${assetErrors.slice(0, 3).join(' | ')}`);

      if (h.grafik) {
        const piksel = await evalJs(`(() => {
          const out = [];
          for (const id of ['chart-kategori','chart-bulan']) {
            const c = document.getElementById(id);
            if (!c) { out.push(id + ':tidak-ada'); continue; }
            const d = c.getContext('2d').getImageData(0,0,c.width,c.height).data;
            let n = 0;
            for (let i = 3; i < d.length; i += 4) if (d[i] > 0) n++;
            out.push(id + ':' + n);
          }
          return out.join(' ');
        })()`);
        const adaAngka = /chart-kategori:[1-9]/.test(piksel || '') && /chart-bulan:[1-9]/.test(piksel || '');
        adaAngka ? ok(`${h.nama} (${label}) grafik ter-render (${piksel})`) : bad(`${h.nama} (${label}) grafik tidak ter-render (${piksel})`);
      }
    }
  };

  // ---- Tahap 1: halaman publik (belum login) ----
  await goto(`${BASE}/modules/auth/logout.php`, 1200);
  await periksa({ nama: 'landing', url: `${BASE}/index.php`, wajib: ['#main-content'] });
  await periksa({ nama: 'cek-status', url: `${BASE}/modules/publik/cek-status.php`, wajib: ['#main-content'] });
  await periksa({ nama: 'login', url: `${BASE}/modules/auth/login.php`, wajib: ['#username', '#password', '#form-login'] });
  await periksa({ nama: 'register', url: `${BASE}/modules/auth/register.php`, wajib: ['#main-content', 'form'] });

  // ---- Tahap 2: admin ----
  const setelahLogin = await loginAs('admin', 'Admin#2026');
  setelahLogin && String(setelahLogin).includes('dashboard')
    ? ok('login admin berhasil, halaman dashboard terbuka')
    : bad(`login admin gagal (di ${setelahLogin})`);

  await periksa({
    nama: 'dashboard-admin', url: `${BASE}/modules/dashboard/index.php`,
    wajib: ['#main-content', '#application-nav', '.topbar', '#chart-kategori', '#chart-bulan'], grafik: true,
  });
  await periksa({
    nama: 'daftar-pengaduan', url: `${BASE}/modules/pengaduan/index.php`,
    wajib: ['#main-content', '#application-nav', '.topbar', '.hd-ticket-subject'],
  });
  await periksa({ nama: 'detail-pengaduan', url: `${BASE}/modules/pengaduan/detail.php?id=1`, wajib: ['#main-content', '#application-nav'] });
  await periksa({ nama: 'kategori', url: `${BASE}/modules/kategori/index.php`, wajib: ['#main-content', '#application-nav'] });
  await periksa({ nama: 'pelapor', url: `${BASE}/modules/pelapor/index.php`, wajib: ['#main-content', '#application-nav'] });
  await periksa({ nama: 'users', url: `${BASE}/modules/users/index.php`, wajib: ['#main-content', '#application-nav'] });
  await periksa({ nama: 'profil', url: `${BASE}/modules/profil/index.php`, wajib: ['#main-content', '#application-nav'] });

  // Halaman 404 hanya bisa tampil setelah login (detail.php mewajibkan sesi).
  await periksa({
    nama: 'error-404', url: `${BASE}/modules/pengaduan/detail.php?id=99999`,
    wajib: ['#main-content'], teks: /Error 404/,
  });

  // ---- Tahap 3: pelapor (hanya modul miliknya) ----
  await loginAs('pelapor1', 'Pelapor#2026');
  await periksa({
    nama: 'form-pengaduan', url: `${BASE}/modules/pengaduan/tambah.php`,
    wajib: ['#main-content', '#application-nav', 'form', '#judul_pengaduan'],
  });
  await periksa({
    nama: 'daftar-pengaduan-pelapor', url: `${BASE}/modules/pengaduan/index.php`,
    wajib: ['#main-content', '#application-nav', '.hd-ticket-subject'],
  });

  // ---- Tahap 4: pagination (perlu >10 baris, dipakai baris sementara) ----
  await loginAs('admin', 'Admin#2026');
  const idPelapor = sql("SELECT id_pelapor FROM pelapor WHERE id_user=(SELECT id_user FROM users WHERE username='pelapor1') LIMIT 1");
  const idKategori = sql('SELECT id_kategori FROM kategori LIMIT 1');
  for (let i = 1; i <= 12; i++) {
    sql(`INSERT INTO pengaduan (kode_pengaduan, id_pelapor, id_kategori, jenis_laporan, judul_pengaduan, isi_pengaduan, lokasi, tanggal_pengaduan, prioritas, status) VALUES ('CT-2099-${i}', ${idPelapor}, ${idKategori}, 'Pengaduan', 'Uji Pagination Visual ${i}', 'Pengaduan sementara untuk uji visual pagination.', 'Uji', '2026-12-15', 'Sedang', 'Menunggu')`);
  }
  try {
    for (const [label, w, hh] of SIZES) {
      await setSize(w, hh);
      await goto(`${BASE}/modules/pengaduan/index.php`, 1800);
      await shot(`pagination-${label}`);
      const adaLink = await evalJs(`!!document.querySelector('a[href*="page=2"]')`);
      adaLink ? ok(`pagination (${label}) link halaman 2 tampil`) : bad(`pagination (${label}) link halaman 2 tidak tampil`);
      const overflow = await evalJs(`document.documentElement.scrollWidth - document.documentElement.clientWidth`);
      overflow <= 2 ? ok(`pagination (${label}) tidak ada overflow horizontal`) : bad(`pagination (${label}) overflow ${overflow}px`);
    }
  } finally {
    sql("DELETE FROM pengaduan WHERE kode_pengaduan LIKE 'CT-2099-%'");
  }

  // ---- Tahap 5: halaman 403 (petugas membuka modul pengguna) ----
  await loginAs('petugas1', 'Petugas#2026');
  for (const [label, w, hh] of SIZES) {
    await setSize(w, hh);
    await goto(`${BASE}/modules/users/index.php`, 1600);
    await shot(`error-403-${label}`);
    const isi = await evalJs(`document.body.innerText`);
    /403|terlarang|akses ditolak/i.test(isi || '')
      ? ok(`halaman 403 (${label}) menampilkan pesan yang sesuai`)
      : bad(`halaman 403 (${label}) pesan tidak sesuai`);
    const overflow = await evalJs(`document.documentElement.scrollWidth - document.documentElement.clientWidth`);
    overflow <= 2 ? ok(`halaman 403 (${label}) tidak ada overflow horizontal`) : bad(`halaman 403 (${label}) overflow ${overflow}px`);
  }

  // ---- Tahap 6: modal konfirmasi hapus (judul, hierarki heading, tampilan) ----
  await loginAs('admin', 'Admin#2026');
  for (const [label, w, hh] of SIZES) {
    await setSize(w, hh);
    await goto(`${BASE}/modules/pengaduan/index.php`, 1800);
    await shot(`modal-tertutup-${label}`);

    const adaTrigger = await evalJs(`!!document.querySelector('[data-bs-target="#modalHapusPengaduan"]')`);
    adaTrigger ? ok(`modal hapus (${label}) tombol pemicu ada`) : bad(`modal hapus (${label}) tombol pemicu hilang`);

    await evalJs(`document.querySelector('[data-bs-target="#modalHapusPengaduan"]').click()`);
    await sleep(1200);
    await shot(`modal-terbuka-${label}`);

    const tampil = await evalJs(`(() => {
      const m = document.getElementById('modalHapusPengaduan');
      if (!m) return 'tidak-ada';
      return m.classList.contains('show') ? 'terbuka' : 'tertutup';
    })()`);
    tampil === 'terbuka' ? ok(`modal hapus (${label}) berhasil dibuka`) : bad(`modal hapus (${label}) gagal dibuka (${tampil})`);

    // Hierarki heading: judul modal harus h2 (tidak melompati level di bawah h1).
    const tagJudul = await evalJs(`(() => {
      const h = document.querySelector('#modalHapusPengaduan .modal-title');
      return h ? h.tagName : 'tidak-ada';
    })()`);
    tagJudul === 'H2' ? ok(`modal hapus (${label}) judul memakai h2`) : bad(`modal hapus (${label}) judul memakai ${tagJudul}`);

    // Dialog harus punya nama yang bisa dibacakan pembaca layar.
    const namaDialog = await evalJs(`(() => {
      const d = document.getElementById('modalHapusPengaduan');
      const l = d && d.getAttribute('aria-labelledby');
      return l ? (document.getElementById(l)?.textContent.trim() || 'id-tidak-ada') : 'tanpa-aria-labelledby';
    })()`);
    namaDialog && namaDialog !== 'tanpa-aria-labelledby' && namaDialog !== 'id-tidak-ada'
      ? ok(`modal hapus (${label}) punya nama aksesibel ("${namaDialog}")`)
      : bad(`modal hapus (${label}) nama aksesibel tidak tersedia (${namaDialog})`);

    // Judul harus benar-benar terbaca dan tidak terpotong.
    const judulTerlihat = await evalJs(`(() => {
      const h = document.querySelector('#modalHapusPengaduan .modal-title');
      if (!h) return false;
      const r = h.getBoundingClientRect();
      return r.width > 0 && r.height > 0 && h.textContent.trim().length > 0;
    })()`);
    judulTerlihat ? ok(`modal hapus (${label}) judul tampil`) : bad(`modal hapus (${label}) judul tidak tampil`);

    const overflow = await evalJs(`document.documentElement.scrollWidth - document.documentElement.clientWidth`);
    overflow <= 2 ? ok(`modal hapus (${label}) tidak ada overflow horizontal`) : bad(`modal hapus (${label}) overflow ${overflow}px`);

    jsErrors.length === 0
      ? ok(`modal hapus (${label}) tidak ada exception JavaScript`)
      : bad(`modal hapus (${label}) exception JavaScript: ${jsErrors.slice(0, 2).join(' | ')}`);

    await evalJs(`(() => {
      const m = document.getElementById('modalHapusPengaduan');
      if (m && window.bootstrap) bootstrap.Modal.getOrCreateInstance(m).hide();
    })()`);
    await sleep(600);
  }

  cdp.close();
  console.log('\n=== RINGKASAN VISUAL ===');
  console.log(`PASS: ${pass}   FAIL: ${fail}`);
  process.exit(fail === 0 ? 0 : 1);
})().catch((e) => {
  console.error('GAGAL:', e.message);
  process.exit(1);
});
