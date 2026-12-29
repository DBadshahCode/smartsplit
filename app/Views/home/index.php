<?php
/**
 * @var array{
 *     id: int,
 *     name: string,
 *     role: string,
 *     isLoggedIn: bool
 * } $currentUser
 * @var string $pageTitle
 */

$isAdmin = $currentUser['role'] === 'admin';
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?><?= $pageTitle ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Welcome Hero Banner -->
<div class="bg-brand-950 text-white rounded-2xl p-6 sm:p-7 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 shadow-[0_8px_28px_rgba(26,27,75,.18)]">
    <div>
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-brand-200 text-xs font-semibold mb-3">
            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
            <span><?= date('F Y') ?></span>
        </div>
        <h1 class="text-[24px] sm:text-[28px] font-extrabold tracking-[-0.03em] leading-tight m-0 text-white">
            Good <?php
                    $h = (int) date('H');
                    echo $h < 12 ? 'morning' : ($h < 17 ? 'afternoon' : 'evening');
                    ?>, <?= esc($currentUser['name']) ?>
        </h1>
        <p class="text-sm text-brand-200 mt-1.5 mb-0">
            Here's a quick snapshot of your shared expenses and monthly settlements.
        </p>
    </div>
    <div class="flex items-center gap-2.5 flex-wrap">
        <a href="<?= base_url('/expense') ?>" class="ss-btn ss-btn-primary no-underline whitespace-nowrap">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Expense</span>
        </a>
        <a href="<?= base_url('/finaldistribution') ?>"
            class="ss-btn no-underline whitespace-nowrap bg-white/10 text-white hover:bg-white/20">
            <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
            <span>Distribution</span>
        </a>
    </div>
</div>

<!-- Stat cards -->
<div id="dash-stats-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-7">

    <div class="ss-card stat-card border-t-2 border-t-brand-500">
        <div class="stat-card-head">
            <span class="stat-card-label">Total Expenses</span>
            <div class="stat-icon-box bg-brand-50">
                <i data-lucide="receipt" class="w-4 h-4 text-brand-600"></i>
            </div>
        </div>
        <div class="stat-value font-mono tabular-nums" id="stat-expenses">—</div>
        <div class="stat-caption">All recorded expenses</div>
    </div>

    <!-- This Month Expenses count — filtered by billing_month -->
    <div class="ss-card stat-card border-t-2 border-t-brand-400">
        <div class="stat-card-head">
            <span class="stat-card-label">This Month's Expenses</span>
            <div class="stat-icon-box bg-brand-50">
                <i data-lucide="calendar-range" class="w-4 h-4 text-brand-600"></i>
            </div>
        </div>
        <div class="stat-value font-mono tabular-nums" id="stat-month-count">—</div>
        <div class="stat-caption">Billing month: <span id="stat-month-label"><?= date('M Y') ?></span></div>
    </div>

    <?php if ($isAdmin): ?>
        <div class="ss-card stat-card">
            <div class="stat-card-head">
                <span class="stat-card-label">Total Users</span>
                <div class="stat-icon-box bg-surface-100">
                    <i data-lucide="users" class="w-4 h-4 text-surface-600"></i>
                </div>
            </div>
            <div class="stat-value font-mono tabular-nums" id="stat-users">—</div>
            <div class="stat-caption">Registered roommates</div>
        </div>
    <?php endif; ?>

    <div class="ss-card stat-card">
        <div class="stat-card-head">
            <span class="stat-card-label">Current Month</span>
            <div class="stat-icon-box bg-surface-100">
                <i data-lucide="calendar" class="w-4 h-4 text-surface-600"></i>
            </div>
        </div>
        <div class="stat-value text-[22px] tracking-[-0.02em]"><?= date('M Y') ?></div>
        <div class="stat-caption"><?= date('l, d F') ?></div>
    </div>

</div>

