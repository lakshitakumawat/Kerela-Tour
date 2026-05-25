<?php
// ─── Top-level variables consumed by admin_layout.php ────────────────────────
$pageTitle    = $pageTitle    ?? 'Analytics';
$pageSubtitle = $pageSubtitle ?? 'Website Traffic & Visitor Insights';
?>

<!-- ═══════════════════════════════════════════════════════════════════════════
     ANALYTICS DASHBOARD — Kerala Tours
     ═══════════════════════════════════════════════════════════════════════════ -->

<!-- ── Inline styles scoped to this page ─────────────────────────────────── -->
<style>
/* ─── CSS Variables (light theme default) ─────────────────────────── */
:root {
  --an-bg:         #f8f9fc;
  --an-card:       #ffffff;
  --an-border:     #e9ecef;
  --an-text:       #2d3748;
  --an-muted:      #718096;
  --an-badge-bg:   #edf2ff;
  --an-badge-txt:  #4263eb;
  --an-chart-grid: rgba(0,0,0,.06);
  --an-shadow:     0 2px 12px rgba(0,0,0,.06);
  --an-shadow-lg:  0 4px 24px rgba(0,0,0,.10);
  --an-pulse:      #22c55e;
}
[data-an-dark="1"] {
  --an-bg:         #111827;
  --an-card:       #1f2937;
  --an-border:     #374151;
  --an-text:       #f1f5f9;
  --an-muted:      #94a3b8;
  --an-badge-bg:   #1e3a5f;
  --an-badge-txt:  #60a5fa;
  --an-chart-grid: rgba(255,255,255,.08);
  --an-shadow:     0 2px 12px rgba(0,0,0,.3);
  --an-shadow-lg:  0 4px 24px rgba(0,0,0,.4);
}

/* ─── Layout Helpers ────────────────────────────────────────────────── */
.an-wrap { background:var(--an-bg); min-height:100%; padding-bottom:2rem; transition:background .3s; }
.an-card  { background:var(--an-card); border:1px solid var(--an-border); border-radius:12px; box-shadow:var(--an-shadow); transition:background .3s,border .3s; }
.an-card-header { padding:1rem 1.25rem; border-bottom:1px solid var(--an-border); display:flex; align-items:center; justify-content:space-between; }
.an-card-title  { font-size:.9rem; font-weight:600; color:var(--an-text); margin:0; }
.an-card-body   { padding:1.25rem; }
.an-text  { color:var(--an-text) !important; }
.an-muted { color:var(--an-muted) !important; }

/* ─── Toolbar ───────────────────────────────────────────────────────── */
.an-toolbar { display:flex; align-items:center; flex-wrap:wrap; gap:.5rem; margin-bottom:1.5rem; }
.an-range-btn { padding:.35rem .85rem; border-radius:20px; font-size:.8rem; font-weight:500; border:1.5px solid var(--an-border); background:var(--an-card); color:var(--an-muted); cursor:pointer; transition:all .2s; }
.an-range-btn:hover,.an-range-btn.active { background:#4263eb; border-color:#4263eb; color:#fff; }
.an-dark-btn  { padding:.35rem .75rem; border-radius:20px; font-size:.8rem; border:1.5px solid var(--an-border); background:var(--an-card); color:var(--an-muted); cursor:pointer; transition:all .2s; }
.an-dark-btn:hover { border-color:#6366f1; color:#6366f1; }
.an-refresh-badge { display:flex; align-items:center; gap:.35rem; font-size:.75rem; color:var(--an-muted); }
.an-pulse-dot { width:8px; height:8px; border-radius:50%; background:var(--an-pulse); animation:anPulse 2s infinite; }
@keyframes anPulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.4)} }

