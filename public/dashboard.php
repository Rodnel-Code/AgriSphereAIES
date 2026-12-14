<?php
declare(strict_types=1);
$page = '03';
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
  <div id="root" aria-busy="true" data-screen="03" style="visibility:hidden">
<?php if ($user['role'] === 'admin'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="10">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Account Requests</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Review Account Requests</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="10">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Reset Requests</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Reset Queue</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="10">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Audit Log</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Audit Trail</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif ($user['role'] === 'management'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Executive Read-Only Summaries</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="04">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Orders &amp; Transfers</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">View Order Summary</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="08">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Quality &amp; Expiry</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">View Quality Summary</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="10">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Audit Log Events</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">View Audit Log</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif ($user['role'] === 'sales'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="04">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Pending Orders</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Order &amp; Inventory</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="04">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Stock by Location</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Check Branch Stock</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif (in_array($user['role'], ['warehouse', 'supervisor'], true)): ?>
<div class="min-h-[1024px] flex flex-col bg-limestone text-on-limestone" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Top Application Bar (AIES Shared Shell) -->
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

    <!-- Shell Body: Left Sidebar + Main Hub -->
    <div class="flex-1 flex flex-col md:flex-row">
      <!-- Role-Filtered Module Sidebar -->
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          

          <nav id="moduleNav" aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="nav-item flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg transition-colors duration-[120ms] ease-out"></nav>
        </div>

        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <!-- Main Content Area -->
      <main class="flex-1 flex flex-col pb-24">
        <!-- Deep Moss Olive Role Context Band -->
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <!-- Role-Specific Operational Cards -->
        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">
                Priority Queues &amp; Alerts
              </h2>
              
            </div>

            <div id="roleCardsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <!-- Card 1: Orders to Dispatch -->
              <article data-card-module="SCR-04" class="role-card bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="04">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Orders to Dispatch</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" data-open="SCR-04" class="open-module-btn w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm transition-colors duration-[120ms] ease-out" data-design-text-token="label-sm">
                  Open Order &amp; Inventory
                </button>
              </article>

              <!-- Card 2: Pending Transfers -->
              <article data-card-module="SCR-04" class="role-card bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="04">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Pending Transfers</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" data-open="SCR-04" class="open-module-btn w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm transition-colors duration-[120ms] ease-out" data-design-text-token="label-sm">
                  Open Transfers Tab
                </button>
              </article>

              <!-- Card 3: Near-Expiry Batches -->
              <article data-card-module="SCR-08" class="role-card bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="08">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Near-Expiry Batches</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" data-open="SCR-08" class="open-module-btn w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm transition-colors duration-[120ms] ease-out" data-design-text-token="label-sm">
                  Open Quality &amp; Batches
                </button>
              </article>

              <!-- Card 4: Open Purchase Orders -->
              <article data-card-module="SCR-07" class="role-card bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="07">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Open Purchase Orders</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" data-open="SCR-07" class="open-module-btn w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm transition-colors duration-[120ms] ease-out" data-design-text-token="label-sm">
                  Open Receiving
                </button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>

    <!-- Lightweight Route Feedback Toast -->
    <div id="routeToast" hidden="" class="fixed bottom-6 right-6 z-40 px-gutter-md py-gutter-sm bg-deep-moss text-on-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[18px] text-sprout-tint">arrow_forward</span>
      <span id="routeToastText" data-design-text-token="label-lg">Opening module...</span>
    </div>
  </div>
<?php elseif ($user['role'] === 'manager'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="05">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Warranty Approvals</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Review Exceptions</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="06">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Unassigned Tickets</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Assign Technicians</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="09">
                <div class="flex flex-col gap-gutter-sm">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    
                    <span class="px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-mono text-[10px] uppercase">Overdue</span>
                  </div>
                  <div class="font-display text-display-lg text-light-error tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Overdue Maintenance</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Asset Maintenance</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif ($user['role'] === 'csr'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="05">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Repair Tickets</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Repair &amp; Warranty</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="08">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Customer Complaints</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Complaint Log</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="04">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Recent Sales Records</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">View Sales Records</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif ($user['role'] === 'technician'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="05">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Assigned Jobs</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Assigned Jobs</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="06">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Visit Schedule</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Submit Service Report</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif ($user['role'] === 'quality'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="08">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Batches on Hold</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Inspect Batches</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="08">
                <div class="flex flex-col gap-gutter-sm">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    
                    <span class="px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-mono text-[10px] uppercase">Rejected</span>
                  </div>
                  <div class="font-display text-display-lg text-light-error tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Rejected Batches</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Nonconformance</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="07">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Incoming Purchase Orders</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">View Purchase Orders</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif ($user['role'] === 'procurement'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="04">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Stock Shortages</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">View Stock Levels</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="07">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Purchase Requests</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Open Procurement</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-betwen gap-gutter-md" data-destination="07">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Open Purchase Orders</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Review Purchase Orders</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif ($user['role'] === 'maintenance'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="09">
                <div class="flex flex-col gap-gutter-sm">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    
                    <span class="px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-mono text-[10px] uppercase">Due / Overdue</span>
                  </div>
                  <div class="font-display text-display-lg text-light-error tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Due Assets</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">View Asset Register</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="09">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Open Work Orders</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Close Work Orders</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php elseif ($user['role'] === 'hr'): ?>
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
      <aside class="w-full md:w-80 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-md">
          
          <nav aria-label="AIES Modules" class="flex flex-col gap-1" data-link-class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Inactivity Timeout</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Dashboard</h1>
            </div>
            
          </div>
        </section>

        <section class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1040px] flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-md">
              <h2 class="font-headline text-headline-lg uppercase text-on-limestone" data-design-text-token="headline-lg">Priority Queues &amp; Alerts</h2>
              
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="06">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Attendance</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Update Attendance</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="06">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Approved Leave</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Manage Leave</button>
              </article>

              <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-destination="06">
                <div class="flex flex-col gap-gutter-sm">
                  
                  <div class="font-display text-display-lg text-on-limestone tabular-nums" data-design-text-token="display-lg"></div>
                  <h3 class="font-title text-title-md text-on-limestone" data-design-text-token="title-md">Qualifications</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm"></p>
                </div>
                <button type="button" class="w-full py-2 px-3 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-sm" data-design-text-token="label-sm">Review Qualifications</button>
              </article>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
<?php endif; ?>
  </div>
  <div id="progress" role="status">Loading…</div>
  <div id="notice" hidden role="alert"></div>
  <dialog id="modal"></dialog>
  <script type="module" nonce="<?= $nonce ?>">
<?php
require __DIR__.'/../app/ui.php';
require __DIR__.'/../app/navigation.php';
?>
function startPage() {
  const sets = {
    warehouse: 'orders:04 transfers:04:transfers near_expiry:08 purchase_orders:07',
    sales: 'orders:04 stock:04',
    procurement: 'shortages:04 requests:07 purchase_orders:07',
    quality: 'held:08 rejected:08 purchase_orders:07',
    csr: 'repairs:05 complaints:08 recent_sales:04',
    technician: 'assigned:05 upcoming:06:visits',
    hr: 'present:06:hr leave:06:hr renewals:06:hr',
    manager: 'exceptions:05 unassigned:06 overdue:09',
    maintenance: 'due:09 work_orders:09',
    management: 'orders:04 held:08 audit:10:audit',
    admin: 'accounts:10:users resets:10:users audit:10:audit',
  };
  const cards = (sets[me.role] || sets.warehouse).split(' ');
  all('article').forEach((a, i) => {
    const [key, k, t] = cards[i].split(':');
    let v = stats[key] ?? 0;
    if (key === 'stock') v = v.length;
    if (key === 'present') v += ' / ' + stats.roster;
    if (me.role === 'management' && key === 'orders') v += stats.transfers;
    if (me.role === 'management' && key === 'held') v += stats.near_expiry + stats.rejected;
    text('[data-design-text-token="display-lg"]', v, a);
    text(
      'p',
      key === 'stock'
        ? 'Product and location balances'
        : key === 'audit'
          ? 'Recorded account and business activity'
          : key === 'near_expiry'
            ? 'Expiring within 30 days'
            : key === 'upcoming'
              ? 'Scheduled field visits'
              : key === 'held'
                ? stats.near_expiry + ' near expiry · ' + stats.rejected + ' rejected'
                : name('branches', me.scope_branch) + ' · ' + label(key),
      a,
    );
    click($('button', a), () => render(k, t));
  });
  $('#operationsDashboardCards')?.remove();
  const container = $('main section:last-child > div') || $('main section:last-child');
  if (container && can('overview')) {
    const summaryDefs = [
      ['Order & Inventory', (stats.recent_sales ?? 0) + ' orders (' + (stats.orders ?? 0) + ' pending)', (stats.transfers ?? 0) + ' transfers awaiting confirmation', '04'],
      ['Repair & Warranty', String(stats.tickets_total ?? 0), (stats.repairs ?? 0) + ' unresolved requests', '05'],
      ['Technician Scheduling', String(stats.conflicts ?? 0), 'Conflicting schedules flagged', '06'],
      ['Procurement', String(stats.requests ?? 0), 'Urgent procurement requests', '07'],
      ['Quality & Complaints', String(stats.complaints ?? 0), 'Open quality complaints', '08'],
      ['Batch & Expiry Control', String(stats.near_expiry ?? 0), 'Batches nearing expiration', '11'],
      ['Asset Maintenance', String(stats.overdue ?? 0), 'Overdue maintenance activities', '09'],
      ['User Access & Audit', (stats.roles_count ?? 0) + ' roles · ' + (stats.audit ?? 0) + ' logs', 'Roles & activity audit trail', '10', 'audit'],
    ];
    const sec = el('div', '', 'flex flex-col gap-3 mt-6');
    sec.id = 'operationsDashboardCards';
    const hdr = el('div', '', 'flex items-center justify-between gap-2');
    hdr.append(
      el('h2', 'Operations Summary', 'font-headline text-headline-md uppercase text-on-limestone'),
      '',
    );
    const grid = el('div', '', 'repair-kpi-grid');
    for (const [title, valStr, sub, scr, subTab] of summaryDefs) {
      const card = el('button', '', 'repair-kpi-card text-left');
      card.type = 'button';
      card.append(
        el('span', title, 'repair-kpi-label'),
        el('span', valStr, 'repair-kpi-value'),
        el('span', sub, 'cell-sub'),
      );
      click(card, () => render(scr, subTab));
      grid.append(card);
    }
    sec.append(hdr, grid);
    container.append(sec);
  }
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
