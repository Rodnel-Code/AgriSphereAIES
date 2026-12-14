// Shared DOM and API helpers for all pages.
const $ = (s, p = document) => p.querySelector(s),
  all = (s, p = document) => [...p.querySelectorAll(s)];
const root = $('#root'),
  modal = $('#modal'),
  progress = $('#progress'),
  notice = $('#notice'),
  ss = sessionStorage;
const el = (tag, text = '', cls = '') => {
  const n = document.createElement(tag);
  n.textContent = text;
  n.className = cls;
  return n;
};
const label = (s) =>
  String(s ?? '—')
    .replaceAll('_', ' ')
    .replace(/^./, (c) => c.toUpperCase());
const text = (s, t, p = root) => {
  const n = $(s, p);
  if (n) n.textContent = t;
};
const show = (s, b) => {
  if ($(s)) $(s).hidden = !b;
};
let me = <?= json_encode($profile ?? null, JSON_HEX_TAG | JSON_THROW_ON_ERROR) ?>,
  screen,
  cache = {},
  stats,
  tab,
  branch = new URLSearchParams(location.search).get('branch') || ss.branch || '',
  busy = false,
  timer,
  toastTimer;
const can = (roles) => roles.split(' ').some((r) => me?.permissions.includes(r));
const arr = (n) => cache[n] || [],
  find = (n, id) => arr(n).find((x) => x.id == id) || {},
  name = (n, id) => find(n, id).name || find(n, id).code || id || '—';
function notify(msg, bad = false) {
  clearTimeout(toastTimer);
  if (modal.open) {
    let p = $('.error', modal) || el('p', '', 'error');
    p.textContent = msg;
    modal.append(p);
    return;
  }
  notice.className = bad ? 'error' : '';
  notice.textContent = msg;
  notice.hidden = false;
  toastTimer = setTimeout(() => (notice.hidden = true), 6000);
}
async function run(fn) {
  if (busy) return;
  busy = true;
  // Short transitions don't need a flashing progress toast.
  const loadingTimer = setTimeout(() => { progress.hidden = false; }, 350);
  root.inert = true;
  modal.inert = true;
  try {
    await fn();
  } catch (e) {
    notify(e.message, true);
  } finally {
    busy = false;
    clearTimeout(loadingTimer);
    progress.hidden = true;
    root.inert = false;
    modal.inert = false;
  }
}
function click(n, fn) {
  if (n)
    n.onclick = (e) => {
      e.preventDefault();
      run(fn);
    };
  return n;
}
const btn = (t, fn, cls = 'action') => {
  const b = el('button', t, cls);
  b.type = 'button';
  return click(b, fn);
};
const line = (...items) => {
  let d = el('div', '', 'line');
  d.append(...items.filter(Boolean));
  return d;
};
async function api(r, data, id, method = data ? 'POST' : 'GET') {
  const url = 'api.php?r=' + r +
    (id ? '&id=' + id : '') +
    (branch && me ? '&branch=' + encodeURIComponent(branch) : '');
  let res;
  try {
    res = await fetch(url, {
      method,
      headers: { 'X-AIES': '1', 'Content-Type': 'application/json' },
      body: data ? JSON.stringify(data) : undefined,
    });
  } catch {
    throw Error('Unable to reach the server. Check your connection and try again.');
  }
  const out = await res.json().catch(() => null);
  if (!out || typeof out !== 'object' || (res.ok && !('data' in out)))
    throw Error('Unexpected server response. Please try again.');
  if (res.status === 503) throw Error('Database unavailable. Please try again shortly.');
  if (res.status >= 500) throw Error('The server could not complete your request. Please try again.');
  if (!res.ok) {
    if (res.status === 401 && me) {
      me = null;
      modal.close();
      await render('01');
    }
    const error = Error(out.error || out.data?.error || 'Request failed');
    error.status = res.status;
    throw error;
  }
  return out.data;
}
async function load(names) {
  const keys = names.split(' ').filter((key) => key && !cache[key]);
  if (!keys.length) return;
  const first = await api('bundle&keys=' + keys.join(','));
  for (const key of keys) {
    const result = first[key];
    if (result == null) throw Error('Some records could not be loaded. Please retry.');
    while (Array.isArray(result) && result.length && result.length % 100 === 0) {
      const page = await api(key + '&offset=' + result.length);
      if (!Array.isArray(page)) throw Error('Unable to load the next page of records.');
      result.push(...page);
      if (page.length < 100) break;
    }
    cache[key] = result;
  }
}
function options(node, items, title = 'Select…', selected) {
  node.replaceChildren(new Option(title, ''));
  for (const x of items) {
    const [v, t] = Array.isArray(x) ? x : [x.id, x.name || x.code || x.full_name];
    node.add(new Option(t, v));
  }
  if (selected != null) node.value = selected;
  return node;
}
function pick(parent, items, title, selected) {
  const s = options(el('select', '', 'pick'), items, title, selected);
  s.setAttribute('aria-label', title);
  parent.append(s);
  return s;
}
function submit(form, fn) {
  form.noValidate = false;
  form.onsubmit = (e) => {
    e.preventDefault();
    run(fn);
  };
}
function popup(title, ...nodes) {
  modal.replaceChildren(
    el('h2', title),
    ...nodes,
    btn('Close', () => modal.close()),
  );
  if (!modal.open) modal.showModal();
}
function edit(title, spec, save, defaults = {}) {
  const f = el('form'),
    inputs = {};
  for (const [key, type] of Object.entries(spec)) {
    let optional = key.endsWith('?'),
      k = key.replace('?', ''),
      l = el('label', (k === 'work_email' ? 'Gmail' : label(k)) + (optional ? '' : ' *'));
    let n = (inputs[k] = Array.isArray(type)
      ? options(el('select'), type)
      : el(type === 'long' ? 'textarea' : 'input'));
    if (n.tagName === 'INPUT') n.type = type === 'qty' ? 'number' : type;
    if (type === 'email') n.placeholder = 'username@gmail.com';
    if (type === 'qty') {
      n.min = '0';
      n.step = '.001';
    }
    n.required = !optional && type !== 'checkbox';
    n.name = k;
    if (type === 'checkbox') n.checked = !!defaults[k];
    else if (defaults[k] != null) n.value = defaults[k];
    l.append(n);
    f.append(l);
  }
  let b = el('button', 'Save', 'action primary');
  f.append(b);
  submit(f, async () => {
    let data = {};
    for (const [k, n] of Object.entries(inputs)) {
      let v = n.value;
      data[k] =
        n.type === 'checkbox'
          ? n.checked
          : !v
            ? null
            : n.type === 'datetime-local'
              ? new Date(v).toISOString().slice(0, 19).replace('T', ' ')
              : (n.type === 'number' && n.step !== '.001') || (n.tagName === 'SELECT' && /^\d+$/.test(v))
                ? Number(v)
                : v;
    }
    await save(data);
  });
  popup(title, f);
}
function paginationControls() {
  const pager = el('div', '', 'repair-pagination table-pager');
  const info = el('span', '', 'font-mono text-mono-md text-light-on-surface-variant');
  const controls = el('div', '', 'flex items-center gap-2');
  const prev = el('button', 'Previous', 'action');
  prev.type = 'button';
  const pageLbl = el('span', '', 'font-mono text-mono-md text-on-limestone');
  const next = el('button', 'Next', 'action');
  next.type = 'button';
  controls.append(prev, pageLbl, next);
  pager.append(info, controls);
  return { pager, info, prev, pageLbl, next };
}