<!-- Bento Analytics Row -->
<div class="ss-card border-t-2 border-t-brand-500 mb-6" id="bento-analytics-card">
    <div class="ss-card-header flex items-center justify-between flex-wrap gap-2">
        <div>
            <h2 class="text-[15px] font-bold text-surface-900 m-0">Spending Breakdown</h2>
            <p class="text-[13px] text-surface-400 mt-0.5 mb-0">Current month spend by category</p>
        </div>
        <span id="analytics-month-total" class="text-sm font-bold font-mono tabular-nums text-brand-700 bg-brand-50 px-3 py-1 rounded-full">—</span>
    </div>
    <div class="ss-card-body p-5 flex flex-col sm:flex-row items-center gap-6">
        <div id="analytics-donut"
            class="w-32 h-32 rounded-full flex-shrink-0 flex items-center justify-center relative"
            style="background:conic-gradient(#e2e8f0 0% 100%);">
            <div class="w-20 h-20 rounded-full bg-white flex flex-col items-center justify-center text-center shadow-inner">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-surface-400">Total</span>
                <span id="analytics-donut-label" class="text-xs font-bold font-mono tabular-nums text-surface-900">—</span>
            </div>
        </div>
        <div id="analytics-legend" class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-surface-500">
            <span>Loading breakdown…</span>
        </div>
    </div>
</div>

<!-- Main grid -->
<div id="dashboard-grid" class="grid gap-5 items-start grid-cols-[1fr_300px]">

    <!-- Recent Expenses -->
    <div class="ss-card">
        <div class="ss-card-header flex items-center justify-between gap-3 flex-wrap">
            <div>
                <h2 class="text-[15px] font-bold text-surface-900 m-0">Recent Expenses</h2>
                <p class="text-[13px] text-surface-400 mt-[3px] mb-0">Most recent 5 expenses</p>
            </div>
            <a href="<?= base_url('/expense') ?>"
                class="text-[13px] font-semibold text-brand-500 no-underline flex items-center gap-1 whitespace-nowrap">
                View all <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
        <div class="overflow-x-auto" style="-webkit-overflow-scrolling:touch;">
            <table class="recent-expenses-table w-full border-collapse" style="min-width:400px;">
                <thead>
                    <tr class="bg-surface-50">
                        <th class="mini-table-th">Type</th>
                        <th class="mini-table-th">Amount</th>
                        <th class="mini-table-th">Paid By</th>
                        <th class="mini-table-th">Billing Month</th>
                    </tr>
                </thead>
                <tbody id="recent-expenses-body">
                    <tr>
                        <td colspan="4" class="mini-table-empty-td">
                            <i data-lucide="loader" class="w-[18px] h-[18px] inline-block mb-1.5"></i>
                            <div>Loading…</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right column -->
    <div class="flex flex-col gap-4">

        <!-- Quick Actions -->
        <div class="ss-card">
            <div class="ss-card-header">
                <h2 class="text-[15px] font-bold text-surface-900 m-0">Quick Actions</h2>
            </div>
            <div class="py-3 px-2">

                <?php if ($isAdmin): ?>
                    <a href="<?= base_url('/user') ?>" class="qa-link">
                        <div class="qa-icon-box bg-violet-100">
                            <i data-lucide="users" class="w-4 h-4 text-violet-600"></i>
                        </div>
                        <div>
                            <div class="qa-title">Manage Users</div>
                            <div class="qa-subtitle">Add or remove members</div>
                        </div>
                        <i data-lucide="chevron-right" class="qa-chevron"></i>
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('/expense') ?>" class="qa-link">
                    <div class="qa-icon-box bg-pink-100">
                        <i data-lucide="plus-circle" class="w-4 h-4 text-pink-700"></i>
                    </div>
                    <div>
                        <div class="qa-title">Add Expense</div>
                        <div class="qa-subtitle">Record a new expense</div>
                    </div>
                    <i data-lucide="chevron-right" class="qa-chevron"></i>
                </a>

                <a href="<?= base_url('/absentday') ?>" class="qa-link">
                    <div class="qa-icon-box bg-indigo-100">
                        <i data-lucide="calendar-x" class="w-4 h-4 text-indigo-700"></i>
                    </div>
                    <div>
                        <div class="qa-title">Mark Absence</div>
                        <div class="qa-subtitle">Record absent days</div>
                    </div>
                    <i data-lucide="chevron-right" class="qa-chevron"></i>
                </a>

                <a href="<?= base_url('/finaldistribution') ?>" class="qa-link">
                    <div class="qa-icon-box bg-green-100">
                        <i data-lucide="bar-chart-2" class="w-4 h-4 text-green-700"></i>
                    </div>
                    <div>
                        <div class="qa-title">
                            <?= $isAdmin ? 'Generate Distribution' : 'View Distribution' ?>
                        </div>
                        <div class="qa-subtitle">
                            <?= $isAdmin ? 'Calculate monthly split' : 'View monthly split' ?>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="qa-chevron"></i>
                </a>

            </div>
        </div>

        <!-- This month card — total driven by billing_month -->
        <div id="dash-billing-card" class="ss-card stat-card bg-brand-950 border-none">
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="zap" class="w-4 h-4 text-brand-300"></i>
                <span class="text-[13px] font-semibold text-brand-300">
                    Billing Month: <span id="stat-month-billing-label"><?= date('M Y') ?></span>
                </span>
            </div>
            <div class="stat-value-lg text-[28px] font-bold text-white font-mono" style="letter-spacing:-0.03em;"
                id="stat-month-total">—</div>
            <div class="text-xs text-white/50 mt-1">Total billed this month</div>

            <!-- Breakdown bar: filled proportionally by billing_month expenses vs all -->
            <div class="mt-3.5">
                <div class="flex justify-between items-center mb-1.5">
                    <span class="text-[11px] text-white/45">Share of all-time total</span>
                    <span class="text-[11px] font-semibold text-brand-300" id="stat-month-pct">—</span>
                </div>
                <div class="h-1 bg-white/10 rounded-full overflow-hidden">
                    <div id="stat-month-bar" class="h-full rounded-full" style="width:0%;background:#818cf8;transition:width .6s ease;"></div>
                </div>
            </div>

            <div class="mt-4 pt-4" style="border-top:1px solid rgba(255,255,255,.1);">
                <a href="<?= base_url('/finaldistribution') ?>"
                    class="text-[13px] font-semibold text-brand-400 no-underline inline-flex items-center gap-1">
                    View breakdown <i data-lucide="arrow-right" class="w-[13px] h-[13px]"></i>
                </a>
            </div>
        </div>

    </div>
