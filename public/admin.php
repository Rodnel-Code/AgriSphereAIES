<?php
declare(strict_types=1);
$page = '10';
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
<body
  class="bg-limestone text-on-limestone font-body antialiased selection:bg-sprout-tint selection:text-on-sprout-tint">
  <?php require __DIR__.'/../app/skeleton.php'; ?>
  <div id="root" aria-busy="true" data-screen="10" style="visibility:hidden">
<div class="min-h-[1024px] flex flex-col bg-limestone text-on-limestone"
    data-stitch-vh="min-h-[1024px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-limestone border-b border-light-outline-variant">
      <div class="px-page-margin h-16 flex items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-md">
          <span class="w-7 h-7 bg-moss-olive text-on-moss-olive rounded flex items-center justify-center"><span
              class="material-symbols-outlined text-[18px]">eco</span></span>
          <div class="flex items-baseline gap-gutter-sm">
            <span class="font-headline text-headline-md tracking-tight text-deep-moss system-name"
              data-design-text-token="headline-md">AgriSphere Integrated Enterprise System</span>

          </div>
        </div>
        <div class="flex items-center gap-gutter-md"></div>
      </div>
    </header>

    <div class="flex-1 flex flex-col md:flex-row">
      <aside
        class="w-full md:w-64 shrink-0 bg-light-surface-container-low border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col justify-between">
        <div class="p-gutter-md flex flex-col gap-gutter-sm">
          <span class="px-gutter-sm font-mono text-mono-md uppercase text-light-on-surface-variant"
            data-design-text-token="mono-md">AIES Modules</span>
          <nav class="flex flex-col gap-1" data-link-class="flex items-center gap-gutter-sm px-gutter-md py-2 text-on-limestone hover:bg-light-surface-container-lowest rounded font-label text-label-lg"></nav>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant flex items-center justify-between">
          <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
            data-design-text-token="mono-md">Session</span>
          <span class="font-mono text-mono-md text-deep-moss tabular-nums" data-design-text-token="mono-md">30:00</span>
        </div>
      </aside>

      <main class="flex-1 flex flex-col pb-24">
        <section
          class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant py-gutter-lg px-page-margin">
          <div class="max-w-[1060px] flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">

              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">
                Administration &amp; Audit</h1>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm" role="tablist">
              <button type="button" data-tab="users"
                class="adm-tab px-gutter-md py-1.5 rounded-full bg-sprout-tint text-on-sprout-tint font-label text-label-lg"
                data-design-text-token="label-lg">User Management</button>
              <button type="button" data-tab="ref"
                class="adm-tab px-gutter-md py-1.5 rounded-full bg-deep-moss text-on-deep-moss font-label text-label-lg"
                data-design-text-token="label-lg">Reference Data</button>
              <button type="button" data-tab="audit"
                class="adm-tab px-gutter-md py-1.5 rounded-full bg-deep-moss text-on-deep-moss font-label text-label-lg"
                data-design-text-token="label-lg">Audit Log</button>
            </div>
          </div>
        </section>

        <!-- Tab 1: User Management -->
        <section id="tabUsers" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
              <div class="flex items-center gap-gutter-sm">
                <input type="search" placeholder="Search user or Employee ID..."
                  class="px-3 py-1.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-sm">
                <select
                  class="px-3 py-1.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md"></select>
              </div>
              <button type="button" data-msg="Create User dialog opened (allows privileged roles)."
                class="adm-act px-gutter-md py-1.5 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg">Create
                User</button>
            </div>

            <div
              class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant"
                      data-design-text-token="mono-md">User / Request</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant"
                      data-design-text-token="mono-md">Role &amp; Branch</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant"
                      data-design-text-token="mono-md">Status</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant text-right"
                      data-design-text-token="mono-md">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant"></tbody>
              </table>
            </div>

            <!-- Password Reset Verification & One-Time Temporary Password Panel -->
            <section id="tempPwdPanel"
              class="bg-light-surface-container-lowest border border-deep-moss rounded p-gutter-lg flex flex-col gap-gutter-md"
              aria-labelledby="tempPwdHeading">
              <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
                    data-design-text-token="mono-md">Password reset request</span>
                  <h2 id="tempPwdHeading" class="font-headline text-headline-md uppercase text-on-limestone"
                    data-design-text-token="headline-md">
                    Verify Identity &amp; Issue Temporary Password
                  </h2>
                </div>
                <span
                  class="px-2.5 py-0.5 rounded-full bg-sprout-tint text-on-sprout-tint font-mono text-mono-md uppercase self-start sm:self-center"
                  data-design-text-token="mono-md">Expires in 24h</span>
              </div>

              <!-- User Details Grid -->
              <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md p-gutter-md bg-light-surface-container-low border border-light-outline-variant rounded-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
                    data-design-text-token="mono-md">User &amp; Employee ID</span>
                  <span class="font-title text-title-md text-on-limestone" data-design-text-token="title-md"></span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
                    data-design-text-token="mono-md">Gmail</span>
                  <span class="font-mono text-mono-md text-on-limestone" data-design-text-token="mono-md"></span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
                    data-design-text-token="mono-md">Role &amp; Branch</span>
                  <span class="font-body text-body-sm text-on-limestone" data-design-text-token="body-sm"></span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"
                    data-design-text-token="mono-md">Accessible Gmail</span>
                  <span class="font-mono text-mono-md text-deep-moss break-all" data-design-text-token="mono-md"></span>
                </div>
              </div>

              <!-- Verification Checkboxes + Generate Button -->
              <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-lg">
                  <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                    <input id="companyIdCheckedChk" type="checkbox"
                      class="rounded border-light-outline text-deep-moss focus:ring-0">
                    <span class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                      Company ID checked
                    </span>
                  </label>
                  <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                    <input id="identityVerifiedChk" type="checkbox"
                      class="rounded border-light-outline text-deep-moss focus:ring-0">
                    <span class="font-label text-label-lg text-on-limestone" data-design-text-token="label-lg">
                      Identity verified
                    </span>
                  </label>
                </div>

                <button type="button" id="genTempPwdBtn" disabled=""
                  class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2 bg-deep-moss text-on-deep-moss hover:bg-moss-olive disabled:opacity-40 disabled:cursor-not-allowed rounded font-label text-label-lg transition-colors duration-[120ms] ease-out">
                  <span class="material-symbols-outlined text-[18px]">vpn_key</span>
                  <span data-design-text-token="label-lg">Generate Temporary Password</span>
                </button>
              </div>

              <!-- One-Time Password Reveal Box -->
              <div id="tempPwdResult" hidden=""
                class="p-gutter-md bg-light-surface-container-low border border-deep-moss rounded flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-md uppercase text-deep-moss"
                    data-design-text-token="mono-md">Temporary Password · Shown Once · Expires in 24 Hours</span>
                  <div class="flex items-center gap-gutter-sm">
                    <span id="generatedPwdValue"
                      class="font-mono text-title-lg text-on-limestone tracking-wide select-all"
                      data-design-text-token="title-lg"></span>
                  </div>
                  <span class="font-body text-body-sm text-light-on-surface-variant"
                    data-design-text-token="body-sm"></span>
                </div>
                <button type="button" id="copyTempPwdBtn"
                  class="shrink-0 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2 bg-sprout-tint text-on-sprout-tint hover:bg-light-primary-container rounded font-label text-label-lg transition-colors duration-[120ms] ease-out">
                  <span class="material-symbols-outlined text-[18px]">content_copy</span>
                  <span id="copyBtnLabel" data-design-text-token="label-lg">Copy</span>
                </button>
              </div>
            </section>
          </div>
        </section>

        <!-- Tab 2: Reference Data -->
        <section id="tabRef" hidden="" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg">
              <div class="font-mono text-mono-md uppercase text-light-on-surface-variant">Branches</div>
              <div class="font-display text-display-lg text-deep-moss"></div>
            </div>
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg">
              <div class="font-mono text-mono-md uppercase text-light-on-surface-variant">Products</div>
              <div class="font-display text-display-lg text-deep-moss"></div>
            </div>
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg">
              <div class="font-mono text-mono-md uppercase text-light-on-surface-variant">Customers</div>
              <div class="font-display text-display-lg text-deep-moss"></div>
            </div>
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg">
              <div class="font-mono text-mono-md uppercase text-light-on-surface-variant">Suppliers</div>
              <div class="font-display text-display-lg text-deep-moss"></div>
            </div>
          </div>
        </section>

        <!-- Tab 3: Audit Log -->
        <section id="tabAudit" hidden="" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div
            class="max-w-[1060px] bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                  <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant">Timestamp</th>
                  <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant">User &amp; Role
                  </th>
                  <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant">Action &amp;
                    Record</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-light-outline-variant font-mono text-mono-md"></tbody>
            </table>
          </div>
        </section>
      </main>
    </div>

    <div id="scr10Toast" hidden=""
      class="fixed bottom-6 right-6 z-40 px-gutter-md py-gutter-sm bg-deep-moss text-on-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[18px] text-sprout-tint">check_circle</span>
      <span id="scr10ToastText" data-design-text-token="label-lg"></span>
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
  const manage = can('admin');
  tabs(manage ? ['users', 'ref', 'audit'] : ['audit']);
  await load('audit_events');
  table(
    1,
    arr('audit_events').map((x) => [
      x.occurred_at,
      x.actor_label + ' · ' + (x.role_label || '—'),
      x.action_code + ' · ' + (x.record_key || x.screen),
    ]),
  );
  show('#tempPwdPanel', false);
  if (!manage) {
    $('#tabUsers').remove();
    $('#tabRef').remove();
    return;
  }
  await load('users registrations roles reset_requests employees products customers suppliers');
  await load('permissions role_permissions');
  const rolePerms = box('Role permissions');
  paginateList(rolePerms, arr('roles').map((r) => {
    const ids = arr('role_permissions').filter((x) => x.role_id === r.id).map((x) => x.permission_id);
    const codes = arr('permissions').filter((x) => ids.includes(x.id)).map((x) => x.code).sort();
    return line(el('strong', r.name), el('span', codes.join(' · ') || 'No permissions'));
  }));
  $('#tabAudit').append(rolePerms);
  const search = $('input[type=search]'),
    filter = options(
      $('#tabUsers select'),
      ['active', 'pending', 'locked', 'rejected', 'deactivated'].map((s) => [s, label(s)]),
      'All statuses',
    );
  const account = { role_id: arr('roles'), branch_id: active('branches') };
  click($('#tabUsers button'), () =>
    edit('Create user', { employee_no: 'text', username: 'text', work_email: 'email', ...account }, (d) =>
      save('create_user', d),
    ),
  );
  // Show requests alongside users without treating them as login accounts.
  const requestsOnly = arr('registrations')
    .filter(r => !r.user_id && ['pending','rejected'].includes(r.state))
    .map(r => ({...r, request: true, full_name: r.submitted_name, role: r.requested_role, branch_id: r.requested_branch_id}));
  function removalButton(x) {
    if (!['deactivated', 'rejected'].includes(x.state)) return null;
    return btn('Remove Information', async () => {
      const kind = x.request ? 'request' : 'user';
      const proof = await api('prepare_removal', {kind}, x.id);
      const warning = el('p', "Warning: Proceeding with this action will permanently delete this user's information, and all associated employee records will be gone. This action cannot be undone.", 'removal-warning');
      warning.setAttribute('role', 'alert');
      const confirm = btn('Confirm Removal (5s)', async () => {
        if (confirm.disabled || performance.now() < readyAt) return;
        confirm.disabled = true;
        confirm.textContent = 'Removing...';
        try {
          await api('remove_information', {kind, ...proof}, x.id);
        } catch (error) {
          confirm.textContent = 'Confirm Removal';
          confirm.disabled = false;
          throw error;
        }
        modal.close();
        await render('10', 'users');
        notify('Information permanently removed.');
      }, 'action remove-info');
      confirm.disabled = true;
      const cancel = btn('Cancel', () => modal.close());
      modal.replaceChildren(el('h2', 'Remove Information'), el('strong', x.full_name + ' / ' + x.employee_no),
        warning, line(cancel, confirm));
      modal.showModal();
      cancel.focus();
      const readyAt = performance.now() + 5000;
      let timeout;
      function countdown() {
        if (!modal.open || !modal.contains(confirm)) return;
        const left = Math.max(0, Math.ceil((readyAt - performance.now()) / 1000));
        confirm.textContent = left ? 'Confirm Removal (' + left + 's)' : 'Confirm Removal';
        confirm.disabled = left > 0;
        if (left) timeout = setTimeout(countdown, 1000);
      }
      modal.addEventListener('close', () => {
        clearTimeout(timeout);
        confirm.disabled = true;
        confirm.textContent = 'Confirm Removal (5s)';
      }, {once:true});
      countdown();
    }, 'action remove-info');
  }
  function draw() {
    table(
      0,
      [...arr('users'), ...requestsOnly]
        .filter(
          (x) =>
            (!filter.value || filter.value === x.state) &&
            [x.full_name, x.employee_no, x.username, x.work_email]
              .join(' ')
              .toLowerCase()
              .includes(search.value.toLowerCase()),
        )
        .map((x) => [
          line(el('strong', x.full_name + ' / ' + x.employee_no), el('span', [x.username, x.work_email].filter(Boolean).join(' / '))),
          x.role + ' · ' + name('branches', x.branch_id),
          badge(x.state),
          x.request ? (x.state === 'rejected'
            ? line(removalButton(x), btn('Reopen request', () => popup('Return request to pending review?',
                el('p', x.full_name + ' / ' + x.employee_no),
                el('p', 'Only approval adds the employee to Reference Data and enables sign-in.'),
                act('Return to pending', 'reopen_request', x.id))))
            : 'Awaiting admin review') : line(
            removalButton(x),
            x.state === 'locked' && act('Unlock', 'unlock', x.id),
            x.state === 'deactivated' && btn('Reactivate', () =>
              popup('Reactivate ' + x.full_name + '?',
                el('p', x.username + ' / ' + x.employee_no),
                el('p', 'This account can sign in again with its existing role and branch.'),
                act('Confirm reactivation', 'reactivate', x.id)),
            ),
            x.can_resend && act('Resend email', 'resend_account', x.id),
            x.state === 'active' &&
            btn('Change role', () => edit('Role and branch', account, (d) => save('role', d, x.id), x)),
            x.state === 'active' &&
            btn('Deactivate', () =>
              popup('Deactivate ' + x.full_name + '?', act('Confirm', 'deactivate', x.id)),
            ),
          ),
        ]),
    );
  }
  search.oninput = draw;
  filter.onchange = draw;
  draw();
  const registrations = arr('registrations').filter((x) => x.state === 'pending');
  const regQueue = box(
    'Pending account requests',
    ...registrations.map((x) => {
      const actions = el('div', '', 'request-actions');
      const state = badge('pending');
      actions.append(
        state,
        btn('Review & verify', () => {
          const approve = btn('Verify & approve (3s)', async () => {
            if (approve.disabled || performance.now() < readyAt) return;
            const previous = state.textContent;
            approve.disabled = true;
            state.textContent = 'Approving...';
            x.state = 'active';
            approve.textContent = 'Saving approval...';
            try {
              await save('approve', {}, x.id);
            } catch (error) {
              x.state = 'pending';
              state.textContent = previous;
              approve.disabled = false;
              approve.textContent = 'Verify & approve';
              throw error;
            }
          });
          approve.disabled = true;
          popup(
            'Verify account request',
            el('p', 'Full name: ' + x.submitted_name),
            el('p', 'Employee ID: ' + (x.employee_no || '—')),
            el('p', 'Username: ' + (x.username || '—')),
            el('p', 'Gmail: ' + (x.work_email || '—')),
            el('p', 'Requested: ' + x.requested_role + ' · ' + x.requested_branch),
            el(
              'p',
              x.employee_match
                ? 'Reference Data: ' + x.employee_name
                : 'Approval will add this employee to Reference Data.',
            ),
            line(
              approve,
              btn('Reject', () =>
                {
                  edit('Reject account request', { 'reason?': 'long' }, (d) => save('reject', d, x.id));
                  $('form button', modal).textContent = 'Confirm rejection';
                },
              ),
            ),
          );
          const readyAt = performance.now() + 3000;
          function countdown() {
            if (!modal.open || !modal.contains(approve)) return;
            const remaining = Math.ceil((readyAt - performance.now()) / 1000);
            approve.disabled = remaining > 0;
            approve.textContent = remaining > 0 ? 'Verify & approve (' + remaining + 's)' : 'Verify & approve';
            if (remaining > 0) setTimeout(countdown, 1000);
          }
          countdown();
        }),
      );
      const row = line(
        el(
          'span',
          [
            x.submitted_name + ' · ' + (x.employee_no || '—'),
            x.work_email || '—',
            x.requested_role + ' · ' + x.requested_branch,
          ].join(' · '),
          'request-info',
        ),
        actions,
      );
      row.classList.add('request-row');
      row.dataset.registration = x.id;
      return row;
    }),
    registrations.length ? '' : 'No pending account requests.',
  );
  $('#tempPwdPanel').before(regQueue);
  const requests = arr('reset_requests').filter((x) => x.state === 'pending');
  function verifyRequest(x) {
    const panel = $('#tempPwdPanel'),
      id = $('#companyIdCheckedChk'),
      identity = $('#identityVerifiedChk'),
      generate = $('#genTempPwdBtn');
    panel.hidden = false;
    show('#tempPwdResult', false);
    id.checked = identity.checked = false;
    id.disabled = identity.disabled = false;
    generate.disabled = true;
    const details = [
      x.submitted_name + ' · ' + x.employee_no,
      x.work_email,
      name('roles', x.role_id) + ' · ' + name('branches', x.branch_id),
      x.contact_email,
    ];
    all('#tempPwdPanel>div:nth-of-type(2)>div>span:last-child').forEach(
      (n, i) => (n.textContent = details[i]),
    );
    id.onchange = identity.onchange = () => (generate.disabled = !(id.checked && identity.checked));
    click(generate, async () => {
      const out = await api(
        'temporary',
        { request_id: x.id, id_checked: id.checked, identity_verified: identity.checked },
        x.user_id,
      );
      text('#generatedPwdValue', out.temporary_password);
      text(
        '#tempPwdResult [data-design-text-token="body-sm"]',
        'Hand over privately after identity verification. The user must change this password on first login.',
      );
      show('#tempPwdResult', true);
      generate.disabled = id.disabled = identity.disabled = true;
      click($('#copyTempPwdBtn'), async () => {
        await navigator.clipboard.writeText(out.temporary_password);
        text('#copyBtnLabel', 'Copied');
      });
      panel.append(btn('Done', () => render('10', 'users')));
    });
    panel.scrollIntoView({ block: 'center' });
  }
  const queue = box(
    'Password reset requests',
    ...requests.map((x) =>
      line(
        x.submitted_name,
        x.employee_no,
        x.contact_email,
        x.user_id ? btn('Issue temporary password', () => verifyRequest(x)) : 'No account match',
      ),
    ),
    requests.length ? '' : 'No pending requests.',
  );
  $('#tempPwdPanel').before(queue);
  // Jump to the specific task without performing the verification.
  if (ss.adminNotice) {
    const [kind, id] = ss.adminNotice.split(':');
    ss.removeItem('adminNotice');
    let target;
    if (kind === 'registration-10') {
      target = all('[data-registration]', regQueue).find(row => row.dataset.registration === id);
    } else if (kind === 'reset-10') {
      const index = requests.findIndex(r => String(r.id) === id);
      if (index >= 0) target = all('.line', queue)[index];
    } else {
      const user = arr('users').find(u => String(u.id) === id);
      if (user) {
        search.value = user.username;
        draw();
        target = $('#tabUsers tbody');
      }
    }
    if (target) requestAnimationFrame(() => {
      target.tabIndex = -1;
      target.focus({preventScroll:true});
      target.scrollIntoView({block:'center'});
    });
    else notify('This request is no longer pending or the account is unavailable.');
  }
  const base = { code: 'text', name: 'text' },
    contact = { ...base, 'email?': 'email', 'phone?': 'text' };
  const specs = {
    branches: { ...base, timezone_name: 'text' },
    products: {
      sku: 'text',
      name: 'text',
      category: 'text',
      unit: 'text',
      expiry_tracked: 'checkbox',
      serialized: 'checkbox',
      warranty_months: 'number',
    },
    customers: { ...contact, 'delivery_address?': 'long' },
    suppliers: contact,
    employees: { employee_no: 'text', full_name: 'text', branch_id: active('branches') },
  };
  const cards = $('#tabRef>div');
  cards.append(cards.firstElementChild.cloneNode(true));
  Object.entries(specs).forEach(([key, spec], i) => {
    const card = cards.children[i],
      title = label(key);
    card.firstElementChild.textContent = title;
    card.lastElementChild.textContent = active(key).length;
    card.role = 'button';
    card.tabIndex = 0;
    card.style.cursor = 'pointer';
    card.onkeydown = (e) => {
      if (e.key === 'Enter') card.click();
    };
    click(card, () =>
      popup(
        title,
        btn('Add', () => edit(title, spec, (d) => save(key, d))),
        ...active(key).map((x) =>
          line(
            key === 'employees' ? x.employee_no + ' - ' + x.full_name + ' (' + name('branches', x.branch_id) + ')' : x.name || x.full_name,
            btn('Edit', () => edit(title, spec, (d) => save(key, d, x.id, 'PATCH'), x)),
            btn('Archive', () =>
              popup(
                'Archive record?',
                btn('Confirm', () => save(key, {}, x.id, 'DELETE')),
              ),
            ),
          ),
        ),
      ),
    );
  });
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
