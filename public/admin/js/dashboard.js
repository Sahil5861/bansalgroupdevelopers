/* ==========================================================
   admin/js/dashboard.js : analytics (Chart.js) + widgets
   Numbers are demo data generated in the browser.
   ========================================================== */
$(function () {
  'use strict';
  var C = { navy: '#233b55', sea: '#5f8f96', mint: '#bfe3d9', sand: '#e3cfa8', gold: '#c99a2e', line: '#e6eef0', muted: '#62758a' };
  Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
  Chart.defaults.font.size = 12;
  Chart.defaults.color = C.muted;

  /* deterministic pseudo-random so the demo looks stable */
  function rng(seed) { return function () { seed = (seed * 9301 + 49297) % 233280; return seed / 233280; }; }
  function series(n, base, amp, seed) {
    var r = rng(seed), out = [];
    for (var i = 0; i < n; i++) { out.push(Math.max(0, Math.round(base + Math.sin(i / 2.3) * amp * .6 + (r() - .5) * amp + i * (base * .012)))); }
    return out;
  }
  function labels(period) {
    var out = [], now = new Date(), step = period === 90 ? 7 : 1, n = period === 90 ? 13 : period;
    for (var i = n - 1; i >= 0; i--) {
      var d = new Date(now.getFullYear(), now.getMonth(), now.getDate() - i * step);
      out.push(d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }));
    }
    return out;
  }
  function dataFor(period) {
    var n = period === 90 ? 13 : period, k = period === 90 ? 7 : 1;
    return { labels: labels(period), inq: series(n, 5 * k, 5 * k, period + 3), view: series(n, 3 * k, 3 * k, period + 11) };
  }
  var sum = function (a) { return a.reduce(function (x, y) { return x + y; }, 0); };

  /* ---- line chart ---- */
  var ctx = document.getElementById('lineChart').getContext('2d');
  function grad(h, c1, c2) { var g = ctx.createLinearGradient(0, 0, 0, h); g.addColorStop(0, c1); g.addColorStop(1, c2); return g; }
  var line = new Chart(ctx, {
    type: 'line',
    data: { labels: [], datasets: [
      { label: 'Inquiries', data: [], borderColor: C.navy, backgroundColor: grad(290, 'rgba(35,59,85,.22)', 'rgba(35,59,85,0)'), fill: true, tension: .38, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5 },
      { label: 'Viewings booked', data: [], borderColor: C.sea, backgroundColor: 'rgba(95,143,150,0)', tension: .38, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5, borderDash: [6, 5] }
    ] },
    options: {
      responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
      plugins: { legend: { display: false }, tooltip: { backgroundColor: C.navy, padding: 10, cornerRadius: 8, titleFont: { weight: '700' } } },
      scales: { x: { grid: { display: false }, ticks: { maxTicksLimit: 7 } }, y: { beginAtZero: true, grid: { color: C.line }, border: { display: false }, ticks: { maxTicksLimit: 5 } } }
    }
  });

  function setPeriod(p) {
    var d = dataFor(p);
    line.data.labels = d.labels; line.data.datasets[0].data = d.inq; line.data.datasets[1].data = d.view;
    line.update();
    countTo('#stInq', sum(d.inq)); countTo('#stView', sum(d.view));
    $('#stInqD').text((6 + p % 7) + '%'); $('#stViewD').text((3 + p % 5) + '%');
  }
  function countTo(sel, target) {
    var $e = $(sel);
    $({ n: +$e.data('n') || 0 }).animate({ n: target }, { duration: 700, step: function (v) { $e.text(Math.round(v).toLocaleString()); }, complete: function () { $e.text(target.toLocaleString()).data('n', target); } });
  }
  $('#period button').on('click', function () {
    $('#period button').removeClass('active'); $(this).addClass('active');
    setPeriod(+$(this).data('p'));
  });
  setPeriod(30);

  /* ---- doughnut ---- */
  var stat = [{ l: 'Published', v: 18, c: C.navy }, { l: 'Draft', v: 5, c: C.sand }, { l: 'Sold', v: 7, c: C.sea }, { l: 'Rented', v: 4, c: C.mint }];
  new Chart(document.getElementById('donut'), {
    type: 'doughnut',
    data: { labels: stat.map(function (s) { return s.l; }), datasets: [{ data: stat.map(function (s) { return s.v; }), backgroundColor: stat.map(function (s) { return s.c; }), borderWidth: 3, borderColor: '#fff', hoverOffset: 6 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false }, tooltip: { backgroundColor: C.navy, cornerRadius: 8 } } }
  });
  $('#donutLegend').html(stat.map(function (s) { return '<span><i class="dot" style="background:' + s.c + '"></i>' + s.l + ' <b>' + s.v + '</b></span>'; }).join(''));

  /* ---- bar chart ---- */
  new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: { labels: ['Duck', 'Corolla', 'Nags Head', 'Kitty Hawk', 'S. Shores'], datasets: [
      { label: 'For sale', data: [14, 9, 12, 7, 10], backgroundColor: C.navy, borderRadius: 6, maxBarThickness: 22 },
      { label: 'For rent', data: [9, 12, 6, 10, 4], backgroundColor: C.mint, borderRadius: 6, maxBarThickness: 22 }
    ] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } }, tooltip: { backgroundColor: C.navy, cornerRadius: 8 } },
      scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: C.line }, border: { display: false }, ticks: { maxTicksLimit: 5 } } } }
  });

  /* ---- inquiry status bars ---- */
  [{ l: 'New', v: 42 }, { l: 'Contacted', v: 33 }, { l: 'Viewing booked', v: 17 }, { l: 'Closed', v: 8 }].forEach(function (r, i) {
    $('#statusBars').append('<div class="prog-row"><div class="top"><span>' + r.l + '</span><b>' + r.v + '%</b></div><div class="prog"><i data-w="' + r.v + '" style="background:' + [C.navy, C.sea, C.gold, C.mint][i] + '"></i></div></div>');
  });
  setTimeout(function () { $('#statusBars .prog i').each(function () { $(this).css('width', $(this).data('w') + '%'); }); }, 250);

  /* ---- recent inquiries ---- */
  var inq = [
    ['Miller family', 'Sea Glass Cottage', 'New', 'danger', 'Today', 0],
    ['Sarah & James', 'The Dune House', 'Contacted', 'info', 'Yesterday', 1],
    ['Daniel Ortiz', 'Heron Point Villa', 'Viewing booked', 'warn', '2 days ago', 2],
    ['The Bennett family', 'Saltwater & Sunshine', 'Closed', 'ok', '3 days ago', 3],
    ['Priya Nair', 'Marsh Light House', 'New', 'danger', '4 days ago', 4]
  ];
  $('#inqBody').html(inq.map(function (r) {
    var ini = r[0].replace(/[^A-Za-z ]/g, '').split(' ').map(function (x) { return x[0]; }).join('').slice(0, 2).toUpperCase();
    return '<tr><td><div class="who"><span class="av c' + r[5] + '">' + UI.esc(ini) + '</span><div><b>' + UI.esc(r[0]) + '</b><small>' + r[4] + '</small></div></div></td><td>' + UI.esc(r[1]) + '</td><td><span class="bdg ' + r[3] + '">' + r[2] + '</span></td></tr>';
  }).join(''));

  /* ---- upcoming tasks (shared store) ---- */
  function renderTasks() {
    var list = Store.upcoming(5);
    $('#miniTasks').html(list.length ? list.map(function (t) {
      var late = Store.isLate(t), p = Store.priorities[t.priority], pr = Store.person(t.assignees[0]);
      return '<div class="mini-task"><span class="dot" style="background:' + p.color + '"></span><div class="tt"><b>' + UI.esc(t.title) + '</b><small>' + UI.esc(t.project) + ' &middot; <span style="' + (late ? 'color:var(--c-danger);font-weight:700' : '') + '">' + (t.due ? (late ? 'Overdue ' : 'Due ') + UI.date.fmt(t.due) : 'No due date') + '</span></small></div>' +
        (pr ? '<span class="av av-sm c' + pr.c + '" title="' + UI.esc(pr.name) + '">' + pr.init + '</span>' : '') + '</div>';
    }).join('') : '<div class="empty"><i class="bi bi-check2-circle"></i>All caught up. No open tasks.</div>');
    var all = Store.all(), done = all.filter(function (t) { return t.status === 'done'; }).length;
    $('#stTasks').text(all.length - done);
    $('#taskPct').text(all.length ? Math.round(done / all.length * 100) + '% done' : '0% done');
  }
  renderTasks();

  /* quick add from the dashboard uses the same reusable popup form as the tasks page */
  $('#quickAdd').on('click', function () {
    if (window.TaskForm) { TaskForm.open({}, function () { renderTasks(); $('.js-open-tasks').text(Store.all().filter(function (t) { return t.status !== 'done'; }).length); }); }
  });
});