</div>

<!-- The @media style block below this in the original file (mobile grid
     collapse, .stat-value / .stat-value-lg overrides) is untouched — every
     class it targets (#dash-stats-grid, .recent-expenses-table, .stat-value,
     #dash-billing-card, .stat-value-lg) still exists with the same name. -->

<style>
    @media (max-width: 768px) {
        #dashboard-grid {
            grid-template-columns: 1fr !important;
        }
    }

    /* ── Mobile responsive pass ─────────────────────────────────────── */
    @media (max-width: 640px) {
        .page-header {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 14px !important;
        }

        .page-header .ss-btn-primary {
            width: 100%;
            justify-content: center;
        }

        #dash-stats-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }

        #dash-stats-grid .ss-card {
            padding: 14px 14px !important;
        }

        #dash-stats-grid .stat-value {
            font-size: 20px !important;
        }

        #dash-billing-card {
            padding: 18px !important;
        }

        #dash-billing-card .stat-value-lg {
            font-size: 22px !important;
        }
    }

    /* ── Recent Expenses: table → stacked row card on narrow screens ──
       Instead of shrinking 4 columns into ~340px (which forced the
       Billing Month header/pill to wrap and rows to go ragged), each
       row becomes two flex lines: Type+Amount, then Paid By+Month. ── */
    @media (max-width: 480px) {
        .recent-expenses-table {
            min-width: 0 !important;
        }

        .recent-expenses-table thead {
            display: none;
        }

        .recent-expenses-table,
        .recent-expenses-table tbody,
        .recent-expenses-table tr {
            display: block;
            width: 100%;
        }

        .recent-expenses-table tr {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            padding: 12px 4px;
            border-bottom: 1px solid #f1f5f9;
        }

        .recent-expenses-table td {
            display: block;
            border-bottom: none !important;
            padding: 3px 4px !important;
            font-size: 13px !important;
        }

        /* Line 1: Type badge (left) ── Amount (right) */
        .recent-expenses-table td:nth-child(1) {
            order: 1;
            flex: 1 1 auto;
        }

        .recent-expenses-table td:nth-child(2) {
            order: 2;
            margin-left: auto;
            text-align: right;
        }

        /* Line 2: Paid By (left) ── Billing Month pill (right) */
        .recent-expenses-table td:nth-child(3) {
            order: 3;
            flex: 1 1 auto;
        }

        .recent-expenses-table td:nth-child(4) {
            order: 4;
            text-align: right;
        }
    }