function table(i, rows) {
  const t = all('main table')[i],
    body = $('tbody', t) || t.createTBody();
  const wrap = t.parentElement;
  if (wrap?.nextElementSibling?.classList.contains('table-pager')) wrap.nextElementSibling.remove();
  const renderRows = (slice) => {
    body.replaceChildren();
    if (!slice.length) {
      const cell = body.insertRow().insertCell();
      cell.colSpan = 20;
      cell.className = 'empty';
      cell.textContent = 'No records to display.';
    }
    for (const row of slice) {
      const tr = body.insertRow();
      for (const v of row) tr.insertCell().append(v instanceof Node ? v : String(v ?? '—'));
    }
  };
  if (rows.length <= 10) {
    renderRows(rows);
    return;
  }
  let p = 1;
  const pageSize = 10,
    totalPages = Math.ceil(rows.length / pageSize);
  const { pager, info, prev, pageLbl, next } = paginationControls();
  wrap.after(pager);
  const drawPage = () => {
    const start = (p - 1) * pageSize;
    renderRows(rows.slice(start, start + pageSize));
    info.textContent = `Showing ${start + 1}–${Math.min(start + pageSize, rows.length)} of ${rows.length}`;
    pageLbl.textContent = `Page ${p} of ${totalPages}`;
    prev.disabled = p <= 1;
    next.disabled = p >= totalPages;
  };
  prev.onclick = () => {
    if (p > 1) {
      p--;
      drawPage();
    }
  };
  next.onclick = () => {
    if (p < totalPages) {
      p++;
      drawPage();
    }
  };
  drawPage();
}
const badge = (t) => el('span', label(t), 'status');
const act = (t, r, id, data = {}) => btn(t, () => save(r, data, id));
async function save(r, data = {}, id, method = 'POST') {
  const result = await api(r, data, id, method);
  modal.close();
  await render(screen, tab);
  if (r === 'reactivate') return notify('Account reactivated. The user can sign in again.');
  if (r === 'reopen_request') return notify('Request returned to pending review.');
  if (r === 'reject') return notify('Request rejected. No login created.');
  if (r === 'approve') {
    const visible = arr('users').some(u => u.id === result.id);
    if (!visible) return notify('Approval saved. Refresh Users to confirm the account.', true);
    const sent = result.mail_status === 'accepted';
    return notify('Account approved and listed in Users.' + (sent ? ' Email sent.' : ' Notification email was not sent.'), !sent);
  }
  if (result.temporary_password)
    popup(
      'Temporary password · 24 hours',
      el('p', result.temporary_password),
      btn('Copy', () => navigator.clipboard.writeText(result.temporary_password)),
    );
  else if (result.mail_status === 'accepted') notify('Saved. Account email sent.');
  else if (result.mail_status === 'failed') notify('Saved, but account email failed to send.', true);
  else if (result.mail_status === 'unconfigured') notify('Saved. Email delivery is not configured.');
  else
    notify(
      result.shortfall > 0
        ? 'Stock reserved. Shortfall requested: ' + result.shortfall
        : 'Saved successfully.',
    );
}

