<?php
declare(strict_types=1);
$page = '08';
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
  <div id="root" aria-busy="true" data-screen="08" style="visibility:hidden">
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
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Quality, Batch &amp; Complaints</h1>
            </div>
            <span class="px-3 py-1 rounded-full bg-light-error-container text-light-on-error-container font-mono text-mono-md" data-design-text-token="mono-md"></span>
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] flex flex-col gap-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
              <!-- Batch Table -->
              <div class="table-results lg:col-span-7">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
                  <table class="w-full text-left border-collapse">
                    <thead>
                      <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                        <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Batch</th>
                        <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Supplier &amp; Expiry</th>
                        <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Status</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant"></tbody>
                  </table>
                </div>
              </div>

              <!-- Inspection Checklist -->
              <div class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm text-balance" data-design-text-token="headline-md">Inspection Checklist</h2>
                <div class="flex flex-col gap-gutter-sm font-body text-body-sm">
                  <label class="flex items-center gap-gutter-sm"><input type="checkbox" class="rounded border-light-outline text-deep-moss focus:ring-0"><span data-design-text-token="body-sm">Packaging integrity verified</span></label>
                  <label class="flex items-center gap-gutter-sm"><input type="checkbox" class="rounded border-light-outline text-deep-moss focus:ring-0"><span data-design-text-token="body-sm">Specifications &amp; lab COA match</span></label>
                  <label class="flex items-center gap-gutter-sm"><input type="checkbox" class="rounded border-light-outline text-deep-moss focus:ring-0"><span data-design-text-token="body-sm">Expiry date valid (&gt;30 days)</span></label>
                  <label class="flex items-center gap-gutter-sm"><input type="checkbox" class="rounded border-light-outline text-deep-moss focus:ring-0"><span data-design-text-token="body-sm">Functionality / moisture test passed</span></label>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-sm">Rejection Reason (required if rejecting)</label>
                  <input id="rejectReason" type="text" placeholder="Enter nonconformance reason..." class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm">
                </div>
                <div class="grid grid-cols-2 gap-gutter-sm">
                  <button type="button" id="passBatchBtn" class="py-2 px-3 bg-deep-moss text-on-deep-moss rounded font-label text-label-sm">Approve and release</button>
                  <button type="button" id="rejectBatchBtn" class="py-2 px-3 border border-light-error text-light-error rounded font-label text-label-sm">Reject &amp; Return</button>
                </div>
              </div>
            </div>

            <!-- Complaint Log -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
              <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm" data-design-text-token="headline-md">Complaint Log (Linked to Batch &amp; Supplier)</h2>
              
            </div>
          </div>
        </section>
      </main>
    </div>

    <div id="scr08Toast" hidden="" class="fixed bottom-6 right-6 z-40 px-gutter-md py-gutter-sm bg-deep-moss text-on-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[18px] text-sprout-tint">check_circle</span>
      <span id="scr08ToastText" data-design-text-token="label-lg"></span>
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
  const inspect = can('inspect'),
    service = can('service');
  const needed = ['stock', 'suppliers'];
  if (!service) needed.push('receipts', 'supplier_returns');
  if (!can('warehouse')) needed.push('complaints', 'nonconformances');
  if (service) needed.push('customers');
  await load(needed.join(' '));
  const [check, log] = all('main h2');
  text(
    'main section:first-child>div>span',
    'Near expiry · ' +
    (stats.near_expiry ??
      arr('stock').filter(
        (x) => x.expiry_on && !+x.expired && Date.parse(x.expiry_on) - Date.now() < 2592000000,
      ).length),
  );
  table(
    0,
    arr('stock').map((x) => [
      x.batch_no,
      name('suppliers', x.supplier_id) + ' · ' + (x.expiry_on || 'Undated'),
      badge(+x.expired ? 'Expired' : x.quality_state),
    ]),
  );
  if (inspect) {
    check.textContent = 'Inspection checklist';
    const sel = pick(
      check,
      arr('receipts')
        .filter((x) => x.quality_state === 'hold')
        .map((x) => [x.id, x.batch_no + ' · ' + x.code]),
      'Select held receipt',
    );
    const [p, s, e, f] = all('main input[type=checkbox]');
    sel.onchange = () => {
      for (const n of [p, s, e, f]) n.checked = false;
      $('#rejectReason').value = '';
    };
    for (const [id, result] of [
      ['passBatchBtn', 'approved'],
      ['rejectBatchBtn', 'rejected'],
    ])
      click($('#' + id), () => {
        if (!sel.value) throw Error('Select a held receipt.');
        if (result === 'approved' && !e.checked) throw Error('Verify expiry before release.');
        return save(
          'inspect',
          {
            packaging_ok: p.checked,
            specifications_ok: s.checked,
            functionality_ok: f.checked,
            result,
            rejection_reason: $('#rejectReason').value,
          },
          +sel.value,
        );
      });
  } else check.parentElement.remove();
  const body = log.parentElement;
  body.replaceChildren(log);
  if (can('warehouse')) {
    log.textContent = 'Supplier returns';
    paginateList(body, arr('supplier_returns').map((x) =>
        line(
          find('receipts', x.receipt_id).batch_no,
          badge(x.state),
          x.state === 'pending' && act('Confirm return', 'return', x.id),
        )));
  } else {
    if (service) {
      body.append(
        btn('New complaint', () =>
          edit(
            'Complaint',
            {
              customer_id: active('customers'),
              batch_id: arr('stock').map((x) => [x.batch_id, x.batch_no]),
              issue: 'long',
            },
            (d) => save('complaint', d),
          ),
        ),
      );
    }
    body.classList.add('complaint-log');
    const labels = ['Reference', 'Issue / details', 'Batch', 'Supplier', 'Status', 'Actions'];
    const header = el('div', '', 'complaint-row complaint-heading');
    for (const label of labels) header.append(el('span', label));
    body.append(header);

    function logRow(values) {
      const row = el('div', '', 'complaint-row');
      values.forEach((value, i) => {
        const cell = el('div');
        cell.append(el('span', labels[i], 'complaint-label'), value || '—');
        row.append(cell);
      });
      return row;
    }

    const rows = arr('complaints').map((x) => logRow([
      x.code, x.issue, x.batch_no, name('suppliers', x.supplier_id), badge(x.state),
      x.state === 'open' && line(
        btn('Raise nonconformance', () =>
          edit(x.code, { details: 'long' }, (d) => save('nonconformance', d, x.id)),
        ),
        act('Close complaint', 'close_complaint', x.id),
      ),
    ]));
    for (const x of arr('nonconformances')) {
      rows.push(logRow([
        x.code, x.details, null, null, badge(x.state),
        inspect && x.state === 'open' && act('Resolve', 'resolve', x.id),
      ]));
    }
    paginateList(body, rows);
  }
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
