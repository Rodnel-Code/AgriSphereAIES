<?php
declare(strict_types=1);
$page = '04';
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
  <div id="root" aria-busy="true" data-screen="04" style="visibility:hidden">
<div class="min-h-[1024px] flex flex-col bg-limestone text-on-limestone" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Shared AIES Header -->
    <header class="sticky top-0 z-30 bg-limestone border-b border-light-outline-variant">
      <div class="px-page-margin h-16 flex items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-md">
          <span class="w-7 h-7 bg-moss-olive text-on-moss-olive rounded flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]">eco</span>
          </span>
          <div class="flex items-baseline gap-gutter-sm">
            <span class="font-headline text-headline-md tracking-tight text-deep-moss system-name" data-design-text-token="headline-md">AgriSphere Integrated Enterprise System</span>
            
          </div>
        </div>
        <div class="flex items-center gap-gutter-md"></div>
      </div>
    </header>

    <div class="flex-1 flex flex-col md:flex-row">
      <!-- Shared Sidebar -->
      <aside class="w-full md:w-64 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-sm">
          <span class="px-gutter-sm font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">AIES Modules</span>
          <nav class="flex flex-col gap-1" aria-label="AIES Modules" data-link-class="flex items-center gap-gutter-sm px-gutter-md py-2 text-on-limestone hover:bg-light-surface-container-lowest rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Session</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <!-- Moss Olive Band Header + Tabs -->
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-lg px-page-margin">
          <div class="max-w-[1060px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Order &amp; Inventory</h1>
            </div>
            <div class="flex items-center gap-gutter-sm" role="tablist">
              <button type="button" data-tab="orders" class="tab-btn px-gutter-md py-1.5 rounded-full bg-sprout-tint text-on-sprout-tint font-label text-label-lg transition-colors duration-[120ms] ease-out" data-design-text-token="label-lg">Orders &amp; Stock</button>
              <button type="button" data-tab="transfers" class="tab-btn px-gutter-md py-1.5 rounded-full bg-deep-moss text-on-deep-moss font-label text-label-lg transition-colors duration-[120ms] ease-out" data-design-text-token="label-lg">Transfers</button>
            </div>
          </div>
        </section>

        <!-- Tab 1: Orders and Stock -->
        <section id="tabOrders" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] flex flex-col gap-gutter-lg">
            <!-- Stock Summary Strip by Location -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
              <div class="flex items-center gap-gutter-sm">
                <label for="locFilter" class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Location:</label>
                <select id="locFilter" class="py-1.5 px-3 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-sm text-on-limestone focus:border-deep-moss focus:ring-0"></select>
              </div>
              <span class="px-3 py-1 rounded-full bg-sprout-tint text-on-sprout-tint font-mono text-mono-md" data-design-text-token="mono-md"></span>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 bg-light-surface-container-lowest border border-light-outline-variant divide-y lg:divide-y-0 lg:divide-x divide-light-outline-variant rounded-sm">
              <div class="p-gutter-md">
                <div class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Available</div>
                <div class="font-display text-headline-lg text-deep-moss tabular-nums" data-design-text-token="headline-lg"></div>
              </div>
              <div class="p-gutter-md">
                <div class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Reserved</div>
                <div class="font-display text-headline-lg text-on-limestone tabular-nums" data-design-text-token="headline-lg"></div>
              </div>
              <div class="p-gutter-md">
                <div class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">On Hold</div>
                <div class="font-display text-headline-lg text-warning tabular-nums" data-design-text-token="headline-lg"></div>
              </div>
              <div class="p-gutter-md">
                <div class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Expired (Blocked)</div>
                <div class="font-display text-headline-lg text-light-error tabular-nums" data-design-text-token="headline-lg"></div>
              </div>
            </div>

            <!-- Sales Order Form + Active Orders Table -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
              <form action="orders.php" method="post" id="orderForm" class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm" data-design-text-token="headline-md">New Sales Order</h2>
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Customer *</label>
                  <input id="ordCustomer" type="text" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm focus:border-deep-moss focus:ring-0">
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Product *</label>
                  <select id="ordProduct" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm focus:border-deep-moss focus:ring-0"></select>
                </div>
                <div class="grid grid-cols-2 gap-gutter-sm">
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Quantity (kg) *</label>
                    <input id="ordQty" type="number" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md focus:border-deep-moss focus:ring-0">
                  </div>
                  <div class="flex flex-col gap-gutter-xs">
                    <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Location *</label>
                    <select class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm focus:border-deep-moss focus:ring-0"></select>
                  </div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Delivery Note</label>
                  <input type="text" placeholder="Gate code or dock instructions" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm focus:border-deep-moss focus:ring-0">
                </div>
                <button type="submit" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-lg transition-colors duration-[120ms] ease-out" data-design-text-token="label-lg">Create &amp; Check Stock</button>
              </form>

              <div class="table-results lg:col-span-8">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
                  <table class="w-full text-left border-collapse">
                    <thead>
                      <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                        <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Order</th>
                        <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Customer &amp; Item</th>
                        <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Status</th>
                        <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant text-right" data-design-text-token="mono-md">Controls</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant"></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Tab 2: Transfers -->
        <section id="tabTransfers" hidden="" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <form action="orders.php" method="post" id="transferForm" class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
              <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm" data-design-text-token="headline-md">Request Stock Transfer</h2>
              <div class="grid grid-cols-2 gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Source *</label>
                  <select class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm"></select>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Destination *</label>
                  <select class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm"></select>
                </div>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Product &amp; Batch *</label>
                <select class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm"></select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm text-on-limestone" data-design-text-token="label-sm">Quantity (kg) *</label>
                <input type="number" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
              </div>
              <button type="submit" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg" data-design-text-token="label-lg">Request Transfer</button>
            </form>

            <div class="table-results lg:col-span-7">
              <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                      <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Transfer</th>
                      <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Route</th>
                      <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Status</th>
                      <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant text-right" data-design-text-token="mono-md">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-light-outline-variant"></tbody>
                </table>
              </div>
            </div>
          </div>
        </section>
      </main>
    </div>

    <div id="scr04Toast" hidden="" class="fixed bottom-6 right-6 z-40 px-gutter-md py-gutter-sm bg-deep-moss text-on-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[18px] text-sprout-tint">check_circle</span>
      <span id="scr04ToastText" data-design-text-token="label-lg"></span>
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
  const warehouse = can('warehouse'),
    sales = can('sales'),
    service = can('service');
  tabs(warehouse || can('manage overview') ? ['orders', 'transfers'] : ['orders']);
  const needed = ['products', 'stock'];
  if (!can('buy')) needed.push('sales_orders', 'sales_lines', 'customers');
  if (service || sales || can('overview')) needed.push('sold_units');
  if (warehouse || can('manage overview')) needed.push('transfers');
  await load(needed.join(' '));
  const f = $('#orderForm'),
    [customer, product, qty, loc, note] = formFields('#orderForm');
  const cust = convert(customer, active('customers'), 'Select customer');
  options(product, active('products'), 'Select product');
  options(loc, arr('branches'), 'Location', me.scope_branch);
  loc.disabled = true;
  const filter = options($('#locFilter'), active('branches'), 'Location', me.scope_branch);
  filter.onchange = () => run(() => switchBranch(filter.value));
  if (!sales) {
    filter.parentElement.append(product);
    f.remove();
  }
  const cols = all('#tabOrders>div>div:nth-child(2)>div');
  function stock() {
    const list = arr('stock').filter((x) => x.product_id == product.value);
    const unit = find('products', product.value).unit || '';
    qty.parentElement.querySelector('label').textContent =
      'Quantity ' + (unit ? '(' + unit + ') ' : '') + '*';
    const rec = list.find((x) => +x.available > 0);
    text(
      '#tabOrders>div>div:first-child>span',
      rec ? 'FEFO · ' + rec.batch_no + ' · ' + (rec.expiry_on || 'Undated') : 'No eligible batch',
    );
    ['available', 'reserved', 'held', 'expired'].forEach((key, i) => {
      const total = list.reduce((sum, row) => sum + Number(row[key] ?? 0), 0);
      cols[i].lastElementChild.textContent = String(Number(total.toFixed(3)));
    });
  }
  // Use the product chosen on Batch & Expiry only if it is still active.
  const selected = ss.expiryProduct;
  ss.removeItem('expiryProduct');
  if (selected && active('products').some((item) => String(item.id) === selected)) {
    product.value = selected;
  } else {
    product.selectedIndex = product.options.length > 1 ? 1 : 0;
    if (selected) notify('The selected product is no longer available.', true);
  }
  product.onchange = stock;
  stock();
  qty.step = '.001';
  qty.min = '.001';
  submit(f, () =>
    save('order', {
      customer_id: +cust.value,
      product_id: +product.value,
      qty: qty.value,
      delivery_note: note.value,
    }),
  );
  table(
    0,
    arr('sales_orders').map((o) => {
      const l = arr('sales_lines').find((x) => x.order_id === o.id) || {},
        p = find('products', l.product_id);
      return [
        o.code,
        (o.customer || name('customers', o.customer_id)) +
          (l.product ? ' · ' + l.product + ' × ' + l.qty : o.delivery_note ? ' · ' + o.delivery_note : ''),
        badge(o.state),
        line(
          warehouse && o.state === 'reserved' && act('Pick/Pack', 'pack', o.id),
          warehouse &&
          o.state === 'packed' &&
          btn('Dispatch', () =>
            p.serialized
              ? edit('Serial numbers, one per line', { serials: 'long' }, (d) =>
                save('dispatch', { serials: d.serials.trim().split(/\s+/) }, o.id),
              )
              : save('dispatch', {}, o.id),
          ),
          warehouse && o.state === 'dispatched' && act('Deliver', 'deliver', o.id),
          sales &&
          ['reserved', 'shortage'].includes(o.state) &&
          btn('Edit', () =>
            edit(
              'Order ' + o.code,
              { customer_id: active('customers'), 'delivery_note?': 'long' },
              (d) => save('update_order', d, o.id),
              o,
            ),
          ),
          (warehouse || sales) &&
          ['shortage', 'packed', 'reserved'].includes(o.state) &&
          btn('Cancel', () => popup('Cancel order?', act('Confirm', 'cancel', o.id))),
          o.state === 'shortage' &&
          (sales || warehouse) &&
          btn('View request', async () => {
            await load('purchase_requests');
            popup(
              'Purchase requests',
              ...arr('purchase_requests')
                .filter((x) => x.sales_line_id === l.id)
                .map((x) => el('p', x.code + ' · ' + x.qty + ' · ' + x.state)),
            );
          }),
        ),
      ];
    }),
  );
  if (can('buy'))
    $('main .table-results').replaceChildren(
      box(
        'Stock by product',
        ...(stats.stock.length
          ? stats.stock.map((s) => line(name('products', s.product_id), s.available + ' ' + s.unit))
          : [el('p', 'No approved stock yet.')]),
      ),
    );
  if (service || sales || can('overview'))
    $('#tabOrders>div').append(
      box(
        'Sales records',
        ...arr('sold_units').map((x) => line(x.serial_no, x.order_code, x.warranty_until)),
      ),
    );
  const tf = $('#transferForm');
  if (!warehouse) tf.remove();
  else {
    const [src, dest, batch, q] = formFields('#transferForm');
    options(src, arr('branches'), 'Source', me.scope_branch);
    src.disabled = true;
    options(
      dest,
      active('branches').filter((x) => x.id !== me.scope_branch),
      'Destination',
    );
    options(
      batch,
      arr('stock')
        .filter((x) => +x.available > 0)
        .map((x) => [x.batch_id, x.name + ' · ' + x.batch_no]),
      'Choose batch',
    );
    q.step = '.001';
    q.min = '.001';
    batch.onchange = () => {
      const unit = arr('stock').find((s) => s.batch_id == batch.value)?.unit;
      q.parentElement.querySelector('label').textContent =
        'Quantity ' + (unit ? '(' + unit + ') ' : '') + '*';
    };
    batch.onchange();
    submit(tf, () => save('transfer', { destination_id: +dest.value, batch_id: +batch.value, qty: q.value }));
  }
  table(
    can('buy') ? 0 : 1,
    arr('transfers').map((x) => [
      x.code,
      name('branches', x.source_id) + ' → ' + name('branches', x.destination_id) + ' · ' + x.qty,
      badge(x.state),
      line(
        warehouse &&
        x.source_id === me.scope_branch &&
        x.state === 'requested' &&
        act('Dispatch', 'send_transfer', x.id),
        warehouse &&
        x.source_id === me.scope_branch &&
        x.state === 'requested' &&
        act('Cancel', 'cancel_transfer', x.id),
        warehouse &&
        x.destination_id === me.scope_branch &&
        x.state === 'dispatched' &&
        act('Confirm receipt', 'receive_transfer', x.id),
      ),
    ]),
  );
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