/* ─── KPI Cards ─────────────────────────────────────────────────────── */
.an-kpi { border-radius:12px; padding:1.2rem 1.25rem; display:flex; align-items:center; gap:1rem; box-shadow:var(--an-shadow); background:var(--an-card); border:1px solid var(--an-border); transition:transform .2s,box-shadow .2s; }
.an-kpi:hover { transform:translateY(-2px); box-shadow:var(--an-shadow-lg); }
.an-kpi-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
.an-kpi-num  { font-size:1.6rem; font-weight:700; line-height:1.1; color:var(--an-text); }
.an-kpi-lbl  { font-size:.75rem; color:var(--an-muted); margin-top:.15rem; }
.an-kpi-trend{ font-size:.72rem; font-weight:600; margin-top:.25rem; }
.an-kpi-trend.up   { color:#22c55e; }
.an-kpi-trend.down { color:#ef4444; }
.an-kpi-trend.neu  { color:var(--an-muted); }
.icon-blue   { background:#dbeafe; color:#3b82f6; }
.icon-green  { background:#dcfce7; color:#22c55e; }
.icon-purple { background:#ede9fe; color:#8b5cf6; }
.icon-orange { background:#ffedd5; color:#f97316; }
.icon-red    { background:#fee2e2; color:#ef4444; }
.icon-teal   { background:#ccfbf1; color:#14b8a6; }
[data-an-dark="1"] .icon-blue   { background:#1e3a5f; }
[data-an-dark="1"] .icon-green  { background:#14532d; }
[data-an-dark="1"] .icon-purple { background:#3b0764; }
[data-an-dark="1"] .icon-orange { background:#431407; }
[data-an-dark="1"] .icon-red    { background:#450a0a; }
[data-an-dark="1"] .icon-teal   { background:#134e4a; }

/* ─── Chart containers ──────────────────────────────────────────────── */
.an-chart-wrap { position:relative; }
.an-chart-wrap canvas { max-width:100%; }

/* ─── Progress bar rows (top pages) ────────────────────────────────── */
.an-page-row { margin-bottom:.75rem; }
.an-page-url { font-size:.8rem; color:var(--an-text); font-weight:500; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:280px; }
.an-page-bar { height:6px; border-radius:4px; background:#e0e7ff; margin-top:.3rem; }
.an-page-bar-fill { height:100%; border-radius:4px; background:linear-gradient(90deg,#4263eb,#7c3aed); transition:width .6s ease; }
.an-page-views { font-size:.78rem; color:var(--an-muted); }

/* ─── Realtime feed ─────────────────────────────────────────────────── */
.an-rt-item { display:flex; align-items:flex-start; gap:.75rem; padding:.5rem 0; border-bottom:1px solid var(--an-border); font-size:.78rem; }
.an-rt-item:last-child { border-bottom:0; }
.an-rt-icon { width:28px; height:28px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:.7rem; flex-shrink:0; }
.an-rt-page { color:var(--an-text); font-weight:500; }
.an-rt-meta { color:var(--an-muted); margin-top:.1rem; }

/* ─── Geo table ─────────────────────────────────────────────────────── */
.an-geo-bar { height:8px; border-radius:4px; background:#e0e7ff; min-width:60px; display:inline-block; vertical-align:middle; }
.an-geo-fill{ height:100%; border-radius:4px; background:linear-gradient(90deg,#4263eb,#06b6d4); }

/* ─── Spinner ───────────────────────────────────────────────────────── */
.an-spinner { text-align:center; padding:2rem; color:var(--an-muted); }
.an-spinner i { font-size:1.5rem; animation:spin 1s linear infinite; }
@keyframes spin { to{transform:rotate(360deg)} }

/* ─── Responsive tweaks ─────────────────────────────────────────────── */
@media(max-width:576px) {
  .an-kpi-num { font-size:1.3rem; }
  .an-toolbar { gap:.35rem; }
}
</style>

<div class="an-wrap">

  <!-- ── Toolbar ──────────────────────────────────────────────────────────── -->
  <div class="an-toolbar">
    <span class="fw-semibold me-1" style="font-size:.85rem;color:var(--an-muted);">Range:</span>
    <button class="an-range-btn active" data-range="7">7 Days</button>
    <button class="an-range-btn active-check" data-range="30">30 Days</button>
    <button class="an-range-btn" data-range="90">90 Days</button>
    <div class="ms-auto d-flex align-items-center gap-2 flex-wrap">
      <div class="an-refresh-badge" id="refreshBadge">
        <div class="an-pulse-dot"></div>
        <span id="lastRefreshed">Live</span>
      </div>
      <button class="an-dark-btn" id="darkToggle" title="Toggle dark mode">
        <i class="fas fa-moon"></i>
      </button>
      <a href="<?= base_url('/admin/analytics/export?days=30') ?>" id="exportBtn"
         class="btn btn-sm btn-outline-success" style="font-size:.78rem;border-radius:20px;">
        <i class="fas fa-file-csv me-1"></i>Export CSV
      </a>
    </div>
  </div>

  <!-- ── KPI Cards ─────────────────────────────────────────────────────────── -->
  <div class="row g-3 mb-4" id="kpiRow">
    <div class="col-6 col-xl-2">
      <div class="an-kpi">
        <div class="an-kpi-icon icon-blue"><i class="fas fa-users"></i></div>
        <div>
          <div class="an-kpi-num" id="kpiVisits">–</div>
          <div class="an-kpi-lbl">Today's Sessions</div>
          <div class="an-kpi-trend neu" id="kpiVisitsTrend"></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-2">
      <div class="an-kpi">
        <div class="an-kpi-icon icon-green"><i class="fas fa-user-check"></i></div>
        <div>
          <div class="an-kpi-num" id="kpiUnique">–</div>
          <div class="an-kpi-lbl">Unique Visitors</div>
          <div class="an-kpi-trend neu" id="kpiUniqueTrend"></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-2">
      <div class="an-kpi">
        <div class="an-kpi-icon icon-purple"><i class="fas fa-file-alt"></i></div>
        <div>
          <div class="an-kpi-num" id="kpiPV">–</div>
          <div class="an-kpi-lbl">Page Views</div>
          <div class="an-kpi-trend neu"></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-2">
      <div class="an-kpi">
        <div class="an-kpi-icon icon-orange"><i class="fas fa-sign-out-alt"></i></div>
        <div>
          <div class="an-kpi-num" id="kpiBounce">–</div>
          <div class="an-kpi-lbl">Bounce Rate</div>
          <div class="an-kpi-trend neu"></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-2">
      <div class="an-kpi">
        <div class="an-kpi-icon icon-teal"><i class="fas fa-clock"></i></div>
        <div>
          <div class="an-kpi-num" id="kpiDuration">–</div>
          <div class="an-kpi-lbl">Avg Duration</div>
          <div class="an-kpi-trend neu"></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-2">
      <div class="an-kpi">
        <div class="an-kpi-icon icon-red"><i class="fas fa-circle" style="color:#22c55e;font-size:.7rem;"></i></div>
        <div>
          <div class="an-kpi-num" id="kpiActive">–</div>
          <div class="an-kpi-lbl">Active (5 min)</div>
          <div class="an-kpi-trend up" id="kpiActiveSub"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Row 2: Traffic Trend + Sources ───────────────────────────────────── -->
  <div class="row g-3 mb-3">
    <!-- Traffic Trend Chart -->
    <div class="col-lg-8">
      <div class="an-card h-100">
        <div class="an-card-header">
          <h6 class="an-card-title"><i class="fas fa-chart-line me-2 text-primary"></i>Traffic Trend</h6>
          <div class="d-flex gap-2" style="font-size:.75rem;">
            <span class="badge" style="background:#3b82f6;border-radius:4px;">Sessions</span>
            <span class="badge" style="background:#22c55e;border-radius:4px;">Unique</span>
          </div>
        </div>
        <div class="an-card-body an-chart-wrap" style="height:280px;">
          <canvas id="trafficChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Traffic Sources -->
    <div class="col-lg-4">
      <div class="an-card h-100">
        <div class="an-card-header">
          <h6 class="an-card-title"><i class="fas fa-project-diagram me-2 text-warning"></i>Traffic Sources</h6>
        </div>
        <div class="an-card-body">
          <div class="an-chart-wrap" style="height:190px;">
            <canvas id="sourcesChart"></canvas>
          </div>
          <div id="sourcesLegend" class="mt-2"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Row 3: Devices + Browsers + OS ───────────────────────────────────── -->
  <div class="row g-3 mb-3">
    <div class="col-lg-4">
      <div class="an-card h-100">
        <div class="an-card-header">
          <h6 class="an-card-title"><i class="fas fa-mobile-alt me-2 text-info"></i>Device Types</h6>
        </div>
        <div class="an-card-body">
          <div class="an-chart-wrap" style="height:200px;">
            <canvas id="devicesChart"></canvas>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="an-card h-100">
        <div class="an-card-header">
          <h6 class="an-card-title"><i class="fas fa-globe me-2 text-success"></i>Browsers</h6>
        </div>
        <div class="an-card-body">
          <div class="an-chart-wrap" style="height:200px;">
            <canvas id="browsersChart"></canvas>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="an-card h-100">
        <div class="an-card-header">
          <h6 class="an-card-title"><i class="fas fa-laptop me-2 text-secondary"></i>Operating Systems</h6>
        </div>
        <div class="an-card-body">
          <div class="an-chart-wrap" style="height:200px;">
            <canvas id="osChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Row 4: Top Pages + Real-time ─────────────────────────────────────── -->
  <div class="row g-3 mb-3">
    <!-- Top Pages -->
    <div class="col-lg-7">
      <div class="an-card h-100">
        <div class="an-card-header">
          <h6 class="an-card-title"><i class="fas fa-fire me-2 text-danger"></i>Top Pages</h6>
          <span class="badge bg-secondary" style="font-size:.7rem;">by views</span>
        </div>
        <div class="an-card-body" id="topPagesBody">
          <div class="an-spinner"><i class="fas fa-spinner"></i></div>
        </div>
      </div>
    </div>

    <!-- Real-time Panel -->
    <div class="col-lg-5">
      <div class="an-card h-100">
        <div class="an-card-header">
          <h6 class="an-card-title">
            <span class="an-pulse-dot me-2" style="display:inline-block;"></span>
            Real-time Activity
          </h6>
          <span class="badge" id="rtActiveBadge"
                style="background:#22c55e;font-size:.72rem;border-radius:20px;">0 active</span>
        </div>
        <div class="an-card-body" style="max-height:320px;overflow-y:auto;" id="realtimeFeed">
          <div class="an-spinner"><i class="fas fa-spinner"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Row 5: Geography + Recent Sessions ───────────────────────────────── -->
  <div class="row g-3 mb-3">
    <!-- Geography -->
    <div class="col-lg-5">
      <div class="an-card">
        <div class="an-card-header">
          <h6 class="an-card-title"><i class="fas fa-map-marker-alt me-2 text-danger"></i>Top Countries</h6>
        </div>
        <div class="an-card-body p-0">
          <div id="geoTableBody" style="max-height:340px;overflow-y:auto;">
            <div class="an-spinner"><i class="fas fa-spinner"></i></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Sessions -->
    <div class="col-lg-7">
      <div class="an-card">
        <div class="an-card-header">
          <h6 class="an-card-title"><i class="fas fa-list-ul me-2"></i>Recent Sessions</h6>
        </div>
        <div class="an-card-body p-0" style="overflow-x:auto;">
          <div id="recentSessionsBody">
            <div class="an-spinner"><i class="fas fa-spinner"></i></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div><!-- /an-wrap -->

<!-- ─── Scripts ────────────────────────────────────────────────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function($) {
  'use strict';

  // ── State ──────────────────────────────────────────────────────────────────
  let currentRange = 30;
  let refreshTimer  = null;
  let isDark        = localStorage.getItem('an_dark') === '1';

  const CHART_COLORS = {
    blue:   '#3b82f6', green:  '#22c55e', purple: '#8b5cf6',
    orange: '#f97316', red:    '#ef4444', teal:   '#14b8a6',
    indigo: '#6366f1', pink:   '#ec4899', yellow: '#eab308',
  };
  const PALETTE = Object.values(CHART_COLORS);
  const SOURCE_COLORS = {
    direct:   '#3b82f6', organic:  '#22c55e', referral: '#f97316',
    social:   '#8b5cf6', email:    '#14b8a6', paid:     '#ef4444',
  };

  // ── Chart instances ────────────────────────────────────────────────────────
  let trafficChart, sourcesChart, devicesChart, browsersChart, osChart;

  // ── Dark mode ──────────────────────────────────────────────────────────────
  function applyDark() {
    if (isDark) {
      document.body.closest('[data-an-dark]')?.setAttribute('data-an-dark', '1') ||
      document.querySelector('.an-wrap')?.setAttribute('data-an-dark', '1');
      document.querySelector('.an-wrap').setAttribute('data-an-dark', '1');
      $('#darkToggle').html('<i class="fas fa-sun"></i>');
    } else {
      document.querySelector('.an-wrap').removeAttribute('data-an-dark');
      $('#darkToggle').html('<i class="fas fa-moon"></i>');
    }
    updateChartsTheme();
  }

  function chartDefaults() {
    const textColor = isDark ? '#94a3b8' : '#718096';
    const gridColor = isDark ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.06)';
    Chart.defaults.color       = textColor;
    Chart.defaults.borderColor = gridColor;
  }

  function updateChartsTheme() {
    chartDefaults();
    [trafficChart, sourcesChart, devicesChart, browsersChart, osChart].forEach(c => c?.update());
  }

  // ── Helpers ────────────────────────────────────────────────────────────────
  function fmtDate(d) {
    const dt = new Date(d);
    return dt.toLocaleDateString('en-US', { month:'short', day:'numeric' });
  }

  function deviceIcon(type) {
    return { desktop:'fa-desktop', mobile:'fa-mobile-alt', tablet:'fa-tablet-alt' }[type] || 'fa-globe';
  }

  function sourceColor(src) { return SOURCE_COLORS[src] || '#94a3b8'; }

  function animNum(el, to) {
    const from = parseInt(el.textContent) || 0;
    const diff = to - from;
    const steps = 20;
    let step = 0;
    const t = setInterval(() => {
      step++;
      el.textContent = Math.round(from + (diff * step / steps));
      if (step >= steps) { clearInterval(t); el.textContent = to; }
    }, 16);
  }

  // ── Overview KPIs ──────────────────────────────────────────────────────────
  function loadOverview() {
    $.getJSON('<?= base_url('/admin/analytics/overview') ?>', function(d) {
      animNum(document.getElementById('kpiVisits'),   d.today_visits);
      animNum(document.getElementById('kpiUnique'),   d.unique_visitors);
      animNum(document.getElementById('kpiPV'),       d.page_views);
      $('#kpiBounce').text(d.bounce_rate + '%');
      $('#kpiDuration').text(d.avg_duration);
      animNum(document.getElementById('kpiActive'),   d.active_users);

      const c = d.visit_change;
      const el = $('#kpiVisitsTrend');
      if (c > 0)      el.html('<i class="fas fa-arrow-up me-1"></i>' + c + '% vs yesterday').removeClass('down neu').addClass('up');
      else if (c < 0) el.html('<i class="fas fa-arrow-down me-1"></i>' + Math.abs(c) + '% vs yesterday').removeClass('up neu').addClass('down');
      else            el.text('Same as yesterday').removeClass('up down').addClass('neu');

      $('#kpiActiveSub').text('All-time: ' + d.total_all_time.toLocaleString());
      $('#lastRefreshed').text('Updated ' + new Date().toLocaleTimeString());
    });
  }

  // ── Traffic Chart ──────────────────────────────────────────────────────────
  function loadTrafficChart() {
    $.getJSON('<?= base_url('/admin/analytics/chart') ?>?range=' + currentRange, function(d) {
      const labels = d.labels.map(fmtDate);
      const ctx = document.getElementById('trafficChart').getContext('2d');

      if (trafficChart) { trafficChart.destroy(); }

      trafficChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [
            {
              label: 'Sessions',
              data: d.visits,
              borderColor: CHART_COLORS.blue,
              backgroundColor: 'rgba(59,130,246,.12)',
              borderWidth: 2.5,
              pointRadius: 3,
              pointHoverRadius: 6,
              fill: true,
              tension: .4,
            },
            {
              label: 'Unique Visitors',
              data: d.unique,
              borderColor: CHART_COLORS.green,
              backgroundColor: 'rgba(34,197,94,.07)',
              borderWidth: 2,
              pointRadius: 2,
              pointHoverRadius: 5,
              fill: true,
              tension: .4,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: { mode:'index', intersect:false },
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: isDark ? '#1f2937' : '#fff',
              titleColor: isDark ? '#f1f5f9' : '#1e293b',
              bodyColor: isDark ? '#94a3b8' : '#64748b',
              borderColor: isDark ? '#374151' : '#e2e8f0',
              borderWidth: 1,
              padding: 12,
              cornerRadius: 8,
            },
          },
          scales: {
            x: { grid:{ display:false }, ticks:{ maxTicksLimit:8, font:{ size:11 } } },
            y: { beginAtZero:true, grid:{ color: isDark?'rgba(255,255,255,.06)':'rgba(0,0,0,.05)' }, ticks:{ font:{ size:11 } } },
          },
        },
      });
    });
  }

  // ── Sources Chart ──────────────────────────────────────────────────────────
  function loadSources() {
    $.getJSON('<?= base_url('/admin/analytics/sources') ?>?days=' + currentRange, function(data) {
      const labels = data.map(r => r.source.charAt(0).toUpperCase() + r.source.slice(1));
      const vals   = data.map(r => parseInt(r.count));
      const colors = data.map(r => sourceColor(r.source));

      if (sourcesChart) sourcesChart.destroy();
      sourcesChart = new Chart(document.getElementById('sourcesChart'), {
        type: 'doughnut',
        data: { labels, datasets: [{ data: vals, backgroundColor: colors, borderWidth: 0, hoverOffset: 8 }] },
        options: {
          responsive: true, maintainAspectRatio: false, cutout: '70%',
          plugins: { legend: { display:false }, tooltip: { callbacks: {
            label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' sessions'
          }}},
        },
      });

      // Legend
      const total = vals.reduce((a,b) => a+b, 0);
      let html = '';
      data.forEach((r, i) => {
        const pct = total > 0 ? Math.round(vals[i]/total*100) : 0;
        html += `<div class="d-flex align-items-center justify-content-between mb-1" style="font-size:.78rem;">
          <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:${colors[i]};margin-right:6px;"></span>${labels[i]}</span>
          <span class="fw-semibold" style="color:var(--an-text)">${pct}%</span>
        </div>`;
      });
      if (!data.length) html = '<p class="text-muted" style="font-size:.8rem;">No data yet</p>';
      $('#sourcesLegend').html(html);
    });
  }

  // ── Devices / Browsers / OS Charts ────────────────────────────────────────
  function loadDevices() {
    $.getJSON('<?= base_url('/admin/analytics/devices') ?>?days=' + currentRange, function(d) {
      // Devices doughnut
      const devLabels = d.devices.map(r => r.device_type.charAt(0).toUpperCase()+r.device_type.slice(1));
      const devVals   = d.devices.map(r => parseInt(r.count));
      const devColors = [CHART_COLORS.blue, CHART_COLORS.green, CHART_COLORS.orange];

      if (devicesChart) devicesChart.destroy();
      devicesChart = new Chart(document.getElementById('devicesChart'), {
        type: 'doughnut',
        data: { labels: devLabels, datasets: [{ data: devVals, backgroundColor: devColors, borderWidth: 0, hoverOffset: 8 }] },
        options: {
          responsive: true, maintainAspectRatio: false, cutout: '65%',
          plugins: { legend: { position:'bottom', labels:{ font:{ size:11 }, boxWidth:10, padding:8 } } },
        },
      });

      // Browsers horizontal bar
      const brLabels = d.browsers.map(r => r.browser || 'Unknown');
      const brVals   = d.browsers.map(r => parseInt(r.count));
      if (browsersChart) browsersChart.destroy();
      browsersChart = new Chart(document.getElementById('browsersChart'), {
        type: 'bar',
        data: {
          labels: brLabels,
          datasets: [{
            data: brVals,
            backgroundColor: PALETTE,
            borderRadius: 6, borderSkipped: false,
          }],
        },
        options: {
          indexAxis: 'y', responsive: true, maintainAspectRatio: false,
          plugins: { legend:{ display:false }, tooltip: { callbacks: { label: ctx => ' ' + ctx.parsed.x + ' sessions' } } },
          scales: { x: { beginAtZero:true, grid:{ display:false }, ticks:{ font:{ size:10 } } }, y:{ grid:{ display:false }, ticks:{ font:{ size:11 } } } },
        },
      });

      // OS horizontal bar
      const osLabels = d.os.map(r => r.os || 'Unknown');
      const osVals   = d.os.map(r => parseInt(r.count));
      if (osChart) osChart.destroy();
      osChart = new Chart(document.getElementById('osChart'), {
        type: 'bar',
        data: {
          labels: osLabels,
          datasets: [{
            data: osVals,
            backgroundColor: [CHART_COLORS.purple,CHART_COLORS.indigo,CHART_COLORS.teal,CHART_COLORS.pink,CHART_COLORS.yellow,CHART_COLORS.red],
            borderRadius: 6, borderSkipped: false,
          }],
        },
        options: {
          indexAxis: 'y', responsive: true, maintainAspectRatio: false,
          plugins: { legend:{ display:false } },
          scales: { x:{ beginAtZero:true, grid:{ display:false }, ticks:{ font:{ size:10 } } }, y:{ grid:{ display:false }, ticks:{ font:{ size:11 } } } },
        },
      });
    });
  }

  // ── Top Pages ──────────────────────────────────────────────────────────────
  function loadTopPages() {
    $.getJSON('<?= base_url('/admin/analytics/pages') ?>?days=' + currentRange + '&limit=10', function(data) {
      if (!data.length) {
        $('#topPagesBody').html('<p class="an-muted" style="font-size:.82rem;">No page views recorded yet.</p>');
        return;
      }
      const maxViews = data[0].views;
      let html = '';
      data.forEach((p, i) => {
        const pct = maxViews > 0 ? Math.round(p.views / maxViews * 100) : 0;
        const avgT = p.avg_time ? Math.round(p.avg_time) + 's' : '–';
        html += `<div class="an-page-row">
          <div class="d-flex justify-content-between align-items-center">
            <div class="an-page-url" title="${p.page_url}">${p.page_url}</div>
            <div class="d-flex gap-3 text-end flex-shrink-0">
              <span class="an-page-views">${parseInt(p.views).toLocaleString()} views</span>
              <span class="an-page-views">${avgT} avg</span>
            </div>
          </div>
          <div class="an-page-bar"><div class="an-page-bar-fill" style="width:${pct}%"></div></div>
        </div>`;
      });
      $('#topPagesBody').html(html);
    });
  }

  // ── Real-time Feed ─────────────────────────────────────────────────────────
  function loadRealtime() {
    $.getJSON('<?= base_url('/admin/analytics/realtime') ?>', function(d) {
      const count = d.active_users;
      $('#rtActiveBadge').text(count + ' active');
      $('#kpiActive').text(count);

      if (!d.recent_pages.length) {
        $('#realtimeFeed').html('<p class="an-muted p-2" style="font-size:.8rem;">No recent activity</p>');
        return;
      }
      let html = '';
      d.recent_pages.forEach(p => {
        const icon   = deviceIcon(p.device_type);
        const badge  = `<div class="an-rt-icon" style="background:${isDark?'#374151':'#f1f5f9'}"><i class="fas ${icon}" style="color:var(--an-muted)"></i></div>`;
        const time   = new Date(p.created_at).toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit'});
        const country = p.country ? ` · ${p.country}` : '';
        html += `<div class="an-rt-item">
          ${badge}
          <div>
            <div class="an-rt-page">${p.page_url}</div>
            <div class="an-rt-meta">${p.browser || 'Unknown'}${country} · ${time}</div>
          </div>
        </div>`;
      });
      $('#realtimeFeed').html(html);
    });
  }

  // ── Geography ──────────────────────────────────────────────────────────────
  function loadGeography() {
    $.getJSON('<?= base_url('/admin/analytics/geography') ?>?days=' + currentRange, function(data) {
      if (!data.length) {
        $('#geoTableBody').html('<p class="an-muted p-3" style="font-size:.82rem;">No geo data yet. Geo resolves asynchronously on first visit.</p>');
        return;
      }
      const maxV = data[0].visits;
      let html = '<table class="table table-sm mb-0" style="font-size:.8rem;"><thead><tr><th style="color:var(--an-muted);font-weight:500;">Country</th><th style="color:var(--an-muted);font-weight:500;">Sessions</th><th style="color:var(--an-muted);font-weight:500;width:120px;">Share</th></tr></thead><tbody>';
      data.forEach(r => {
        const pct = maxV > 0 ? Math.round(r.visits / maxV * 100) : 0;
        html += `<tr>
          <td style="color:var(--an-text)">${r.country}</td>
          <td style="color:var(--an-text)">${parseInt(r.visits).toLocaleString()}</td>
          <td><div class="an-geo-bar"><div class="an-geo-fill" style="width:${pct}%;height:100%"></div></div></td>
        </tr>`;
      });
      html += '</tbody></table>';
      $('#geoTableBody').html(html);
    });
  }

  // ── Recent Sessions ────────────────────────────────────────────────────────
  function loadRecentSessions() {
    $.getJSON('<?= base_url('/admin/analytics/recent') ?>', function(data) {
      if (!data.length) {
        $('#recentSessionsBody').html('<p class="an-muted p-3" style="font-size:.82rem;">No sessions yet.</p>');
        return;
      }
      let html = `<table class="table table-sm mb-0" style="font-size:.78rem;">
        <thead><tr>
          <th style="color:var(--an-muted);font-weight:500;">Time</th>
          <th style="color:var(--an-muted);font-weight:500;">Source</th>
          <th style="color:var(--an-muted);font-weight:500;">Entry Page</th>
          <th style="color:var(--an-muted);font-weight:500;">Pages</th>
          <th style="color:var(--an-muted);font-weight:500;">Device</th>
          <th style="color:var(--an-muted);font-weight:500;">Country</th>
        </tr></thead><tbody>`;

      data.forEach(r => {
        const srcColor = sourceColor(r.traffic_source);
        const srcLabel = r.traffic_source.charAt(0).toUpperCase() + r.traffic_source.slice(1);
        const bounce   = r.is_bounce == 1 ? '<span class="badge" style="background:#fee2e2;color:#ef4444;font-size:.65rem;">Bounce</span>' : '';
        const time     = new Date(r.created_at).toLocaleString('en-US',{month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'});
        html += `<tr>
          <td style="color:var(--an-muted)">${time}</td>
          <td><span class="badge" style="background:${srcColor}20;color:${srcColor};font-size:.68rem;">${srcLabel}</span></td>
          <td style="color:var(--an-text);max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${r.entry_page}">${r.entry_page}</td>
          <td style="color:var(--an-text)">${r.page_count} ${bounce}</td>
          <td style="color:var(--an-muted)"><i class="fas ${deviceIcon(r.device_type)} me-1"></i>${r.browser || '–'}</td>
          <td style="color:var(--an-muted)">${r.country || '–'}</td>
        </tr>`;
      });

      html += '</tbody></table>';
      $('#recentSessionsBody').html(html);
    });
  }

  // ── Load all ───────────────────────────────────────────────────────────────
  function loadAll() {
    loadOverview();
    loadTrafficChart();
    loadSources();
    loadDevices();
    loadTopPages();
    loadRealtime();
    loadGeography();
    loadRecentSessions();
  }

  // ── Auto-refresh (30s realtime, 60s full) ─────────────────────────────────
  function startRefresh() {
    clearInterval(refreshTimer);
    let tick = 0;
    refreshTimer = setInterval(function() {
      tick++;
      loadRealtime();
      loadOverview();
      if (tick % 2 === 0) {
        loadTopPages();
        loadRecentSessions();
      }
    }, 30000);
  }

  // ── Range buttons ──────────────────────────────────────────────────────────
  $('.an-range-btn').on('click', function() {
    $('.an-range-btn').removeClass('active');
    $(this).addClass('active');
    currentRange = parseInt($(this).data('range'));
    $('#exportBtn').attr('href', '<?= base_url('/admin/analytics/export') ?>?days=' + currentRange);
    loadTrafficChart();
    loadSources();
    loadDevices();
    loadTopPages();
    loadGeography();
    loadRecentSessions();
  });

  // ── Dark toggle ────────────────────────────────────────────────────────────
  $('#darkToggle').on('click', function() {
    isDark = !isDark;
    localStorage.setItem('an_dark', isDark ? '1' : '0');
    applyDark();
  });

  // ── Click tracking beacon ──────────────────────────────────────────────────
  document.addEventListener('click', function(e) {
    const rect = document.documentElement.getBoundingClientRect();
    const x    = parseFloat(((e.clientX / window.innerWidth) * 100).toFixed(2));
    const y    = parseFloat(((e.clientY / window.innerHeight) * 100).toFixed(2));
    navigator.sendBeacon && navigator.sendBeacon(
      '<?= base_url('/analytics/click') ?>',
      JSON.stringify({
        page_url: window.location.pathname,
        x, y,
        tag:  e.target.tagName,
        text: (e.target.innerText || '').substring(0, 60),
      })
    );
  }, { passive: true });

  // ── Init ───────────────────────────────────────────────────────────────────
  $(document).ready(function() {
    applyDark();
    chartDefaults();
    // Default: 30-day range pre-selected
    $('.an-range-btn[data-range="30"]').addClass('active').siblings().removeClass('active');
    currentRange = 30;
    loadAll();
    startRefresh();
  });

})(jQuery);
</script>
