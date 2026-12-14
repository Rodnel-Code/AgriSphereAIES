<?php
declare(strict_types=1);
$page = '05';
require __DIR__.'/../app/page.php';
?>
<!doctype html>
<html lang="en">
<head>
  <link rel="icon" type="image/png" href="assets/images/favicon.png?v=leaf1">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AgriSphere Integrated Enterprise System</title>
  <link rel="stylesheet" href="assets/theme.css">
  <link rel="stylesheet" href="assets/app.css">
  <link rel="stylesheet" href="assets/screens.css">
  <link rel="stylesheet" href="assets/skeleton.css?v=light2">
</head>
<body
  class="bg-limestone text-on-limestone font-body antialiased selection:bg-sprout-tint selection:text-on-sprout-tint">
  <?php require __DIR__.'/../app/skeleton.php'; ?>
  <div id="root" aria-busy="true" data-screen="05" style="visibility:hidden">
<div class="min-h-[1024px] flex flex-col bg-limestone text-on-limestone"
    data-stitch-vh="min-h-[1024px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-limestone border-b border-light-outline-variant">
      <div class="px-page-margin h-16 flex items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-md">
          <span class="w-7 h-7 bg-moss-olive text-on-moss-olive rounded flex items-center justify-center"><span
              class="material-symbols-outlined text-[18px]">eco</span></span>
          <div class="flex items-baseline gap-gutter-sm">
            <span class="font-headline text-headline-md tracking-tight text-deep-moss system-name"
              data-design-text-token="headline-md">AgriSphere Integrated Enterprise System</span>

          </div>
        </div>
        <div class="flex items-center gap-gutter-md"></div>
      </div>
    </header>

    <div class="flex-1 flex flex-col md:flex-row">
      <aside
        class="w-full md:w-64 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-sm">
          <span class="px-gutter-sm font-mono text-mono-md uppercase text-light-on-surface-variant"
            data-design-text-token="mono-md">AIES Modules</span>
          <nav class="flex flex-col gap-1" data-link-class="flex items-center gap-gutter-sm px-gutter-md py-2 text-on-limestone hover:bg-light-surface-container-lowest rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
            data-design-text-token="mono-md">Session</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section
          class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-lg px-page-margin">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">
                Repair &amp; Warranty</h1>
            </div>
            <button type="button" id="openNewTicketBtn"
              class="inline-flex items-center gap-2 py-2 px-4 bg-deep-moss text-on-deep-moss hover:bg-limestone hover:text-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg transition-colors">
              <span class="material-symbols-outlined text-[18px]">add</span>
              <span>New Ticket</span>
            </button>
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="flex flex-col gap-gutter-lg">
            <!-- Top KPI Summary Row -->
            <div id="repairKpiRow" class="repair-kpi-grid">
              <div class="repair-kpi-card">
                <span class="repair-kpi-label">Unresolved Repairs</span>
                <span id="kpiUnresolved" class="repair-kpi-value">0</span>
              </div>
              <div class="repair-kpi-card">
                <span class="repair-kpi-label">Awaiting Parts</span>
                <span id="kpiAwaitingParts" class="repair-kpi-value">0</span>
              </div>
              <div class="repair-kpi-card">
                <span class="repair-kpi-label">Conflicts Prevented</span>
                <span id="kpiConflicts" class="repair-kpi-value">0</span>
              </div>
              <div class="repair-kpi-card">
                <span class="repair-kpi-label">Overdue Alerts</span>
                <span id="kpiOverdue" class="repair-kpi-value repair-kpi-danger">0</span>
              </div>
            </div>

            <!-- Search & Filters Toolbar -->
            <div id="repairToolbar" class="repair-toolbar">
              <input id="ticketSearchInput" type="search" placeholder="Search ticket ID, customer, serial, equipment, tech…"
                class="repair-search-input">
              <select id="ticketBranchFilter" class="repair-filter-select"></select>
              <select id="ticketStatusFilter" class="repair-filter-select"></select>
            </div>

            <!-- Full-Width Ticket Queue -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm repair-table-wrap">
              <table class="w-full text-left border-collapse repair-table">
                <thead>
                  <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant"
                      data-design-text-token="mono-md">Ticket &amp; Branch</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant"
                      data-design-text-token="mono-md">Unit &amp; Issue</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant"
                      data-design-text-token="mono-md">Warranty &amp; Service</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant"
                      data-design-text-token="mono-md">Assigned Tech</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant"
                      data-design-text-token="mono-md">Status</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant text-right"
                      data-design-text-token="mono-md">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant"></tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div id="repairPagination" class="repair-pagination">
              <span id="repairPageInfo" class="font-mono text-mono-md text-light-on-surface-variant"></span>
              <div class="flex items-center gap-2">
                <button type="button" id="repairPrevBtn" class="action">Previous</button>
                <span id="repairPageNum" class="font-mono text-mono-md text-on-limestone"></span>
                <button type="button" id="repairNextBtn" class="action">Next</button>
              </div>
            </div>
          </div>
        </section>
      </main>
    </div>

    <!-- Ticket Intake Side Panel -->
    <div id="ticketDrawerBackdrop" hidden="" class="repair-drawer-backdrop"></div>
    <aside id="ticketDrawer" hidden="" class="repair-drawer" aria-label="New Ticket Intake">
      <div class="repair-drawer-header">
        <h2 class="font-headline text-headline-md uppercase text-on-limestone" data-design-text-token="headline-md">
          Ticket Intake</h2>
        <button type="button" id="closeNewTicketBtn" aria-label="Close Ticket Intake" class="repair-drawer-close">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>
      <form action="repairs.php" method="post" id="repairIntakeForm" class="flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Customer *</label>
          <input type="text" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
          <div class="flex flex-col gap-gutter-xs">
            <label for="intakeBranch" class="font-label text-label-sm text-on-limestone"
              data-design-text-token="label-sm">Branch Location *</label>
            <select id="intakeBranch"
              class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm bg-light-surface-container-lowest"></select>
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="intakeServiceType" class="font-label text-label-sm text-on-limestone"
              data-design-text-token="label-sm">Service Type *</label>
            <select id="intakeServiceType"
              class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm bg-light-surface-container-lowest">
              <option value="Warranty Repair">Warranty Repair</option>
              <option value="Out-of-Warranty Repair">Out-of-Warranty Repair</option>
              <option value="Preventive Maintenance">Preventive Maintenance</option>
            </select>
          </div>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Serial Number *</label>
          <input type="text" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Linked Sales Record</label>
          <input id="linkedSale" type="text" placeholder="Leave blank to test unverified warning"
            class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
          <span id="unverifiedWarn" hidden="" class="font-body text-body-sm text-warning"
            data-design-text-token="body-sm">Warning: Missing sales record. Unit treated as unverified until manager decides.</span>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Problem Details *</label>
          <textarea rows="3" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm"></textarea>
        </div>
        <label class="flex items-center gap-2 font-label text-label-sm text-on-limestone cursor-pointer">
          <input id="intakeUrgent" type="checkbox" class="rounded border-light-outline-variant">
          <span>Peak Planting Season Urgent</span>
        </label>
        <div class="p-gutter-sm bg-light-surface-container-low border border-light-outline-variant rounded flex flex-col gap-1.5">
          <div class="flex items-center justify-between gap-2">
            <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
              data-design-text-token="mono-md">Equipment Model</span>
            <span id="equipmentModelBadge"
              class="px-2 py-0.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-md text-on-limestone">—</span>
          </div>
          <div class="flex items-center justify-between gap-2">
            <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
              data-design-text-token="mono-md">Warranty Result</span>
            <span id="warrantyResultBadge"
              class="px-2 py-0.5 rounded-full bg-sprout-tint text-on-sprout-tint font-mono text-mono-md uppercase">UNVERIFIED</span>
          </div>
        </div>
        <button type="submit"
          class="w-full py-2.5 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-lg"
          data-design-text-token="label-lg">Submit Intake</button>
      </form>
    </aside>

    <div id="scr05Toast" hidden=""
      class="fixed bottom-6 right-6 z-40 px-gutter-md py-gutter-sm bg-deep-moss text-on-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[18px] text-sprout-tint">check_circle</span>
      <span id="scr05ToastText" data-design-text-token="label-lg"></span>
    </div>
  </div>
  </div>
  <div id="progress" role="status">Loading…</div>
  <div id="notice" hidden role="alert"></div>
  <dialog id="modal"></dialog>
  <script type="module" nonce="<?= $nonce ?>">