</style>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    lucide.createIcons();

    <?php if (session()->getFlashdata('error')): ?>
        ssToast('<?= addslashes(session()->getFlashdata('error')) ?>', 'error');
    <?php endif; ?>

    // Money formatting now lives globally as window.fmtMoney (app.js) —
    // aliased locally so both existing fmt(...) call sites below are unchanged.
    var fmt = window.fmtMoney;

    // Format a YYYY-MM billing_month string to a human label e.g. "May 2026"
    function fmtBillingMonth(bm) {
        if (!bm) return '—';
        var parts = String(bm).split('-');
        if (parts.length < 2) return bm;
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var mo = parseInt(parts[1], 10);
        return (months[mo - 1] || parts[1]) + ' ' + parts[0];
    }

    // Fallback to calendar month until the latest-generated lookup resolves
    var currentMonth = '<?= date('Y-m') ?>';

    // ── Resolve the actual "billing month" to use for dashboard stats ────────
    // Mirrors finaldistribution/index.php — always reflects the most recently
    // generated distribution month, not just today's calendar month.
    $.get('/finaldistribution/getLatestMonth', function(res) {
        if (res && res.month) {
            currentMonth = res.month;
            var label = fmtBillingMonth(currentMonth);
            var el1 = document.getElementById('stat-month-label');
            var el2 = document.getElementById('stat-month-billing-label');
            if (el1) el1.textContent = label;
            if (el2) el2.textContent = label;
        }
    }).always(function() {
        // Only fetch expenses once we know which billing month to filter by
        loadDashboardExpenses();
    });

    <?php if ($isAdmin): ?>
        $.get('/user/getUsers', function(res) {
            var el = document.getElementById('stat-users');
            if (el) el.textContent = (res.data || []).length;
        });
    <?php endif; ?>

    // ══════════════════════════════════════════════════════════════
    // loadDashboardExpenses() — only the parts that build HTML strings
    // changed. Row hover now comes from `.recent-expenses-table tbody
    // tr:hover` in main.php (batch 1 of this pass), so the per-row
    // onmouseover/onmouseout pair is gone. Badges reuse the same
    // .ss-badge-pink / .ss-badge-indigo / .ss-badge-amber classes
    // already used on the expense list — "Pending" here now matches
    // "Pending" there exactly, instead of a slightly different yellow.
    // ══════════════════════════════════════════════════════════════
    function loadDashboardExpenses() {
        $.get('/expense/getExpenses', function(res) {
            var all = res.data || [];

            // ── Stat: total expense count (all time) ────────────────────────────
            document.getElementById('stat-expenses').textContent = all.length;

            // ── Filter by billing_month for this-month stats ─────────────────────
            // billing_month is the canonical field — do NOT use from_date for this.
            var thisMonth = all.filter(function(e) {
                return (e.billing_month || '') === currentMonth;
            });

            // ── Stat: count of expenses in current billing_month ────────────────
            document.getElementById('stat-month-count').textContent = thisMonth.length;

            // ── Stat: total amount billed this month ─────────────────────────────
            var monthTotal = thisMonth.reduce(function(sum, e) {
                return sum + parseFloat(e.amount || 0);
            }, 0);
            document.getElementById('stat-month-total').textContent = fmt(monthTotal);

            // ── Progress bar: this month's total vs all-time total ───────────────
            var allTotal = all.reduce(function(sum, e) {
                return sum + parseFloat(e.amount || 0);
            }, 0);
            var pct = allTotal > 0 ? Math.min(100, (monthTotal / allTotal) * 100) : 0;
            document.getElementById('stat-month-pct').textContent = pct.toFixed(1) + '%';
            // Defer so CSS transition fires after paint
            setTimeout(function() {
                document.getElementById('stat-month-bar').style.width = pct.toFixed(1) + '%';
            }, 100);

            // ── Recent expenses table (5 most recent, already DESC from API) ─────
            var recent = all.slice(0, 5);
            var tbody = document.getElementById('recent-expenses-body');

            if (recent.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="mini-table-empty-td">No expenses recorded yet</td></tr>';
                return;
            }

            tbody.innerHTML = recent.map(function(e) {
                var safeType = window.escHtml(e.expense_type || '—');
                var paidBy = e.paid_by_name ?
                    '<span class="text-[13px] text-surface-700">' + window.escHtml(e.paid_by_name) + '</span>' :
                    '<span class="ss-badge ss-badge-amber">Pending</span>';

                // Billing month pill — highlight if it matches the current billing month
                // (built entirely from a parsed YYYY-MM value, never user text — no escaping needed)
                var bm = e.billing_month || '';
                var bmLabel = fmtBillingMonth(bm);
                var bmIsCurrentMonth = bm === currentMonth;
                var bmPill = '<span class="ss-badge font-mono ' + (bmIsCurrentMonth ? 'ss-badge-indigo' : 'ss-badge-gray') + '">' +
                    bmLabel + '</span>';

                return '<tr>' +
                    '<td class="mini-table-td font-medium">' +
                    '<span class="ss-badge ss-badge-pink">' + safeType + '</span>' +
                    '</td>' +
                    '<td class="mini-table-td font-mono whitespace-nowrap" style="font-weight:700;color:#0f172a;">' +
                    fmt(e.amount) +
                    '</td>' +
                    '<td class="mini-table-td">' + paidBy + '</td>' +
                    '<td class="mini-table-td">' + bmPill + '</td>' +
                    '</tr>';
            }).join('');

            lucide.createIcons({
                nodes: [tbody]
            });
        }).fail(function() {
            document.getElementById('recent-expenses-body').innerHTML =
                '<tr><td colspan="4" class="mini-table-empty-td" style="color:#ef4444;">Failed to load expenses.</td></tr>';
        });
    }

    // ── Bento Spending Breakdown Donut Chart ──────────────────────
    (function() {
        var donut = document.getElementById('analytics-donut');
        var legend = document.getElementById('analytics-legend');
        var totalEl = document.getElementById('analytics-month-total');
        var innerEl = document.getElementById('analytics-donut-label');
        if (!donut || !legend) return;

        var palette = ['#5c6af0', '#10b981', '#f59e0b', '#0ea5e9', '#8b5cf6', '#ef4444', '#64748b'];
        var currentMonth = '<?= date('Y-m') ?>';

        $.getJSON('/expense/getExpenses', function(res) {
            var rows = (res && res.data) ? res.data : [];
            var byType = {};
            var total = 0;

            rows.forEach(function(e) {
                if ((e.billing_month || '') !== currentMonth) return;
                var type = e.expense_type || 'Other';
                var amt = parseFloat(e.amount || 0);
                if (amt <= 0) return;
                byType[type] = (byType[type] || 0) + amt;
                total += amt;
            });

            var entries = Object.keys(byType).map(function(k) {
                return { name: k, amount: byType[k] };
            }).sort(function(a, b) { return b.amount - a.amount; });

            if (total <= 0 || entries.length === 0) {
                totalEl.textContent = '₹0';
                innerEl.textContent = '₹0';
                legend.innerHTML = '<span class="text-sm text-surface-400">No expenses recorded for this month yet.</span>';
                return;
            }

            var pct = 0;
            var stops = entries.map(function(item, idx) {
                var color = palette[idx % palette.length];
                var start = pct;
                pct += (item.amount / total) * 100;
                item.color = color;
                item.share = Math.round((item.amount / total) * 100);
                return color + ' ' + start.toFixed(1) + '% ' + pct.toFixed(1) + '%';
            });

            donut.style.background = 'conic-gradient(' + stops.join(', ') + ')';
            var formattedTotal = '₹' + Math.round(total).toLocaleString('en-IN');
            totalEl.textContent = formattedTotal;
            innerEl.textContent = formattedTotal;

            legend.innerHTML = entries.map(function(item) {
                return '<div class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg bg-surface-50 border border-surface-200">' +
                    '<div class="flex items-center gap-2 min-w-0">' +
                    '<span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:' + item.color + ';"></span>' +
                    '<span class="text-xs font-semibold text-surface-800 truncate">' + window.escHtml(item.name) + '</span>' +
                    '</div>' +
                    '<span class="text-xs font-mono tabular-nums text-surface-600 flex-shrink-0">₹' + Math.round(item.amount).toLocaleString('en-IN') + ' (' + item.share + '%)</span>' +
                    '</div>';
            }).join('');
        });
    })();
</script>
<?= $this->endSection() ?>