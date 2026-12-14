<?php
declare(strict_types=1);
$page = '02';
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
  <div id="root" aria-busy="true" data-screen="02" style="visibility:hidden">
<div class="min-h-[1024px] flex flex-col bg-limestone text-on-limestone" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Top Editorial Band (matches SCR-01 shell) -->
    <?php require __DIR__.'/../app/account-header.php'; ?>

    <!-- Main Centered Registration Stage -->
    <main class="flex-1 flex flex-col items-center justify-center px-page-margin py-section">
      <div class="w-full max-w-[680px] flex flex-col gap-gutter-lg">

        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-lg" aria-labelledby="regHeading">
          <div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-md">
            
            <h1 id="regHeading" class="font-display text-display-lg uppercase text-on-limestone" data-design-text-token="display-lg">
              Request an Account
            </h1>
            <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">An administrator will verify your employee ID and approve your role before you can sign in.</p>
          </div>

          <!-- Status Banner -->
          <div id="regBanner" hidden="" role="alert" class="p-gutter-md border rounded flex items-start gap-gutter-sm">
            <span id="regBannerIcon" class="material-symbols-outlined text-[18px] mt-0.5">info</span>
            <span id="regBannerText" class="font-body text-body-sm" data-design-text-token="body-sm"></span>
          </div>

          <!-- Registration Form -->
          <form action="register.php" method="post" id="regForm" novalidate="" class="flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <!-- Full Name -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="fullName" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Full name <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <input id="fullName" required name="fullName" type="text" autocomplete="name" placeholder="Enter your full name" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                <span id="errFullName" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Full name is required.</span>
              </div>

              <!-- Employee ID -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="employeeId" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Employee ID <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <input id="employeeId" name="employeeId" type="text" readonly required aria-readonly="true" placeholder="Select your branch first" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                <span id="errEmployeeId" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Employee ID is assigned by branch.</span>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <!-- Gmail -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="workEmail" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Gmail <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <input id="workEmail" name="workEmail" type="email" autocomplete="email" placeholder="username@gmail.com" pattern="^[^@\s]+@gmail\.com$" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                <span id="errWorkEmail" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Enter a valid, unique username@gmail.com address.</span>
              </div>

              <!-- Username -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="username" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Username <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <input id="username" name="username" type="text" autocomplete="username" placeholder="4–30 chars, no spaces or @" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                <span id="errUsername" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">4–30 characters, no spaces or @.</span>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <!-- Password -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="password" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Password <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                  <input id="password" name="password" type="password" autocomplete="new-password" placeholder="At least 15 characters" class="w-full pl-3 pr-11 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                  <button type="button" data-toggle="password" aria-label="Show password" class="pwd-toggle absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-light-on-surface-variant hover:text-deep-moss transition-colors duration-[120ms] ease-out">
                    <span class="material-symbols-outlined text-[18px]">visibility</span>
                  </button>
                </div>
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">At least 15 characters. A passphrase with spaces is allowed. Common passwords are not accepted.</span>
                <span id="errPassword" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">At least 15 characters. A passphrase with spaces is allowed. Common passwords are not accepted.</span>
              </div>

              <!-- Confirm Password -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="confirmPassword" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Confirm password <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                  <input id="confirmPassword" name="confirmPassword" type="password" autocomplete="new-password" placeholder="Re-enter password" class="w-full pl-3 pr-11 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone placeholder:text-light-on-surface-variant focus:border-deep-moss focus:ring-0">
                  <button type="button" data-toggle="confirmPassword" aria-label="Show confirm password" class="pwd-toggle absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-light-on-surface-variant hover:text-deep-moss transition-colors duration-[120ms] ease-out">
                    <span class="material-symbols-outlined text-[18px]">visibility</span>
                  </button>
                </div>
                <span id="errConfirmPassword" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Passwords must match.</span>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <!-- Requested Role (System Administrator and Authorized Management excluded per spec) -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="requestedRole" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Requested role <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <select id="requestedRole" name="requestedRole" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone focus:border-deep-moss focus:ring-0"></select>
                <span id="errRole" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Select a requested role.</span>
              </div>

              <!-- Branch or Location -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="branch" class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                  Branch or location <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <select id="branch" name="branch" class="w-full px-3 py-2.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-on-limestone focus:border-deep-moss focus:ring-0"></select>
                <span id="errBranch" hidden="" class="font-body text-body-sm text-light-error" data-design-text-token="body-sm">Select your branch or location.</span>
              </div>
            </div>

            <div class="pt-gutter-sm flex flex-col sm:flex-row items-center justify-between gap-gutter-md border-t border-light-outline-variant">
              <a href="login.php" id="backToLoginLink" class="inline-flex items-center gap-1.5 font-label text-label-lg text-deep-moss hover:underline transition-colors duration-[120ms] ease-out" data-design-text-token="label-lg">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Back to Login</span>
              </a>

              <button type="submit" id="submitRegBtn" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-2.5 bg-deep-moss text-on-deep-moss hover:bg-moss-olive disabled:opacity-60 rounded font-label text-label-lg transition-colors duration-[120ms] ease-out">
                <span class="material-symbols-outlined text-[18px]">person_add</span>
                <span id="submitRegLabel" aria-live="polite" data-design-text-token="label-lg">Submit Request</span>
              </button>
            </div>
          </form>
        </section>

      </div>
    </main>

    <!-- Editorial Footer -->
    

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
  const number = $('#employeeId');
  const locationField = $('#branch');
  let o = await api('options&registration=1');
  function assignEmployeeId() {
    const selected = o.branches.find(b => Number(b.id) === Number(locationField.value));
    number.value = selected?.employee_no || '';
    locationField.setCustomValidity(selected && !number.value ? 'No employee IDs available for this branch. Contact an administrator.' : '');
  }
  options($('#requestedRole'), o.roles, 'Select role');
  options($('#branch'), o.branches, 'Select branch');
  locationField.onchange = assignEmployeeId;
  assignEmployeeId();
  submit(f, async () => {
    if (!number.value) throw Error('Select your branch to receive an employee ID.');
    const status = $('#submitRegLabel');
    // Show the pending request immediately, and remove the preview on failure.
    const branch = $('#branch').selectedOptions[0].textContent;
    const summary = el('p', 'Request: ' + [number.value, $('#fullName').value.trim(), branch].join(' / ') + ' - Pending review', 'font-body text-body-sm');
    summary.setAttribute('role', 'status');
    $('#submitRegBtn').parentElement.before(summary);
    status.textContent = 'Submitting request...';
    try {
      const result = await api('register', {
        full_name: $('#fullName').value,
        employee_no: number.value,
        employee_token: o.branches.find(b => Number(b.id) === Number(locationField.value)).employee_token,
        work_email: $('#workEmail').value,
        username: $('#username').value,
        password: $('#password').value,
        confirm: $('#confirmPassword').value,
        role_id: +$('#requestedRole').value,
        branch_id: +$('#branch').value,
      });
      number.value = result.employee_no;
      ss.pageMessage = result.employee_no + ' submitted for administrator review.';
    } catch (error) {
      summary.remove();
      status.textContent = 'Submit Request';
      if (error.status === 409 && error.message.startsWith('Employee ID')) {
        o = await api('options&registration=1');
        assignEmployeeId();
        throw Error(error.message + ' Review the new ID before submitting again.');
      }
      throw error;
    }
    await render('01');
  });
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
