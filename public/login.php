<?php
declare(strict_types=1);
$page = '01';
require __DIR__.'/../app/page.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SCR-01 · AIES Login</title>
  <link rel="stylesheet" href="assets/theme.css">
  <link rel="stylesheet" href="assets/app.css">
  <link rel="stylesheet" href="assets/login.css">
</head>
<body
  class="bg-limestone text-on-limestone font-body antialiased selection:bg-sprout-tint selection:text-on-sprout-tint">
  <div id="root" data-screen="01" style="visibility:hidden">
<div class="min-h-[1024px] flex flex-col bg-limestone text-on-limestone"
    data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Top Editorial Band -->
    <header class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-page-margin h-16 flex items-center justify-center  gap-gutter-lg">
        <div class="flex items-center gap-gutter-sm">
          <span class="w-7 h-7 bg-sprout-tint text-on-sprout-tint rounded flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]">eco</span>
          </span>
          <span class="font-headline text-headline-md tracking-tight text-on-moss-olive"
            data-design-text-token="headline-md">AgriSphere AIES</span>
        </div>
      </div>
    </header>

    <!-- Main Split Editorial Login Stage -->
    <main class="flex-1 flex flex-col items-center justify-center px-page-margin py-section">
      <div class="w-full max-w-[1040px] flex flex-col gap-gutter-lg">

        <!-- Split Architectural Card -->
        <div
          class="grid grid-cols-1 lg:grid-cols-12 border border-light-outline-variant rounded bg-light-surface-container-lowest overflow-hidden">

          <section class="lg:col-span-6 p-gutter-xl flex flex-col justify-between gap-gutter-lg"
            aria-labelledby="loginHeading">
            <div class="flex flex-col gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="font-body text-mono-md uppercase text-light-on-surface-variant"
                    data-design-text-token="mono-md">AgriSphere Integrated Enterprise System</span>
                  <span id="identityBadge" hidden
                    class="px-2.5 py-0.5 rounded-full bg-sprout-tint text-on-sprout-tint font-body text-mono-md uppercase"
                    data-design-text-token="mono-md">Org ID Ready</span>
                </div>
                <h1 id="loginHeading" class="font-body text-headline-lg uppercase text-on-limestone"
                  data-design-text-token="headline-lg">
                  Sign In
                </h1>
                <p class="font-body text-body-sm text-light-on-surface-variant text-pretty"
                  data-design-text-token="body-sm">
                  Your assigned role and branch permissions are looked up automatically upon verification.
                </p>
              </div>

              <!-- Message Banner (hidden by default; shown on validation/auth state) -->
              <div id="loginBanner" hidden role="alert"
                class="p-gutter-md border rounded flex items-start gap-gutter-sm">
                <span id="bannerIcon" class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>
                <span id="bannerText" class="font-body text-body-sm" data-design-text-token="body-sm"></span>
              </div>

              <!-- Login Form -->
              <form action="login.php" method="post" id="loginForm" novalidate class="flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <label for="usernameInput" class="font-label text-label-lg text-on-limestone"
                      data-design-text-token="label-lg">
                      Username or gmail <span class="text-light-error" aria-hidden="true">*</span>
                    </label>
                  </div>
                  <div class="relative">
                    <span
                      class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">person</span>
                    <input id="usernameInput" aria-describedby="usernameError" name="username" type="text"
                      autocomplete="username" placeholder="johndoe@gmail.com"
                      class="w-full pl-10 pr-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0 transition-colors duration-[120ms] ease-out">
                  </div>
                  <span id="usernameError" hidden class="font-body text-body-sm text-light-error"
                    data-design-text-token="body-sm">Enter your username or Gmail.</span>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <label for="passwordInput" class="font-label text-label-lg text-on-limestone"
                      data-design-text-token="label-lg">
                      Password <span class="text-light-error" aria-hidden="true">*</span>
                    </label>
                    <a href="forgot-password.php" id="forgotLink"
                      class="font-label text-label-sm text-deep-moss hover:underline transition-colors duration-[120ms] ease-out"
                      data-design-text-token="label-sm">
                      Forgot password?
                    </a>
                  </div>
                  <div class="relative">
                    <span
                      class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">lock</span>
                    <input id="passwordInput" aria-describedby="passwordError capsWarning" name="password"
                      type="password" autocomplete="current-password" placeholder="Enter your password"
                      class="w-full pl-10 pr-11 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0 transition-colors duration-[120ms] ease-out">
                    <button type="button" id="togglePasswordBtn" aria-label="Show password"
                      class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-light-on-surface-variant hover:text-deep-moss transition-colors duration-[120ms] ease-out">
                      <span id="togglePasswordIcon" class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                  </div>
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <span id="passwordError" hidden class="font-body text-body-sm text-light-error"
                      data-design-text-token="body-sm">Enter your password.</span>
                    <span id="capsWarning" hidden
                      class="inline-flex items-center gap-1 font-body text-mono-md text-warning"
                      data-design-text-token="mono-md">
                      <span class="material-symbols-outlined text-[16px]">keyboard_capslock</span>
                      <span>Caps Lock is on</span>
                    </span>
                  </div>
                </div>

                <!-- Interactive Session Policy Toggle & Info Drawer -->
                <div
                  class="bg-light-surface-container-low border border-light-outline-variant rounded p-gutter-sm flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                      <input type="checkbox" id="trustedTerminalCheck"
                        class="rounded border-light-outline text-deep-moss focus:ring-0">
                      <span class="font-body text-body-sm text-on-limestone" data-design-text-token="body-sm">Verify as
                        branch terminal</span>
                    </label>
                    <button type="button" id="policyToggleBtn" aria-controls="policyDrawer" aria-expanded="false"
                      class="inline-flex items-center gap-1 font-body text-mono-md text-deep-moss hover:underline">
                      <span data-design-text-token="mono-md">Access rules</span>
                      <span id="policyChevron" class="material-symbols-outlined text-[16px]">expand_more</span>
                    </button>
                  </div>
                  <div id="policyDrawer" hidden
                    class="pt-gutter-xs border-t border-light-outline-variant font-body text-body-sm text-light-on-surface-variant"
                    data-design-text-token="body-sm">
                    Sessions lock automatically after 30 minutes of inactivity. Accounts lock after 5 failed attempts;
                    only Active accounts may sign in.
                  </div>
                </div>

                <button type="submit" id="loginSubmitBtn"
                  class="mt-gutter-xs w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 bg-deep-moss text-on-deep-moss hover:bg-moss-olive disabled:opacity-60 rounded font-label text-label-lg transition-colors duration-[120ms] ease-out">
                  <span class="material-symbols-outlined text-[18px]">login</span>
                  <span id="loginBtnLabel" data-design-text-token="label-lg">Log In</span>
                </button>
              </form>
            </div>

            <!-- Footer Links: Frame 2 Registration -->
            <div
              class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
              <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">New to
                AgriSphere?</span>
              <a href="register.php" id="registerLink"
                class="inline-flex items-center gap-1 font-label text-label-lg text-deep-moss hover:underline transition-colors duration-[120ms] ease-out"
                data-design-text-token="label-lg">
                <span>Request an account</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
              </a>
            </div>
          </section>

          <img class="login-illustration" src="assets/images/image.png" width="1024" height="1024"
            alt="AgriSphere Integrated Enterprise System showing its seven functional areas around a connected farm.">

        </div>


      </div>
    </main>

    <!-- Editorial Footer -->
    <footer class="bg-limestone border-t border-light-outline-variant py-gutter-md">
      <div
        class="max-w-[1280px] mx-auto px-page-margin flex flex-col sm:flex-row items-center justify-center gap-gutter-sm">
        <span class="font-mono text-mono-md text-light-on-surface-variant" data-design-text-token="mono-md">©
          2026-2027 AgriSphere | All Rights Reserved</span>
      </div>
    </footer>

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
function bindLogin(form) {
  const { username, password } = form.elements;
  const banner = $('#loginBanner');
  const label = $('#loginBtnLabel');
  const drawer = $('#policyDrawer');
  const toggle = $('#policyToggleBtn');
  toggle.onclick = () => {
    drawer.hidden = !drawer.hidden;
    toggle.setAttribute('aria-expanded', String(!drawer.hidden));
    $('#policyChevron').textContent = drawer.hidden ? 'expand_more' : 'expand_less';
  };
  username.oninput = () => {
    const id = username.value.trim().toLowerCase();
    $('#identityBadge').hidden = !(id.endsWith('@agrisphere.org') || id === 'evance');
    $('#usernameError').hidden = true;
  };
  password.oninput = () => { $('#passwordError').hidden = true; };
  password.onkeyup = (event) => { $('#capsWarning').hidden = !event.getModifierState('CapsLock'); };
  password.onblur = () => { $('#capsWarning').hidden = true; };
  form.oninput = () => { banner.hidden = true; };
  function showError(message) {
    $('#bannerText').textContent = message;
    banner.classList.add('error', 'border-light-error');
    banner.hidden = false;
  }
  form.onsubmit = (event) => {
    event.preventDefault();
    const identifier = username.value.trim();
    $('#usernameError').hidden = !!identifier;
    $('#passwordError').hidden = !!password.value;
    if (!identifier || !password.value) {
      showError('Enter your username or email and password.');
      (identifier ? password : username).focus();
      return;
    }
    run(async () => {
      banner.hidden = true;
      label.textContent = 'Verifying...';
      let result;
      try {
        result = await api('login', { identifier, password: password.value });
      } catch (error) {
        showError(error.message);
        return;
      } finally {
        label.textContent = 'Log In';
      }
      ss.mode = result.scope;
      if (result.scope === 'full') await signedIn();
      else await render(result.scope === 'setup' ? '01f' : '01b');
    });
  };
}
async function startPage() {
  const { f } = prepareForm(currentPage);
  const session = await api('session').catch(() => null);
  if (session?.scope === 'full') return signedIn();
  if (session) {
    ss.mode = session.scope;
    return render(session.scope === 'setup' ? '01f' : '01b');
  }
  bindLogin(f);
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
