<?php
declare(strict_types=1);
$page = '09';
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
  <div id="root" aria-busy="true" data-screen="09" style="visibility:hidden">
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
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Asset Maintenance</h1>
            </div>
            <span class="px-3 py-1 rounded-full bg-light-error-container text-light-on-error-container font-mono text-mono-md" data-design-text-token="mono-md">Overdue vehicles cannot be assigned.</span>
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <!-- Asset Register Table -->
            <div class="table-results lg:col-span-7">
              <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                      <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Asset</th>
                      <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Interval</th>
                      <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Last / Next</th>
                      <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Flag</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-light-outline-variant"></tbody>
                </table>
              </div>
            </div>

            <!-- Close Work Order Form -->
            <form action="maintenance.php" method="post" id="woForm" class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
              <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm" data-design-text-token="headline-md">Close Work Order</h2>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm">Work Performed *</label>
                <textarea id="woWork" rows="2" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm" placeholder="Describe inspection, oil, brake service..."></textarea>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm">Completion Date *</label>
                <input id="woDate" type="date" class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md">
              </div>
              <button type="submit" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-lg" data-design-text-token="label-lg">Close Work Order &amp; Recalculate</button>
            </form>
          </div>
        </section>
      </main>
    </div>

    <div id="scr09Toast" hidden="" class="fixed bottom-6 right-6 z-40 px-gutter-md py-gutter-sm bg-deep-moss text-on-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[18px] text-sprout-tint">check_circle</span>
      <span id="scr09ToastText" data-design-text-token="label-lg"></span>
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
  await load('assets work_orders');
  const open = arr('work_orders').filter((w) => w.state === 'open');
  const assetSpec = {
    code: 'text',
    name: 'text',
    asset_type: [
      ['vehicle', 'Vehicle'],
      ['equipment', 'Equipment'],
    ],
    interval_days: 'number',
    'last_service_on?': 'date',
    next_due_on: 'date',
  };
  table(
    0,
    arr('assets').map((a) => {
      const wo = open.find((w) => w.asset_id === a.id);
      return [
        a.code + ' · ' + a.name,
        a.interval_days + ' days',
        (a.last_service_on || '—') + ' → ' + a.next_due_on,
        line(
          badge(a.flag),
          can('maintain') && !wo && act('Open work order', 'open_work', a.id),
          can('maintain') && wo && btn('Edit WO', () => edit('Work order ' + wo.code, { due_on: 'date' }, (d) => save('update_work', d, wo.id), wo)),
          can('maintain') && wo && act('Cancel WO', 'cancel_work', wo.id),
          can('maintain admin') && btn('Edit', () => edit('Asset', assetSpec, (d) => save('assets', d, a.id, 'PATCH'), a)),
          can('maintain admin') && !wo && btn('Archive', () => save('assets', {}, a.id, 'DELETE')),
        ),
      ];
    }),
  );
  const form = $('#woForm');
  if (!can('maintain')) return form.remove();
  text('h2', 'Close work order', form);
  const w = pick(
    $('h2', form),
    open.map((x) => [x.id, x.code + ' · ' + name('assets', x.asset_id)]),
    'Open work order',
  );
  w.required = true;
  submit(form, () =>
    save('close_work', { work_performed: $('#woWork').value, completed_on: $('#woDate').value }, +w.value),
  );
  $('main .table-results').append(
    btn('Register asset', () =>
      edit(
        'Asset',
        assetSpec,
        (d) => save('assets', d),
      ),
    ),
  );
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
