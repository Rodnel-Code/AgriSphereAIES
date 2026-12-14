<?php
declare(strict_types=1);
$page = '06';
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
  <div id="root" aria-busy="true" data-screen="06" style="visibility:hidden">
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
              
              <h1 class="font-display text-display-lg uppercase text-on-moss-olive" data-design-text-token="display-lg">Technician Scheduling</h1>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm" role="tablist">
              <button type="button" data-tab="assignment" class="sched-tab px-gutter-md py-1.5 rounded-full bg-sprout-tint text-on-sprout-tint font-label text-label-lg" data-design-text-token="label-lg">Assignment</button>
              <button type="button" data-tab="hr" class="sched-tab px-gutter-md py-1.5 rounded-full bg-deep-moss text-on-deep-moss font-label text-label-lg" data-design-text-token="label-lg">HR Records</button>
              <button type="button" data-tab="calendar" class="sched-tab action">Assignment Calendar</button>
              <button type="button" data-tab="visits" class="sched-tab px-gutter-md py-1.5 rounded-full bg-deep-moss text-on-deep-moss font-label text-label-lg" data-design-text-token="label-lg">My Visits</button>
            </div>
          </div>
        </section>

        <!-- Tab 1: Assignment -->
        <section id="tabCalendar" hidden class="py-gutter-xl px-page-margin"></section>
        <section id="tabAssignment" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] flex flex-col gap-gutter-lg">
            <div id="scheduleQueue"></div>

            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Technician</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Availability &amp; Attendance</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Qualifications</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant" data-design-text-token="mono-md">Vehicle Status</th>
                    <th class="py-3 px-4 font-mono text-mono-md uppercase text-light-on-surface-variant text-right" data-design-text-token="mono-md">Schedule</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Tab 2: HR Records -->
        <section id="tabHr" hidden="" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm" data-design-text-token="headline-md">HR Attendance, Leave &amp; Qualifications</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm">Technician *</label>
                <select class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm"></select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm">Attendance / Leave *</label>
                <select class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm"></select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm">Qualification</label>
                <input type="text" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm">
              </div>
            </div>
            <button type="button" data-msg="HR record updated and synced with Assignment tab." class="sched-act self-start px-gutter-lg py-2 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg">Save HR Record</button>
          </div>
        </section>

        <!-- Tab 3: My Visits -->
        <section id="tabVisits" hidden="" class="flex-1 bg-limestone py-gutter-xl px-page-margin">
          <div class="max-w-[1060px] bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md uppercase text-on-limestone border-b border-light-outline-variant pb-gutter-sm" data-design-text-token="headline-md">Submit Technician Service Report</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm">Assigned Ticket *</label>
                <select class="px-3 py-2 border border-light-outline-variant rounded font-mono text-mono-md"></select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-sm">Parts Used</label>
                <input type="text" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm">
              </div>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label class="font-label text-label-sm">Work Done &amp; Result *</label>
              <textarea rows="2" class="px-3 py-2 border border-light-outline-variant rounded font-body text-body-sm"></textarea>
            </div>
            <button type="button" data-msg="Service report submitted — ticket marked Completed in SCR-05." class="sched-act self-start px-gutter-lg py-2 bg-deep-moss text-on-deep-moss rounded font-label text-label-lg">Submit Service Report</button>
          </div>
        </section>
      </main>
    </div>

    <div id="scr06Toast" hidden="" class="fixed bottom-6 right-6 z-40 px-gutter-md py-gutter-sm bg-deep-moss text-on-deep-moss border border-sprout-tint/40 rounded font-label text-label-lg flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[18px] text-sprout-tint">check_circle</span>
      <span id="scr06ToastText" data-design-text-token="label-lg"></span>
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
async function assignment(ticket) {
  await load('skills technicians assets');
  edit(
    'Schedule ' + ticket.code,
    { estimated_minutes: 'number', 'skill_ids?': 'text' },
    async (d) => {
      const skill_ids = d.skill_ids ? d.skill_ids.split(',').map(Number) : [];
      await api('requirements', { estimated_minutes: d.estimated_minutes, skill_ids }, ticket.id);
      const { suggestion: s } = await api('suggest', undefined, ticket.id);
      if (!s)
        return popup(
          'No eligible slot',
          el('p', 'Check shifts, leave, required skills, vehicle maintenance and existing visits.'),
        );
      popup(
        'Confirm suggested visit',
        el('p', find('technicians', s.technician_id).full_name + ' · ' + name('assets', s.vehicle_id)),
        el('p', s.starts_at + ' – ' + s.ends_at + ' UTC'),
        act('Assign', 'assign', ticket.id, s),
      );
    },
    { estimated_minutes: ticket.estimated_minutes || 60 },
  );
  $('form', modal).prepend(
    el(
      'p',
      'Required skills (comma-separated IDs): ' +
      (arr('skills')
        .map((x) => x.id + ' ' + x.name)
        .join(', ') || 'None registered'),
    ),
  );
}
function schedulingQueue(panel, hr, manage, visits) {
  panel.replaceChildren();
  const conflicts = visits.filter((visit) => visit.conflict_flagged);
  if (conflicts.length) {
    const alert = el('details', '', 'schedule-alert');
    alert.append(el('summary', 'Schedule conflicts (' + conflicts.length + ')'));
    for (const visit of conflicts)
      alert.append(el('p', [visit.ticket, visit.starts_at + ' UTC', visit.conflict_reason].filter(Boolean).join(' · ')));
    panel.append(alert);
  }
  if (hr) {
    if (!conflicts.length) panel.append(el('p', 'No schedule conflicts.'));
    return;
  }

  const overdue = arr('assets').filter((a) => a.flag === 'overdue' && a.asset_type === 'vehicle');
  if (overdue.length) {
    const maintenance = el('div', '', 'schedule-maintenance');
    maintenance.append(el('strong', 'Overdue vehicle maintenance (' + overdue.length + ')'),
      el('span', overdue.map((a) => a.code).join(', ')), btn('Open maintenance', () => render('09')));
    panel.append(maintenance);
  }

  const tickets = arr('tickets').filter((ticket) => ticket.state === 'ready');
  const heading = el('h2', 'Awaiting Technician Assignment');
  heading.append(el('span', String(tickets.length)));
  panel.append(heading);
  if (!tickets.length) {
    panel.append(el('p', 'No repairs waiting for assignment.'));
    return;
  }

  const grid = el('div', '', 'schedule-grid');
  for (const ticket of tickets) {
    const card = btn('', () => {
      if (manage) return assignment(ticket);
      popup(ticket.code, el('p', [ticket.customer, ticket.branch].filter(Boolean).join(' · ')),
        el('p', ticket.equipment_model || ticket.serial_no), el('p', ticket.problem));
    }, 'schedule-card');
    card.append(el('strong', ticket.customer || ticket.branch || 'Repair request'),
      el('span', ticket.equipment_model || ticket.problem || ticket.serial_no, 'schedule-description'),
      el('code', ticket.code), el('span', manage ? 'Assign technician →' : 'View details →', 'schedule-link'));
    grid.append(card);
  }
  panel.append(grid);
  if (tickets.length > 6) {
    const toggle = btn('', () => display(!expanded));
    let expanded = false;
    function display(all) {
      expanded = all;
      Array.from(grid.children).slice(6).forEach((card) => card.hidden = !all);
      toggle.textContent = all ? 'Show fewer' : 'Show all ' + tickets.length + ' tickets';
      toggle.setAttribute('aria-expanded', String(all));
    }
    display(false);
    panel.append(toggle);
  }
}

