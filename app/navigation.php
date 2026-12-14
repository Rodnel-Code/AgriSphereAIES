// Menu title, icon and allowed permissions for each page.
const modules = {
  '03': ['Dashboard', 'dashboard', '*'],
  '04': ['Order & Inventory', 'inventory_2', 'stock service overview'],
  '05': ['Repair & Warranty', 'build', 'service manage field overview'],
  '06': ['Technician Scheduling', 'engineering', 'manage hr field overview'],
  '07': ['Procurement & Receiving', 'local_shipping', 'buy warehouse inspect overview'],
  '08': ['Quality & Batches', 'verified', 'inspect warehouse service overview'],
  '11': ['Batch & Expiry', 'schedule', 'inspect warehouse overview'],
  '09': ['Asset Maintenance', 'agriculture', 'maintain overview'],
  10: ['Admin & Audit', 'admin_panel_settings', 'admin audit'],
};
function shell() {
  const order = me.role === 'admin' ? ['03', '10', '04', '05', '06', '07', '08', '11', '09'] : null;
  const entries = Object.entries(modules)
    .filter(([k, [, , p]]) => p === '*' || can(p))
    .sort(([a], [b]) => (order ? order.indexOf(a) - order.indexOf(b) : Number(a) - Number(b)));
  const aside = $('aside'),
    nav = $('aside nav'),
    linkClass = nav.dataset.linkClass,
    mobile = btn('Menu', () => popup('Modules', ...entries.map(([k, [t]]) => btn(t, () => render(k)))));
  mobile.id = 'mobile';
  mobile.style.display = 'none';
  aside.id = aside.id || 'aiesSidebar';
  const sidebarIcon = el('span', 'menu_open', 'material-symbols-outlined');
  const sidebarToggle = btn('', () => {
    const collapsed = !aside.classList.contains('sidebar-collapsed');
    ss.sidebarCollapsed = collapsed ? '1' : '0';
    applySidebarState(collapsed);
  }, 'sidebar-toggle');
  sidebarToggle.id = 'sidebarToggle';
  sidebarToggle.setAttribute('aria-label', 'Toggle sidebar');
  sidebarToggle.setAttribute('aria-controls', aside.id);
  sidebarToggle.append(sidebarIcon);
  function applySidebarState(collapsed) {
    aside.classList.toggle('sidebar-collapsed', collapsed);
    sidebarToggle.setAttribute('aria-expanded', String(!collapsed));
    sidebarIcon.textContent = collapsed ? 'menu' : 'menu_open';
  }
  applySidebarState(ss.sidebarCollapsed === '1');
  const brandGroup = $('header>div>div:first-child');
  if (brandGroup) brandGroup.prepend(sidebarToggle);
  else $('header>div').prepend(sidebarToggle);
  $('header>div').prepend(mobile);
  const activeScreen = screen;
  const markActive = (a, k) => {
    a.dataset.screen = k;
    const isActive = k === activeScreen;
    a.classList.toggle('sidebar-active', isActive);
    if (isActive) a.setAttribute('aria-current', 'page');
    else a.removeAttribute('aria-current');
  };
  nav.replaceChildren();
  for (const [k, [t, icon]] of entries) {
    const a = el('a', '', linkClass);
    a.append(el('span', icon, 'material-symbols-outlined'), el('span', t));
    a.href = pages[k];
    markActive(a, k);
    click(a, () => render(k));
    nav.append(a);
  }
  const head = $('header>div').lastElementChild;
  const location = find('branches', me.scope_branch);
  const profile = btn(
    '',
    () =>
      popup(
        me.full_name,
        el('p', me.work_email),
        btn('Change password', () => {
          ss.mode = 'menu';
          ss.returnScreen = screen;
          ss.returnTab = tab || '';
          return render('01b');
        }),
        btn('Log out', logout),
      ),
    'account font-label text-label-lg',
  );
  const localEmail = String(me.work_email || '').split('@')[0];
  const emailParts = localEmail.split(/[^a-zA-Z0-9]+/).filter(Boolean);
  const emailInitials = (
    emailParts.length >= 2 ? emailParts[0][0] + emailParts[1][0] : (emailParts[0] || localEmail || '?').slice(0, 2)
  ).toUpperCase();
  const avatar = el('span', emailInitials, 'initials');
  const setAvatarImage = (src) => {
    if (!src) return;
    const img = document.createElement('img');
    img.src = src;
    img.alt = me.work_email || me.full_name;
    img.referrerPolicy = 'no-referrer';
    img.onload = () => avatar.replaceChildren(img);
    img.onerror = () => {
      avatar.textContent = emailInitials;
    };
  };
  if (me.avatar_url) setAvatarImage(me.avatar_url);
  else if (me.work_email && window.crypto?.subtle) {
    crypto.subtle
      .digest('SHA-256', new TextEncoder().encode(me.work_email.trim().toLowerCase()))
      .then((buf) => {
        const hex = [...new Uint8Array(buf)].map((b) => b.toString(16).padStart(2, '0')).join('');
        setAvatarImage('https://www.gravatar.com/avatar/' + hex + '?s=64&d=404');
      })
      .catch(() => { });
  }
  profile.append(avatar, el('span', me.work_email));
  profile.setAttribute('aria-label', 'Account menu');
  const counter = el('span', stats.unread, 'status');
  const bell = btn('', async () => {
    cache.notifications = null;
    await load('notifications');
    const items = arr('notifications').sort((a,b) => Number(!!a.read_at) - Number(!!b.read_at));
    updateCount(items.filter(n => !n.read_at).length);
    const list = el('div', '', 'notice-list');
    if (!items.length) list.append(el('p', 'No notifications.'));
    for (const n of items) {
      const item = btn('', async () => {
        if (!n.read_at) {
          await api('read_notice', {}, n.id);
          n.read_at = true;
          updateCount(Math.max(0, stats.unread - 1));
        }
        modal.close();
        const key = n.screen.slice(-2);
        if (!entries.some(([page]) => page === key)) return;
        if (key === '10' && can('admin')) {
          ss.adminNotice = n.screen + ':' + n.record_key;
          await render('10', 'users');
        } else await render(key);
      }, 'notice-item');
      item.classList.toggle('unread', !n.read_at);
      item.append(el('strong', (n.read_at ? '' : 'Unread ? ') + n.title),
                  el('span', n.message), el('small', n.created_at + ' UTC'));
      list.append(item);
    }
    const mark = btn('Mark all read', async () => {
      await api('read_all', {});
      updateCount(0);
      modal.close();
    });
    mark.disabled = !stats.unread;
    popup('Notifications', mark, list);
  }, 'line');
  function updateCount(value) {
    stats.unread = value;
    counter.textContent = value;
    bell.setAttribute('aria-label', 'Notifications, ' + value + ' unread');
  }
  counter.setAttribute('aria-live', 'polite');
  bell.append(el('span', 'notifications', 'material-symbols-outlined'), counter);
  updateCount(stats.unread);
  head.replaceChildren(
    btn(
      me.role === 'admin' ? 'ADMIN' : location.code || 'Branch',
      () =>
        popup(
          'Select branch',
          ...arr('branches')
            .filter((x) => x.active)
            .map((x) => btn(x.name, () => switchBranch(x.id))),
        ),
      'font-mono text-mono-md',
    ),
    bell,
    profile,
  );
  const clock = all('aside span').find((x) => /^\d\d:\d\d$/.test(x.textContent.trim()));
  const expires = Date.now() + 1800000;
  let checking = false;
  let nextCheck = Date.now() + 30000;
  function tick() {
    if (can('admin') && !document.hidden && !busy && !checking && Date.now() >= nextCheck) {
      nextCheck = Date.now() + 30000;
      checking = true;
      api('notification_count').then(value => {
        if (bell.isConnected && !busy) updateCount(value.unread);
      }).catch(() => {
        // Keep the last count when offline. The next tick will retry.
        nextCheck = Date.now() + 30000;
      }).finally(() => { checking = false; });
    }
    const s = Math.max(0, Math.ceil((expires - Date.now()) / 1000));
    if (clock)
      clock.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
    if (!s) {
      clearInterval(timer);
      me = null;
      run(() => render('01'));
    }
  }
  tick();
  timer = setInterval(tick, 1000);
  return updateCount;
}
async function switchBranch(id) {
  let old = branch;
  try {
    branch = id;
    me = await api('me');
    ss.branch = id;
    const url = new URL(window.location.href);
    if (id) url.searchParams.set('branch', id);
    else url.searchParams.delete('branch');
    history.replaceState(null, '', url);
  } catch (e) {
    branch = old;
    throw e;
  }
  await render(screen, tab);
}
function tabs(allowed) {
  const buttons = all('[data-tab]');
  function select(key) {
    tab = key;
    for (const b of buttons) {
      const value = b.dataset.tab;
      b.hidden = !allowed.includes(value);
      b.setAttribute('aria-selected', value === key);
      show('#tab' + value[0].toUpperCase() + value.slice(1), value === key);
    }
  }
  for (const b of buttons) click(b, async () => {
    if (tab === b.dataset.tab) return;
    await leaveFrame();
    select(b.dataset.tab);
    enterFrame();
  });
  select(allowed.includes(tab) ? tab : allowed[0]);
}
function formFields(s) {
  return all('input,textarea,select', $(s));
}
function convert(input, items, title) {
  const n = el('select', '', input.className);
  n.id = input.id;
  n.required = true;
  input.replaceWith(n);
  return options(n, items, title);
}
const active = (k) => arr(k).filter((x) => x.active);
const box = (title, ...nodes) => {
  const n = el('div', '', 'box');
  n.append(el('h2', title, 'font-headline text-headline-md'), ...nodes);
  return n;
};
function paginateList(container, rows, size = 10) {
  const list = el('div');
  const { pager, info, prev, pageLbl: page, next } = paginationControls();
  let current = 1;
  const draw = () => {
    const pages = Math.max(1, Math.ceil(rows.length / size));
    current = Math.min(current, pages);
    const start = (current - 1) * size;
    list.replaceChildren(...rows.slice(start, start + size));
    info.textContent = rows.length ? `Showing ${start + 1}–${Math.min(start + size, rows.length)} of ${rows.length}` : '0 records';
    page.textContent = `Page ${current} of ${pages}`;
    prev.disabled = current === 1;
    next.disabled = current === pages;
  };
  prev.onclick = () => { if (current > 1) { current--; draw(); } };
  next.onclick = () => { if (current < Math.ceil(rows.length / size)) { current++; draw(); } };
  container.append(list, pager);
  draw();
}
function summary() {
  const fields = {
    '04': 'orders transfers shortages',
    '05': 'repairs exceptions',
    '06': 'unassigned',
    '07': 'requests purchase_orders',
    '08': 'held rejected near_expiry complaints',
    '09': 'overdue due work_orders',
    '11': 'near_expiry',
  };
  const title = $('main section:first-child');
  all('select,[data-tab],a,button', title).forEach((n) => n.remove());
  const n = box('Read-only summary');
  $('main').replaceChildren(title, n);
  for (const key of fields[screen].split(' ')) n.append(line(label(key), badge(stats[key] ?? 0)));
  if (screen === '04')
    for (const x of stats.stock)
      n.append(line(name('branches', x.branch_id), 'Product ' + x.product_id, x.available + ' ' + x.unit));
}