const pages = <?= json_encode($pages, JSON_THROW_ON_ERROR) ?>;
const currentPage = '<?= $page ?>';
let original;
const headerData = <?= json_encode($headerData ?? null, JSON_HEX_TAG | JSON_THROW_ON_ERROR) ?>;
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
const frameEase = 'cubic-bezier(0.16, 1, 0.3, 1)';
let navigating = false;

async function leaveFrame() {
  const main = $('main', root);
  if (!main || !root.classList.contains('page-ready')) return;
  if (!reducedMotion.matches && main.animate) {
    const fade = main.animate([{opacity: getComputedStyle(main).opacity}, {opacity: 0}],
      {duration: 150, easing: frameEase});
    await fade.finished.catch(() => {});
  }
  main.style.opacity = '0';
}
function enterFrame() {
  const main = $('main', root);
  if (!main) return;
  main.style.opacity = '';
  if (reducedMotion.matches || !main.animate) return;
  main.animate([
    {opacity: 0, transform: 'translateY(8px)'},
    {opacity: 1, transform: 'translateY(0)'}
  ], {duration: 220, easing: frameEase});
}

async function openPage(url) {
  if (navigating) return;
  navigating = true;
  modal.close();
  await leaveFrame();
  window.location.assign(url);
}

// Include regular PHP links, but leave downloads, anchors and new tabs alone.
document.addEventListener('click', (event) => {
  const link = event.target.closest('a[href]');
  if (!link || event.defaultPrevented || event.button || event.ctrlKey || event.metaKey ||
      event.altKey || event.shiftKey || link.target || link.hasAttribute('download')) return;
  if (!Object.values(pages).includes(link.getAttribute('href'))) return;
  event.preventDefault();
  run(() => openPage(link.href));
});
window.addEventListener('pageshow', (event) => {
  if (!event.persisted) return;
  navigating = false;
  enterFrame();
});

// Navigate to a PHP page, or rebuild this page after a save.
async function render(k, target) {
  if (k !== currentPage) {
    const url = new URL(pages[k], window.location.href);
    if (target) url.searchParams.set('tab', target);
    if (branch && me) url.searchParams.set('branch', branch);
    return openPage(url);
  }
  if (original) await leaveFrame();
  screen = k;
  tab = target;
  const previousBranch = find('branches', me?.scope_branch);
  cache = {};
  clearInterval(timer);
  modal.close();
  const skeleton = $('#page-skeleton');
  root.setAttribute('aria-busy', 'true');
  skeleton.classList.toggle('sk-collapsed', ss.sidebarCollapsed === '1');
  skeleton.hidden = false;
  root.classList.remove('page-ready');
  if (original) root.replaceChildren(...original.cloneNode(true).children);
  else original = root.cloneNode(true);
  root.style.visibility = '';
  try {
    let updateBell;
    if (k >= '03') {
      cache.branches = [previousBranch.id ? previousBranch : headerData.branch];
      stats = {unread: stats?.unread ?? headerData.unread};
      updateBell = shell();
    }
    const main = $('main', root);
    const header = $('header', root);
    skeleton.style.setProperty('--sk-top', header.offsetHeight + 'px');
    skeleton.style.setProperty('--sk-left', k >= '03' ? main.offsetLeft + 'px' : '0px');
    if (k >= '03') {
      const data = await api('bundle&keys=branches,dashboard');
      cache.branches = data.branches;
      stats = data.dashboard;
      updateBell(stats.unread);
    }
    await startPage();
    if (ss.pageMessage) {
      notify(ss.pageMessage);
      ss.removeItem('pageMessage');
    }
  } catch (e) {
    if (screen === k)
      ($('main', root) || root).replaceChildren(
        line(
          el('p', e.message),
          btn('Retry', () => render(k, target)),
          btn('Back', () => render(me ? '03' : '01')),
        ),
      );
    throw e;
  } finally {
    skeleton.hidden = true;
    root.style.visibility = '';
    root.setAttribute('aria-busy', 'false');
    if (!navigating) {
      root.classList.add('page-ready');
      window.scrollTo(0, 0);
      enterFrame();
    }
  }
}
async function logout() {
  await api('logout', {});
  me = null;
  ss.removeItem('branch');
  branch = '';
  await render('01');
}
async function signedIn() {
  branch = '';
  ss.removeItem('branch');
  me = await api('me');
  await render('03');
}
