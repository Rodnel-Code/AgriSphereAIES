<?php
declare(strict_types=1);
$page = '11';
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
  <div id="root" aria-busy="true" data-screen="11" style="visibility:hidden">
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
      <aside class="w-full md:w-64 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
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
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Batch &amp; Expiry</h1>
            </div>
            <span class="px-3 py-1 rounded-full bg-light-error-container text-light-on-error-container font-mono text-mono-md" data-design-text-token="mono-md"></span>
          </div>
        </section>

        <div class="batch-tabs px-page-margin" role="tablist" aria-label="Batch views">
          <button type="button" role="tab" class="action" data-tab="monitor">Expiry Monitoring</button>
          <button type="button" role="tab" class="action" data-tab="issuance" hidden>Batch Issuance</button>
          <button type="button" role="tab" class="action" data-tab="history" hidden>Movement History</button>
        </div>
        <section id="tabMonitor" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] flex flex-col gap-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
              <!-- Batch Table -->
              <div class="table-results">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
                  <table class="w-full text-left border-collapse">
                    <thead>
                      <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                        <th scope="col" class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Batch</th>
                        <th scope="col" class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Product</th>
                        <th scope="col" class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Expiry</th>
                        <th scope="col" class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Available</th>
                        <th scope="col" class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Status</th>
                        <th scope="col" class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Action</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant"></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </section>
        <section id="tabIssuance" hidden class="batch-panel px-page-margin">
          <h2>Batch Issuance</h2>
          <p>Request a branch transfer to reserve available stock. Dispatch it below when the goods leave your branch.</p>
          <div class="table-results"><div class="overflow-x-auto"><table class="w-full text-left"></table></div></div>
          <h2>Awaiting dispatch</h2>
          <div class="table-results"><div class="overflow-x-auto"><table class="w-full text-left"></table></div></div>
        </section>
        <section id="tabHistory" hidden class="batch-panel px-page-margin">
          <h2>Movement History</h2>
          <div class="table-results"><div class="overflow-x-auto"><table class="w-full text-left"></table></div></div>
        </section>
      </main>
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
function batchTable(index, headings, rows) {
  const header = all('main table')[index].createTHead().insertRow();
  for (const heading of headings) header.append(el('th', heading));
  table(index, rows);
}

function issuance() {
  const destinations = active('branches').filter(b => b.id != me.scope_branch);
  const batches = new Map();
  for (const lot of arr('stock')) {
    if (+lot.available <= 0) continue;
    const batch = batches.get(lot.batch_id) || { ...lot, total: 0 };
    batch.total += Math.round(+lot.available * 1000);
    batches.set(lot.batch_id, batch);
  }
  batchTable(1, ['Batch', 'Product', 'Expiry', 'Available', 'Action'], [...batches.values()].map(b => [
    b.batch_no, b.name, b.expiry_on, b.total / 1000 + ' ' + b.unit,
    destinations.length ? btn('Request transfer', () => {
      edit('Reserve ' + b.batch_no + ' · ' + b.name, { destination_id: destinations, qty: 'qty' },
        data => save('transfer', { ...data, batch_id: b.batch_id }));
      const qty = modal.querySelector('[name=qty]');
      modal.querySelector('form button').textContent = 'Reserve stock';
      qty.min = '.001';
      qty.max = b.total / 1000;
    }) : 'No other active branch',
  ]));
  const pending = arr('transfers').filter(t => t.source_id == me.scope_branch && t.state === 'requested');
  batchTable(2, ['Reference', 'Batch', 'Destination', 'Quantity', 'Action'], pending.map(t => [
    t.code, arr('stock').find(s => s.batch_id == t.batch_id)?.batch_no || t.batch_id,
    name('branches', t.destination_id), t.qty,
    btn('Dispatch', () => popup('Dispatch ' + t.code + '?',
      el('p', 'This will issue the reserved stock to ' + name('branches', t.destination_id) + '.'),
      act('Confirm dispatch', 'send_transfer', t.id))),
  ]));
}

async function startPage() {
  if (can('audit')) return summary();
  await load('stock products');
  const warehouse = can('warehouse');
  const history = can('warehouse overview');
  const views = ['monitor'];
  if (warehouse) views.push('issuance');
  if (history) views.push('history');
  tabs(views);
  const canIssue = can('stock service overview');
  const near = arr('stock').filter((x) => x.expiry_on).sort((a,b) => a.expiry_on.localeCompare(b.expiry_on));
  text('main section:first-child span', 'Near expiry · ' + (stats.near_expiry ?? 0));
  table(0, near.map((x) => [
    x.batch_no,
    name('products', x.product_id),
    x.expiry_on,
    x.available + ' ' + (x.unit || ''),
    badge(+x.expired ? 'Blocked' : x.quality_state),
    +x.expired ? badge('Expired stock blocked') : !canIssue || +x.available <= 0 ? '—' : btn('Issue earliest first', async () => {
      ss.expiryProduct = String(x.product_id);
      await render('04');
    }),
  ]));
  if (warehouse) {
    await load('transfers');
    issuance();
  }
  if (history) {
    await load('stock_movements');
    batchTable(3, ['Date (UTC)', 'Branch', 'Batch', 'Product', 'Movement', 'Quantity', 'Reference'],
      arr('stock_movements').map(m => [
        m.occurred_at, name('branches', m.branch_id), m.batch_no, m.product,
        label(m.event_type.replace(/_(in|out)$/, '')) + ' · ' + m.direction, m.qty + ' ' + m.unit, m.event_key,
      ]));
  }
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