<?php
require __DIR__.'/../app/ui.php';
require __DIR__.'/../app/navigation.php';
?>
document.addEventListener('click', () => all('.more-menu').forEach((m) => (m.hidden = true)), {
  passive: true,
});

async function startPage() {
  if (can('audit')) return summary();
  await load('repair_context tickets');
  const ctx = cache.repair_context || { kpis: {}, all_technicians: [], all_leaves: [], all_visits: [] };
  text('#kpiUnresolved', String(ctx.kpis?.unresolved ?? 0));
  text('#kpiAwaitingParts', String(ctx.kpis?.awaiting_parts ?? 0));
  text('#kpiConflicts', String(ctx.kpis?.conflicts_prevented ?? 0));
  text('#kpiOverdue', String(ctx.kpis?.overdue_alerts ?? 0));
  const drawer = $('#ticketDrawer'),
    backdrop = $('#ticketDrawerBackdrop'),
    openBtn = $('#openNewTicketBtn'),
    closeBtn = $('#closeNewTicketBtn');
  const toggleDrawer = (open) => {
    if (!drawer || !backdrop) return;
    drawer.hidden = !open;
    backdrop.hidden = !open;
  };
  if (can('service')) {
    await load('customers sold_units stock products');
    if (openBtn) openBtn.onclick = () => toggleDrawer(true);
    if (closeBtn) closeBtn.onclick = () => toggleDrawer(false);
    if (backdrop) backdrop.onclick = () => toggleDrawer(false);
    const fields = all('#repairIntakeForm input, #repairIntakeForm select, #repairIntakeForm textarea');
    const c = fields[0],
      branchSel = $('#intakeBranch'),
      serviceSel = $('#intakeServiceType'),
      serial = fields[3],
      sale = $('#linkedSale'),
      problem = fields[5],
      urgentChk = $('#intakeUrgent');
    const cust = convert(c, active('customers'), 'Select customer'),
      select = convert(sale, [], 'Automatic lookup');
    select.required = false;
    options(branchSel, active('branches'), 'Select branch', me.scope_branch);
    branchSel.onchange = () => {
      if (branchSel.value && +branchSel.value !== me.scope_branch) switchBranch(+branchSel.value);
    };
    function verify() {
      const sold = arr('sold_units').filter((x) => !cust.value || x.customer_id == cust.value);
      options(
        select,
        sold.map((x) => [x.sales_line_id, x.order_code + ' · ' + x.serial_no]),
        'Automatic lookup',
      );
      const x = sold.find((x) => x.serial_no.toLowerCase() === serial.value.trim().toLowerCase());
      show('#unverifiedWarn', !x);
      text(
        '#equipmentModelBadge',
        x ? [x.equipment_model, x.equipment_category].filter(Boolean).join(' · ') || 'Registered unit' : '—',
      );
      text(
        '#warrantyResultBadge',
        !x
          ? 'UNVERIFIED'
          : x.warranty_until >= new Date().toISOString().slice(0, 10)
            ? 'UNDER WARRANTY'
            : 'OUT OF WARRANTY',
      );
    }
    verify();
    serial.oninput = verify;
    cust.onchange = verify;
    select.onchange = () => {
      if (select.value) serial.value = select.selectedOptions[0].text.split(' · ').pop();
      verify();
    };
    submit($('#repairIntakeForm'), async () => {
      await save('ticket', {
        customer_id: +cust.value,
        serial_no: serial.value,
        problem: problem.value,
        service_type: serviceSel.value,
        urgent: urgentChk.checked,
      });
      toggleDrawer(false);
    });
  } else {
    openBtn?.remove();
    drawer?.remove();
    backdrop?.remove();
  }
  if (can('manage') && !cache.products) await load('stock products');

  const searchInput = $('#ticketSearchInput'),
    branchFilter = options(
      $('#ticketBranchFilter'),
      [...new Set(arr('tickets').map((t) => t.branch).filter(Boolean))].sort().map((b) => [b, b]),
      'All branches',
    ),
    statusFilter = options(
      $('#ticketStatusFilter'),
      ['pending', 'ready', 'assigned', 'in_repair', 'awaiting_parts', 'completed', 'closed'].map((v) => [
        v,
        label(v),
      ]),
      'All statuses',
    );

  const stack = (...nodes) => {
    const d = el('div', '', 'cell-stack');
    d.append(...nodes.filter(Boolean));
    return d;
  };
  const shortCode = (c) => (c && c.length > 12 ? c.slice(0, 4) + '…' + c.slice(-6) : c || '—');
  const warrantyBadge = (w) => {
    const txt = w === 'valid' ? 'UNDER WARRANTY' : w === 'expired' ? 'OUT OF WARRANTY' : 'UNVERIFIED';
    const cls = w === 'valid' ? 'valid' : w === 'expired' ? 'expired' : 'unverified';
    return el('span', txt, 'badge-pill badge-warranty-' + cls);
  };
  const stateBadge = (s) => el('span', label(s), 'badge-pill badge-state-' + (s || 'pending'));

  let page = 1;
  const pageSize = 10;

  function showDetails(x) {
    return (async () => {
      await load(can('field') ? 'visits' : 'ticket_history');
      popup(
        x.code,
        el('p', 'Customer: ' + (x.customer || '—') + ' · Branch: ' + (x.branch || '—')),
        el('p', 'Unit: ' + (x.equipment_model || '—') + ' · Serial: ' + x.serial_no),
        el('p', 'Issue: ' + x.problem),
        x.resolution_notes ? el('p', 'Resolution: ' + x.resolution_notes) : null,
        ...arr('ticket_history')
          .filter((y) => y.ticket_id === x.id)
          .map((y) => el('p', y.changed_at + ' · ' + label(y.state))),
        ...arr('visits')
          .filter((y) => y.ticket_id === x.id)
          .map((y) => el('p', y.starts_at + ' UTC · ' + y.vehicle)),
      );
    })();
  }

  function actionCell(x) {
    const wrap = el('div', '', 'repair-actions');
    if ((can('manage') || can('service')) && x.state !== 'closed') {
      wrap.append(btn('Manage', () => dispatchModal(x, ctx), 'action primary'));
    }
    const menuWrap = el('div', '', 'more-menu-wrap');
    const menu = el('div', '', 'more-menu');
    menu.hidden = true;
    const addItem = (txt, fn) => {
      const b = el('button', txt);
      b.type = 'button';
      click(b, () => {
        menu.hidden = true;
        return fn();
      });
      menu.append(b);
    };
    addItem('Details', () => showDetails(x));
    if (can('service')) {
      addItem('File complaint', () =>
        edit(
          'Product complaint',
          { batch_id: arr('stock').map((s) => [s.batch_id, s.batch_no]), issue: 'long' },
          (d) => save('complaint', { ...d, ticket_id: x.id, customer_id: x.customer_id }),
        ),
      );
    }
    if (can('manage') && x.state === 'pending') {
      addItem('Approve warranty', () => save('warranty', { decision: 'approve' }, x.id));
      addItem('Reject warranty', () => save('warranty', { decision: 'reject' }, x.id));
    }
    if (can('service manage') && ['pending', 'ready'].includes(x.state)) {
      addItem('Edit ticket', () =>
        edit(
          'Edit ' + x.code,
          {
            problem: 'long',
            service_type: [
              ['Warranty Repair', 'Warranty Repair'],
              ['Out-of-Warranty Repair', 'Out-of-Warranty Repair'],
              ['Preventive Maintenance', 'Preventive Maintenance'],
            ],
            urgent: 'checkbox',
          },
          (d) => save('update_ticket', d, x.id),
          x,
        ),
      );
      addItem('Cancel ticket', () => save('cancel_ticket', {}, x.id));
    }
    if (can('service') && x.state === 'completed') {
      addItem('Close ticket', () => save('close_ticket', {}, x.id));
    }
    if (can('field')) addItem('My visits', () => render('06', 'visits'));

    const moreBtn = el('button', '⋯', 'more-menu-btn');
    moreBtn.type = 'button';
    moreBtn.setAttribute('aria-label', 'More actions');
    moreBtn.onclick = (e) => {
      e.stopPropagation();
      const wasHidden = menu.hidden;
      all('.more-menu').forEach((m) => (m.hidden = true));
      menu.hidden = !wasHidden;
    };
    menuWrap.append(moreBtn, menu);
    wrap.append(menuWrap);
    return wrap;
  }

  function draw() {
    const q = (searchInput?.value || '').trim().toLowerCase();
    const bVal = branchFilter?.value || '';
    const sVal = statusFilter?.value || '';
    const filtered = arr('tickets').filter((x) => {
      if (bVal && x.branch !== bVal) return false;
      if (sVal && x.state !== sVal) return false;
      if (
        q &&
        ![x.code, x.branch, x.customer, x.serial_no, x.equipment_model, x.problem, x.assigned_tech_name]
          .join(' ')
          .toLowerCase()
          .includes(q)
      )
        return false;
      return true;
    });

    const total = filtered.length;
    const totalPages = Math.max(1, Math.ceil(total / pageSize));
    if (page > totalPages) page = totalPages;
    const start = (page - 1) * pageSize;
    const rows = filtered.slice(start, start + pageSize);

    table(
      0,
      rows.map((x) => {
        const codeRow = el('div', '', '');
        codeRow.append(el('span', shortCode(x.code), 'cell-mono'));
        if (x.urgent) codeRow.append(el('span', 'URGENT', 'badge-pill badge-urgent'));
        const issue = el('span', x.problem, 'cell-sub issue-clamp');
        issue.title = x.problem || '';
        return [
          stack(codeRow, el('span', x.branch || '—', 'cell-title'), el('span', x.customer || '—', 'cell-sub')),
          stack(
            el('span', x.equipment_model || 'Unregistered unit', 'cell-title'),
            el('span', x.serial_no || '—', 'cell-mono'),
            issue,
          ),
          stack(
            warrantyBadge(x.warranty_result),
            el('span', x.service_type || label(x.coverage), 'cell-sub'),
          ),
          stack(
            el('span', x.assigned_tech_name || 'Unassigned', 'cell-title'),
            x.msu_unit || x.scheduled_date
              ? el('span', [x.msu_unit, x.scheduled_date].filter(Boolean).join(' · '), 'cell-sub')
              : null,
          ),
          stateBadge(x.state),
          actionCell(x),
        ];
      }),
    );

    text(
      '#repairPageInfo',
      total ? `Showing ${start + 1}–${Math.min(start + pageSize, total)} of ${total} tickets` : '0 tickets',
    );
    text('#repairPageNum', `Page ${page} of ${totalPages}`);
    if ($('#repairPrevBtn')) $('#repairPrevBtn').disabled = page <= 1;
    if ($('#repairNextBtn')) $('#repairNextBtn').disabled = page >= totalPages;
  }

  if (searchInput)
    searchInput.oninput = () => {
      page = 1;
      draw();
    };
  if (branchFilter)
    branchFilter.onchange = () => {
      page = 1;
      draw();
    };
  if (statusFilter)
    statusFilter.onchange = () => {
      page = 1;
      draw();
    };
  if ($('#repairPrevBtn'))
    $('#repairPrevBtn').onclick = () => {
      if (page > 1) {
        page--;
        draw();
      }
    };
  if ($('#repairNextBtn'))
    $('#repairNextBtn').onclick = () => {
      page++;
      draw();
    };
  draw();
}
function dispatchModal(ticket, ctx) {
  const f = el('form');
  const todayStr = new Date().toISOString().slice(0, 10);
  const dateInput = el('input');
  dateInput.type = 'date';
  dateInput.value = ticket.scheduled_date || todayStr;

  const techSel = el('select');
  const conflictWarn = el('p', '', 'error');
  conflictWarn.hidden = true;
  const specWarn = el('p', '');
  specWarn.hidden = true;

  const msuSel = options(
    el('select'),
    ['MSU-01', 'MSU-02', 'MSU-03', 'MSU-04', 'MSU-05', 'MSU-06'].map((u) => [u, u]),
    'Select MSU',
    ticket.msu_unit || 'MSU-01',
  );

  const stockByProduct = {};
  for (const s of arr('stock')) {
    stockByProduct[s.product_id] = (stockByProduct[s.product_id] || 0) + Number(s.available || 0);
  }
  const partSel = options(
    el('select'),
    active('products').map((p) => [p.id, `${p.name} (Avail: ${stockByProduct[p.id] || 0})`]),
    'None / No part needed',
  );
  const qtyInput = el('input');
  qtyInput.type = 'number';
  qtyInput.min = '1';
  qtyInput.value = '1';
  const stockWarn = el('p', '');
  stockWarn.hidden = true;

  const statusSel = options(
    el('select'),
    ['ready', 'assigned', 'in_repair', 'awaiting_parts', 'completed'].map((s) => [s, label(s)]),
    'Select status',
    ticket.state === 'pending' ? 'assigned' : ticket.state,
  );

  const notesInput = el('textarea');
  notesInput.rows = 3;
  notesInput.placeholder = 'Required when marking Completed (syncs to digital logbook, +90 days next due)';
  notesInput.value = ticket.resolution_notes || '';

  const submitBtn = el('button', 'Save Dispatch & Service', 'action primary');

  function getConflict(techId, date) {
    if (!techId || !date) return null;
    const leave = (ctx.all_leaves || []).find(
      (l) => l.technician_id == techId && l.starts_at.slice(0, 10) <= date && l.ends_at.slice(0, 10) >= date,
    );
    if (leave) return 'Conflict: On HR Leave';
    const visit = (ctx.all_visits || []).find(
      (v) => v.technician_id == techId && v.ticket_id != ticket.id && v.scheduled_date === date,
    );
    if (visit) return 'Conflict: Assigned to ' + (visit.branch_name || 'another branch');
    return null;
  }

  function refreshTechs() {
    const d = dateInput.value;
    const prev = techSel.value || ticket.assigned_technician_id || '';
    techSel.replaceChildren(new Option('Select technician…', ''));
    for (const t of ctx.all_technicians || []) {
      const c = getConflict(t.id, d);
      const opt = new Option(
        `${t.full_name} (${t.branch_name})${c ? ' — ' + c : ''}`,
        String(t.id),
      );
      if (c) opt.disabled = true;
      techSel.add(opt);
    }
    if (prev) techSel.value = String(prev);
    checkWarnings();
  }

  function checkWarnings() {
    const techId = +techSel.value;
    const c = getConflict(techId, dateInput.value);
    conflictWarn.textContent = c || '';
    conflictWarn.hidden = !c;
    submitBtn.disabled = Boolean(c);
    const tech = (ctx.all_technicians || []).find((t) => t.id === techId);
    const cat = (ticket.equipment_category || '').toLowerCase();
    if (tech && cat && tech.skills?.length && !tech.skills.some((s) => s.toLowerCase().includes(cat))) {
      specWarn.textContent = `Specialization note: ${tech.full_name} skills (${tech.skills.join(', ')}) do not explicitly match ${ticket.equipment_category}.`;
      specWarn.hidden = false;
    } else {
      specWarn.hidden = true;
    }
    const pid = +partSel.value;
    if (pid && (stockByProduct[pid] || 0) < Number(qtyInput.value || 1)) {
      stockWarn.textContent = 'Out of stock in this branch. You may set status to Awaiting Parts.';
      stockWarn.hidden = false;
    } else {
      stockWarn.hidden = true;
    }
  }

  dateInput.onchange = refreshTechs;
  techSel.onchange = checkWarnings;
  partSel.onchange = checkWarnings;
  qtyInput.oninput = checkWarnings;

  const wrap = (lbl, node) => {
    const l = el('label', lbl);
    l.append(node);
    return l;
  };
  f.append(
    wrap('Scheduled Date', dateInput),
    wrap('Field Technician', techSel),
    conflictWarn,
    specWarn,
    wrap('Mobile Service Unit', msuSel),
    wrap('Replacement Part', partSel),
    wrap('Part Quantity', qtyInput),
    stockWarn,
    wrap('Service Status *', statusSel),
    wrap('Resolution / Diagnostic Notes', notesInput),
    submitBtn,
  );
  refreshTechs();
  submit(f, () =>
    save(
      'dispatch_service',
      {
        status: statusSel.value,
        technician_id: techSel.value ? +techSel.value : null,
        scheduled_date: dateInput.value || null,
        msu_unit: msuSel.value || null,
        part_product_id: partSel.value ? +partSel.value : null,
        part_qty: partSel.value ? String(qtyInput.value || 1) : null,
        resolution_notes: notesInput.value || null,
      },
      ticket.id,
    ),
  );
  popup('Dispatch & Service · ' + ticket.code, f);
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