function visitLog(visits, manage) {
  const log = box('Visits · UTC');
  log.classList.add('visit-log');
  const labels = ['Repair ticket', 'Start (UTC)', 'Vehicle', 'Status', 'Conflict'];
  if (manage) {
    labels.push('Action');
    log.classList.add('can-unassign');
  }
  const heading = el('div', '', 'visit-row visit-heading');
  for (const label of labels) heading.append(el('span', label));
  log.append(heading);

  const rows = visits.map((visit) => {
    const row = el('div', '', 'visit-row');
    const conflict = visit.conflict_flagged
      ? el('span', visit.conflict_reason || 'Schedule conflict', 'badge-pill badge-warranty-unverified')
      : 'None';
    const values = [visit.ticket, visit.starts_at, visit.vehicle, badge(visit.state), conflict];
    if (manage) values.push(visit.state === 'assigned' && act('Unassign', 'unassign', visit.id));
    values.forEach((value, i) => {
      const cell = el('div');
      cell.append(el('span', labels[i], 'visit-label'), value || '—');
      row.append(cell);
    });
    return row;
  });
  paginateList(log, rows);
  return log;
}

// Calendar dates and the visit log use the same UTC clock.
function assignmentCalendar(visits, personal) {
  const panel = $('#tabCalendar');
  const title = el('h2');
  title.setAttribute('aria-live', 'polite');
  const week = el('div', '', 'assignment-week');
  const events = visits.filter(v => v.state !== 'cancelled');
  if (!personal) {
    for (const leave of arr('leave_periods')) {
      if (leave.state === 'approved') events.push({ ...leave, leave: true });
    }
  }
  events.sort((a, b) => a.starts_at.localeCompare(b.starts_at));
  const dateKey = d => d.toISOString().slice(0, 10);
  const day = 86400000;
  let monday;
  function draw(date) {
    const today = dateKey(new Date());
    monday = Date.parse(dateKey(date)) - ((date.getUTCDay() + 6) % 7) * day;
    title.textContent = dateKey(new Date(monday)) + ' to ' + dateKey(new Date(monday + 6 * day)) + ' · UTC';
    week.replaceChildren();
    for (let i = 0; i < 7; i++) {
      const d = new Date(monday + i * day);
      const key = dateKey(d);
      const column = el('section', '', 'assignment-day');
      if (key === today) column.setAttribute('aria-current', 'date');
      column.append(el('h3', d.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', timeZone: 'UTC' })));
      for (const event of events) {
        // Include overnight visits and leave on every day they overlap.
        if (event.starts_at.slice(0, 10) > key || event.ends_at <= key + ' 00:00:00') continue;
        const who = personal ? 'My visit' : event.full_name || find('technicians', event.technician_id).full_name || 'Unassigned';
        const conflict = +event.conflict_flagged && ['assigned', 'started'].includes(event.state);
        const what = event.leave ? 'Approved leave' : event.ticket + ' · ' + label(event.state);
        const time = event.starts_at.slice(0, 10) < key ? 'Continues' : event.starts_at.slice(11, 16);
        const item = btn('', () => popup(what, el('p', who), el('p', event.starts_at + ' – ' + event.ends_at + ' UTC'),
          el('p', event.vehicle || ''), el('p', conflict ? event.conflict_reason || 'Schedule conflict' : '')), 'assignment-event');
        item.append(el('strong', time + ' · ' + who), el('span', what));
        if (conflict) item.append(el('strong', 'Conflict', 'error'));
        column.append(item);
      }
      if (column.children.length === 1) column.append(el('p', 'No assignments'));
      week.append(column);
    }
  }
  panel.append(title, line(btn('Previous week', () => draw(new Date(monday - 7 * day))),
    btn('Today', () => draw(new Date())), btn('Next week', () => draw(new Date(monday + 7 * day)))), week);
  draw(new Date());
}

async function startPage() {
  if (can('audit')) return summary();
  const hr = can('hr'),
    field = can('field'),
    manage = can('manage');
  tabs(field ? ['visits', 'calendar'] : hr ? ['hr', 'assignment', 'calendar'] : ['assignment', 'calendar']);
  text('#tabAssignment th:last-child', 'Schedule');
  const needed = ['visits'];
  if (!field) needed.push('technicians', 'skills', 'attendance', 'technician_skills', 'leave_periods', 'technician_shifts');
  if (!field && !hr) needed.push('tickets', 'assets');
  await load(needed.join(' '));
  const v = arr('visits');
  assignmentCalendar(v, field);
  if (!field) {
    schedulingQueue($('#scheduleQueue'), hr, manage, v);
    table(
      0,
      arr('technicians').map((t) => {
        const mine = (n) => arr(n).filter((x) => x.technician_id === t.id);
        return [
          t.full_name,
          mine('attendance')[0]?.status || 'No attendance',
          mine('technician_skills')
            .map((x) => name('skills', x.skill_id))
            .join(', ') || '—',
          mine('visits')[0]?.vehicle || '—',
          line(
            btn('Schedule', () =>
              popup(
                t.full_name,
                ...[...mine('technician_shifts'), ...mine('leave_periods'), ...mine('visits')].map((x) =>
                  el('p', (x.state || 'Shift') + ' · ' + x.starts_at + ' – ' + x.ends_at),
                ),
              ),
            ),
            hr && btn('Edit', () => edit('Technician', { employee_id: active('employees') }, (d) => save('technicians', d, t.id, 'PATCH'), t)),
            hr && btn('Archive', () => save('technicians', {}, t.id, 'DELETE')),
          ),
        ];
      }),
    );
    $('#tabAssignment>div').append(visitLog(v, manage));
  }
  if (hr) {
    await load('employees');
    const [tech, state, skill] = formFields('#tabHr');
    options(tech, active('technicians'), 'Technician');
    options(state, [
      ['present', 'Present'],
      ['absent', 'Absent'],
      ['approved', 'Approved leave'],
      ['shift', 'Shift'],
      ['skill', 'Qualification'],
    ]);
    const sk = convert(skill, arr('skills'), 'Skill');
    const area = $('#tabHr>div');
    area.append(
      line(
        btn('Add technician', () =>
          edit('Technician', { employee_id: active('employees') }, (d) => save('technicians', d)),
        ),
        btn('Add skill', () => edit('Qualification', { name: 'text' }, (d) => save('skills', d))),
      ),
    );
    click($('#tabHr>div>button'), () => {
      const technician_id = +tech.value;
      if (!technician_id || !state.value) throw Error('Choose a technician and record type.');
      if (state.value === 'skill') {
        if (!sk.value) throw Error('Choose a qualification.');
        return edit(
          'Qualification',
          { valid_from: 'date', 'valid_until?': 'date', 'renewal_on?': 'date' },
          (d) => save('technician_skills', { technician_id, skill_id: +sk.value, ...d }),
        );
      }
      if (['approved', 'shift'].includes(state.value))
        return edit(label(state.value), { starts_at: 'datetime-local', ends_at: 'datetime-local' }, (d) =>
          save(state.value === 'shift' ? 'technician_shifts' : 'leave_periods', {
            technician_id,
            state: 'approved',
            ...d,
          }),
        );
      edit('Attendance', { work_date: 'date' }, (d) => {
        const old = arr('attendance').find(
          (x) => x.technician_id === technician_id && x.work_date === d.work_date,
        );
        return save(
          'attendance',
          { technician_id, status: state.value, ...d },
          old?.id,
          old ? 'PATCH' : 'POST',
        );
      });
    });
    area.append(
      box(
        'Approved leave',
        ...arr('leave_periods')
          .filter((x) => x.state === 'approved')
          .map((x) =>
            line(
              find('technicians', x.technician_id).full_name,
              x.starts_at,
              x.ends_at,
              btn('Cancel leave', () => save('leave_periods', { state: 'cancelled' }, x.id, 'PATCH')),
            ),
          ),
      ),
      box(
        'Technician shifts',
        ...arr('technician_shifts').map((x) =>
          line(
            find('technicians', x.technician_id).full_name,
            x.starts_at,
            x.ends_at,
            btn('Edit', () =>
              edit(
                'Shift',
                { starts_at: 'datetime-local', ends_at: 'datetime-local' },
                (d) => save('technician_shifts', d, x.id, 'PATCH'),
                { starts_at: x.starts_at.replace(' ', 'T').slice(0, 16), ends_at: x.ends_at.replace(' ', 'T').slice(0, 16) },
              ),
            ),
            btn('Delete', () => save('technician_shifts', {}, x.id, 'DELETE')),
          ),
        ),
      ),
      box(
        'Qualifications',
        ...arr('technician_skills').map((x) =>
          line(
            find('technicians', x.technician_id).full_name,
            name('skills', x.skill_id),
            x.valid_from + (x.valid_until ? ' → ' + x.valid_until : ''),
            btn('Edit', () =>
              edit(
                'Qualification',
                { valid_from: 'date', 'valid_until?': 'date', 'renewal_on?': 'date' },
                (d) => save('technician_skills', d, x.id, 'PATCH'),
                x,
              ),
            ),
            btn('Remove', () => save('technician_skills', {}, x.id, 'DELETE')),
          ),
        ),
      ),
    );
  } else $('#tabHr').remove();
  if (field) {
    const [visit, parts, result] = formFields('#tabVisits');
    options(
      visit,
      v.filter((x) => x.state === 'started').map((x) => [x.id, x.ticket + ' · ' + x.customer]),
      'Started visit',
    );
    $('#tabVisits').prepend(
      box(
        'My visits · UTC',
        ...v.map((x) =>
          line(
            x.ticket,
            x.customer,
            x.starts_at,
            x.vehicle,
            badge(x.state),
            x.state === 'assigned' && act('Start visit', 'start_visit', x.id),
          ),
        ),
      ),
    );
    click($('#tabVisits>div:last-child>button'), () =>
      save('report', { parts_used: parts.value, work_result: result.value }, +visit.value),
    );
  } else $('#tabVisits').remove();
}

run(() => render(currentPage, new URLSearchParams(location.search).get('tab')));
  </script>
</body>
</html>
