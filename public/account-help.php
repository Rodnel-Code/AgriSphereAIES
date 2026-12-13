<?php
declare(strict_types=1);
$page = '01e';
require __DIR__.'/../app/page.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AgriSphere Integrated Enterprise System</title>
  <link rel="stylesheet" href="assets/theme.css">
  <link rel="stylesheet" href="assets/app.css">
  <link rel="stylesheet" href="assets/screens.css">
</head>
<body class="bg-limestone text-on-limestone font-body antialiased selection:bg-sprout-tint selection:text-on-sprout-tint">
  <div id="root" data-screen="01e" style="visibility:hidden">
<div class="min-h-[1024px] flex flex-col bg-limestone text-on-limestone" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <header class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-page-margin h-16 flex items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-sm">
          <span class="w-7 h-7 bg-sprout-tint text-on-sprout-tint rounded flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]">eco</span>
          </span>
          <span class="font-headline text-headline-md tracking-tight text-on-moss-olive" data-design-text-token="headline-md">AgriSphere AIES</span>
        </div>
        
      </div>
    </header>

    <main class="flex-1 flex flex-col items-center justify-center px-page-margin py-section">
      <div class="w-full max-w-[640px] flex flex-col gap-gutter-lg">
        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-lg" aria-labelledby="emailHelpHeading">
          <div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-md">
            
            <h1 id="emailHelpHeading" class="font-display text-display-lg uppercase text-on-limestone" data-design-text-token="display-lg">
              Email Access Help
            </h1>
            <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
              If you cannot access your registered email, submit your details below. An administrator will verify your Company ID and identity, then issue a 24-hour temporary password.
            </p>
          </div>

          <div id="emailHelpBanner" hidden="" role="status" class="p-gutter-md border rounded flex items-start gap-gutter-sm">
            <span id="emailHelpBannerIcon" class="material-symbols-outlined text-[18px] mt-0.5">info</span>
            <span id="emailHelpBannerText" class="font-body text-body-sm" data-design-text-token="body-sm"></span>
          </div>

          <form action="account-help.php" method="post" id="emailHelpForm" novalidate="" class="flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="ehFullName" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Full name <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <input id="ehFullName" type="text" placeholder="Enter your full name" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                <span id="errEhName" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Full name is required.</span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="ehEmpId" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Employee ID <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <input id="ehEmpId" type="text" placeholder="e.g. EMP-001" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                <span id="errEhEmp" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Employee ID is required.</span>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="ehBranch" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Branch <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <select id="ehBranch" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone focus:border-deep-moss focus:ring-0"></select>
                <span id="errEhBranch" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Select your branch.</span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="ehRole" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Role <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <select id="ehRole" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone focus:border-deep-moss focus:ring-0"></select>
                <span id="errEhRole" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Select your role.</span>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="ehRegEmail" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Registered email (optional)
                </label>
                <input id="ehRegEmail" type="email" placeholder="username@gmail.com" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="ehGmail" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Gmail you can access now <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <input id="ehGmail" type="email" placeholder="username@gmail.com" pattern="^[^@\s]+@gmail\.com$" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                <span id="errEhGmail" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Enter a valid username@gmail.com address you can access now.</span>
              </div>
            </div>

            <div class="pt-gutter-sm flex flex-col sm:flex-row items-center justify-between gap-gutter-md border-t border-light-outline-variant">
              <a href="forgot-password.php" id="backHelpLink" class="inline-flex items-center gap-1.5 font-label text-label-lg text-deep-moss hover:underline" data-design-text-token="label-lg">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Back to Password Help</span>
              </a>
              <button type="submit" id="sendAdminBtn" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-2.5 bg-deep-moss text-on-deep-moss hover:bg-moss-olive disabled:opacity-60 rounded font-label text-label-lg transition-colors duration-[120ms] ease-out">
                <span class="material-symbols-outlined text-[18px]">send</span>
                <span id="sendAdminLabel" data-design-text-token="label-lg">Send to Administrator</span>
              </button>
            </div>
          </form>
        </section>
      </div>
    </main>

    
  </div>
  </div>
  <div id="progress" role="status">Loading…</div>
  <div id="notice" hidden role="alert"></div>
  <dialog id="modal"></dialog>
  <script type="module" nonce="<?= $nonce ?>">
<?php
require __DIR__.'/../app/ui.php';
require __DIR__.'/../app/auth-form.php';
?>
async function startPage() {
  const { f } = prepareForm(currentPage);
  const o = await api('options');
  options($('#ehRole'), o.roles, 'Select role');
  options($('#ehBranch'), o.branches, 'Select branch');
  submit(f, async () => {
    await api('help', {
        submitted_name: $('#ehFullName').value,
        employee_no: $('#ehEmpId').value,
        branch_id: +$('#ehBranch').value,
        role_id: +$('#ehRole').value,
        registered_email: $('#ehRegEmail').value || null,
        contact_email: $('#ehGmail').value,
      });
    ss.pageMessage = 'Request submitted for administrator review.';
    await render('01');
  });
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
