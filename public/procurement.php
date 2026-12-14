<?php
declare(strict_types=1);
$page = '07';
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
<body class="bg-limestone text-on-limestone font-body antialiased selection:bg-sprout-tint selection:text-on-sprout-tint">
  <?php require __DIR__.'/../app/skeleton.php'; ?>
  <div id="root" aria-busy="true" data-screen="07" style="visibility:hidden">
<div class="min-h-[1024px] flex flex-col bg-limestone text-on-limestone" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-limestone border-b border-light-outline-variant">
      <div class="px-page-margin h-16 flex items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-md">
          <span class="w-7 h-7 bg-moss-olive text-on-moss-olive rounded flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">eco</span></span>
          <div class="flex items-baseline gap-gutter-sm">
            <span class="font-headline text-headline-md tracking-tight text-deep-moss system-name" data-design-text-token="headline-md">AgriSphere Integrated Enterprise System</span>
            
          </div>
        </div>
        <div class="flex items-center gap-gutter-md"></div>
      </div>
    </header>

    <div class="flex-1 flex flex-col md:flex-row">
      <aside class="w-full md:w-72 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-sm">
          <span class="px-gutter-sm font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">AIES Modules</span>
          <nav class="flex flex-col gap-1" data-link-class="flex items-center gap-gutter-sm px-gutter-md py-2 text-on-limestone hover:bg-light-surface-container-lowest rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Session</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-lg px-page-margin">
          <div class="max-w-[1060px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Procurement &amp; Receiving</h1>
            </div>
            <span class="px-3 py-1 rounded-full bg-sprout-tint text-on-sprout-tint font-mono text-mono-md" data-design-text-token="mono-md">Received batches stay on hold until inspection.</span>
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] flex flex-col gap-gutter-lg">
            <!-- Low Stock & Purchase Order Form + Receive Delivery Form -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-start">
              <!-- Purchase Order Form -->
              <form action="procurement.php" method="post" id="poForm" class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm" data-design-text-token="headline-md">Create Purchase Order</h2>
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-sm">Supplier *</label>
                  <select id="poSupplier" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm"></select>
                </div>
                <div class="grid grid-cols-2 gap-gutter-sm">
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm">Quantity (kg) *</label>
                    <input id="poQty" type="number" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
                  </div>
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm">Expected Date *</label>
                    <input id="poDate" type="date" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
                  </div>
                </div>
                <button type="submit" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-lg" data-design-text-token="label-lg">Save Purchase Order</button>
              </form>

              <!-- Receive Delivery Form -->
              <form action="procurement.php" method="post" id="recvForm" class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm" data-design-text-token="headline-md">Receive Delivery</h2>
                <div class="grid grid-cols-2 gap-gutter-sm">
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm">Purchase Order *</label>
                    <select class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md"></select>
                  </div>
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm">Batch Number *</label>
                    <input type="text" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
                  </div>
                </div>
                <div class="grid grid-cols-3 gap-gutter-sm">
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm">Quantity *</label>
                    <input type="number" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
                  </div>
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm">Expiry Date</label>
                    <input type="date" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
                  </div>
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm">Location *</label>
                    <select class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md"></select>
                  </div>
                </div>
                <button type="submit" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-lg" data-design-text-token="label-lg">Receive Batch (On Hold)</button>
              </form>
            </div>

            <!-- Purchase Orders & Reorder Shortages Table -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">PO / Request</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Supplier &amp; Items</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Expected</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Status</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant"></tbody>
              </table>
            </div>
          </div>
        </section>
      </main>
    </div>

    <div id="scr07Toast" hidden="" class="fixed bottom-6 right-6 z-40 px-gutter-md py-gutter-sm bg-deep-moss text-on-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[18px] text-sprout-tint">check_circle</span>
      <span id="scr07ToastText" data-design-text-token="label-lg"></span>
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
async function startPage() {
  if (can('audit')) return summary();
  await load('suppliers purchase_orders purchase_lines products');
  if (!can('inspect')) await load('purchase_requests');
  if (can('buy')) await load('stock_policies');
  const po = $('#poForm'),
    recv = $('#recvForm');
  let selected = [];
  if (can('buy')) {
    const [supplier, q, date] = formFields('#poForm');
    options(supplier, active('suppliers'), 'Supplier');
    supplier.required = true;
    q.required = true;
    date.required = true;
    const group = el('div', '', 'extra flex flex-col gap-gutter-xs');
    group.append(el('label', 'Product *', 'font-label text-label-sm'));
    po.insertBefore(group, supplier.parentElement);
    const p = pick(group, active('products'), 'Product');
    p.required = true;
    p.onchange = () => {
      const unit = find('products', p.value).unit;
      q.parentElement.querySelector('label').textContent =
        'Quantity ' + (unit ? '(' + unit + ') ' : '') + '*';
    };
    p.onchange();
    q.step = '.001';
    q.min = '.001';
    submit(po, () =>
      save('purchase', {
        supplier_id: +supplier.value,
        expected_on: date.value,
        product_id: +p.value,
        qty: q.value,
        request_ids: selected,
      }),
    );
    const open = arr('purchase_requests').filter((x) => x.state === 'open');
    const checks = open.map((x) => {
      const n = el('input', '', 'w-4 h-4 shrink-0');
      n.type = 'checkbox';
      n.style.cssText = 'width:16px;height:16px;min-width:16px;padding:0;flex:0 0 auto;appearance:auto;';
      n.onchange = () => {
        const rows = open.filter((_, i) => checks[i].checked);
        if (new Set(rows.map((x) => x.product_id)).size > 1) {
          n.checked = false;
          return notify('Choose one product per order.', true);
        }
        selected = rows.map((x) => x.id);
        p.disabled = q.disabled = !!selected.length;
        if (rows.length) {
          p.value = x.product_id;
          q.value = rows.reduce((t, x) => t + Number(x.qty), 0);
          p.onchange();
        }
      };
      return n;
    });
    if (open.length) {
      const reqList = el('div', '', 'max-h-40 overflow-y-auto border border-light-outline-variant rounded p-2 flex flex-col gap-1');
      reqList.append(...open.map((x, i) => line(checks[i], x.code + ' · ' + name('products', x.product_id) + ' × ' + x.qty)));
      group.append(reqList);
    }
    po.append(
      line(
        btn('Reorder policy', () =>
          edit(
            'Stock policy',
            { product_id: active('products'), reorder_point: 'qty', target_qty: 'qty' },
            (d) => save('stock_policies', d),
          ),
        ),
        btn('Manage policies', () =>
          popup(
            'Reorder policies',
            ...arr('stock_policies').map((sp) =>
              line(
                name('products', sp.product_id),
                'Min ' + sp.reorder_point + ' / Target ' + sp.target_qty,
                btn('Edit', () =>
                  edit(
                    'Stock policy',
                    { reorder_point: 'qty', target_qty: 'qty' },
                    (d) => save('stock_policies', d, sp.id, 'PATCH'),
                    sp,
                  ),
                ),
                btn('Delete', () => save('stock_policies', {}, sp.id, 'DELETE')),
              ),
            ),
          ),
        ),
        btn('New purchase request', () =>
          edit(
            'Purchase request',
            { product_id: active('products'), qty: 'qty', 'reason?': 'text' },
            (d) => save('create_request', d),
          ),
        ),
      ),
    );
  } else po.remove();
  if (can('warehouse')) {
    const [sel, batch, q, expiry, loc] = formFields('#recvForm');
    options(
      sel,
      arr('purchase_lines')
        .filter((x) => +x.received < +x.qty && ['open', 'partial'].includes(find('purchase_orders', x.po_id).state))
        .map((x) => [x.id, name('purchase_orders', x.po_id) + ' · ' + x.product]),
      'Open purchase order',
    );
    sel.required = true;
    batch.required = true;
    q.required = true;
    options(loc, arr('branches'), 'Location', me.scope_branch);
    loc.disabled = true;
    q.step = '.001';
    q.min = '.001';
    submit(recv, () =>
      save('receive', {
        po_line_id: +sel.value,
        batch_no: batch.value,
        qty: q.value,
        expiry_on: expiry.value || null,
      }),
    );
  } else recv.remove();
  table(0, [
    ...arr('purchase_orders').map((x) => [
      x.code,
      x.supplier +
      ' · ' +
      arr('purchase_lines')
        .filter((l) => l.po_id === x.id)
        .map((l) => l.product + ' ' + l.received + '/' + l.qty)
        .join(),
      x.expected_on,
      line(
        badge(x.state),
        can('buy') &&
        x.state === 'open' &&
        btn('Edit', () =>
          edit(
            'PO ' + x.code,
            { supplier_id: active('suppliers'), expected_on: 'date' },
            (d) => save('update_po', d, x.id),
            x,
          ),
        ),
        can('buy') && x.state === 'open' && act('Cancel', 'cancel_po', x.id),
      ),
    ]),
    ...arr('purchase_requests').map((x) => [
      x.code,
      name('products', x.product_id) + ' × ' + x.qty,
      '—',
      line(
        badge(x.state),
        can('buy warehouse') &&
        x.state === 'open' &&
        btn('Edit', () =>
          edit(
            'Request ' + x.code,
            { qty: 'qty', 'reason?': 'text' },
            (d) => save('update_request', d, x.id),
            x,
          ),
        ),
        can('buy warehouse') && x.state === 'open' && act('Cancel', 'cancel_request', x.id),
      ),
    ]),
  ]);
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
