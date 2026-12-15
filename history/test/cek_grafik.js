const CDP = 'http://127.0.0.1:9222';
const BASE = 'http://127.0.0.1:8080';
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function newTarget() {
  const res = await fetch(`${CDP}/json/new?about:blank`, { method: 'PUT' });
  return res.json();
}
function connect(url) {
  return new Promise((resolve, reject) => {
    const ws = new WebSocket(url);
    let id = 0; const pending = new Map();
    ws.addEventListener('message', (ev) => {
      const m = JSON.parse(ev.data);
      if (m.id && pending.has(m.id)) {
        const p = pending.get(m.id); pending.delete(m.id);
        m.error ? p.reject(new Error(JSON.stringify(m.error))) : p.resolve(m.result);
      }
    });
    ws.addEventListener('error', reject);
    ws.addEventListener('open', () => resolve({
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
  const t = await newTarget();
  const cdp = await connect(t.webSocketDebuggerUrl);
  await cdp.send('Page.enable'); await cdp.send('Runtime.enable');
  const evalJs = async (expr) => {
    const r = await cdp.send('Runtime.evaluate', { expression: expr, returnByValue: true });
    return r.result && r.result.value;
  };
  await cdp.send('Emulation.setDeviceMetricsOverride', { width: 1366, height: 900, deviceScaleFactor: 1, mobile: false });
  await cdp.send('Page.navigate', { url: `${BASE}/modules/auth/login.php` });
  await sleep(1500);
  await evalJs(`document.getElementById('username').value='admin';document.getElementById('password').value='Admin#2026';document.getElementById('form-login').submit();`);
  await sleep(2500);
  await cdp.send('Page.navigate', { url: `${BASE}/modules/dashboard/index.php` });
  await sleep(4000);
  console.log('Chart defined   :', await evalJs(`typeof Chart`));
  console.log('canvas kategori :', await evalJs(`(()=>{const c=document.getElementById('chart-kategori');return c?c.width+'x'+c.height:'tidak ada'})()`));
  console.log('canvas bulan    :', await evalJs(`(()=>{const c=document.getElementById('chart-bulan');return c?c.width+'x'+c.height:'tidak ada'})()`));
  console.log('data kategori   :', await evalJs(`(()=>{const c=document.getElementById('chart-kategori');if(!c)return '-';const x=c.getContext('2d').getImageData(0,0,c.width,c.height).data;let n=0;for(let i=3;i<x.length;i+=4){if(x[i]>0)n++}return n+' piksel non-transparan'})()`));
  console.log('data bulan      :', await evalJs(`(()=>{const c=document.getElementById('chart-bulan');if(!c)return '-';const x=c.getContext('2d').getImageData(0,0,c.width,c.height).data;let n=0;for(let i=3;i<x.length;i+=4){if(x[i]>0)n++}return n+' piksel non-transparan'})()`));
  console.log('error konsol    :', await evalJs(`window.__err||'-'`));
  cdp.close(); process.exit(0);
})().catch(e => { console.error(e); process.exit(1); });
