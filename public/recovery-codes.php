<?php
declare(strict_types=1);
$page = '01f';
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
  <div id="root" data-screen="01f" style="visibility:hidden">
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
      <div class="w-full max-w-[540px] flex flex-col gap-gutter-lg">
        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-lg" aria-labelledby="saveCodesHeading">
          <div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-md">
            
            <h1 id="saveCodesHeading" class="font-display text-display-lg uppercase text-on-limestone" data-design-text-token="display-lg">
              Save Your Recovery Codes
            </h1>
            <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
              Store these 5 single-use 16-character recovery codes in a safe place. Each code can be used once if you lose access to your registered email.
            </p>
          </div>

          <div id="codesBanner" hidden="" role="status" class="p-gutter-md border rounded flex items-start gap-gutter-sm">
            <span id="codesBannerIcon" class="material-symbols-outlined text-[18px] mt-0.5">check_circle</span>
            <span id="codesBannerText" class="font-body text-body-sm" data-design-text-token="body-sm"></span>
          </div>

          <!-- 5 Sample 16-Character Recovery Codes -->
          <div class="bg-light-surface-container-low border border-light-outline-variant rounded p-gutter-md">
            <ol id="recoveryCodesList" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm font-mono text-mono-md text-deep-moss tabular-nums">
              <li class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded select-all"></li>
              <li class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded select-all"></li>
              <li class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded select-all"></li>
              <li class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded select-all"></li>
              <li class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded select-all sm:col-span-2"></li>
            </ol>
          </div>

          <div class="grid grid-cols-2 gap-gutter-sm">
            <button type="button" id="copyCodesBtn" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 bg-light-surface-container-low border border-light-outline-variant hover:border-deep-moss rounded font-label text-label-lg text-on-limestone transition-colors duration-[120ms] ease-out">
              <span class="material-symbols-outlined text-[18px]">content_copy</span>
              <span id="copyCodesLabel" data-design-text-token="label-lg">Copy</span>
            </button>
            <button type="button" id="downloadCodesBtn" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 bg-light-surface-container-low border border-light-outline-variant hover:border-deep-moss rounded font-label text-label-lg text-on-limestone transition-colors duration-[120ms] ease-out">
              <span class="material-symbols-outlined text-[18px]">download</span>
              <span data-design-text-token="label-lg">Download</span>
            </button>
          </div>

                    <button type="button" id="savedCodesBtn" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss hover:bg-moss-olive rounded font-label text-label-lg transition-colors duration-[120ms] ease-out">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            <span data-design-text-token="label-lg">I saved my codes</span>
          </button>
          <div class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <a href="login.php" id="backToLoginFrom1F" class="inline-flex items-center gap-1.5 font-label text-label-lg text-deep-moss hover:underline" data-design-text-token="label-lg">
              <span class="material-symbols-outlined text-[16px]">arrow_back</span>
              <span>Back to Login</span>
            </a>
            
          </div>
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
  prepareForm(currentPage);
  const { codes } = await api('codes', {});
  all('#recoveryCodesList li').forEach((n, i) => (n.textContent = codes[i]));
  click($('#copyCodesBtn'), async () => {
    await navigator.clipboard.writeText(codes.join('\n'));
    notify('Copied.');
  });
  click($('#downloadCodesBtn'), () => {
    let a = el('a');
    a.download = 'aies-recovery.txt';
    a.href = URL.createObjectURL(new Blob([codes.join('\n')]));
    a.click();
    URL.revokeObjectURL(a.href);
  });
  click($('#backToLoginFrom1F'), logout);
  const finish = async () => {
    await api('ack', { saved: true });
    await signedIn();
  };
  click($('#savedCodesBtn'), finish);
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
