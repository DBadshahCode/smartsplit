<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= $this->renderSection('title') ?> — SmartSplit</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f4ff',
                            100: '#e0eaff',
                            200: '#c7d8fd',
                            300: '#a5bbfb',
                            400: '#7f94f7',
                            500: '#5c6af0',
                            600: '#4549e4',
                            700: '#3938ca',
                            800: '#2f2fa3',
                            900: '#2b2d82',
                            950: '#1a1b4b',
                        },
                        surface: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        },
                    },
                    fontFamily: {
                        display: ['"DM Sans"', 'sans-serif'],
                        body: ['"DM Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        'card': '0 1px 3px 0 rgba(0,0,0,.06), 0 1px 2px -1px rgba(0,0,0,.06)',
                        'card-hover': '0 4px 12px 0 rgba(0,0,0,.10), 0 2px 4px -1px rgba(0,0,0,.06)',
                        'sidebar': '4px 0 24px 0 rgba(0,0,0,.08)',
                    },
                    borderRadius: {
                        'xl2': '1rem',
                        'xl3': '1.5rem',
                    },
                },
            },
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">

    <!-- Lucide Icons (UMD — global `lucide` object) -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        });
    </script>

    <!-- SS.Table (custom table component — replaces DataTables) -->
    <script src="<?= base_url('assets/js/ss-table.js') ?>?v=6"></script>

    <!-- App javascript — externalized so the browser caches it across
         page navigations instead of re-downloading it with every
         request (bump ?v= when app.css changes) -->
    <script src="<?= base_url('assets/js/app.js') ?>?v=6"></script>

    <!-- App stylesheet — externalized so the browser caches it across
         page navigations instead of re-downloading it with every
         request (bump ?v= when app.css changes) -->
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=6">
</head>

<body class="h-full bg-surface-50">

    <?php
        // Session values are read once here — every downstream usage below
        // reads from these locals instead of re-calling session()->get()
        // and re-casting inline.

    /**
     * @var array{
     *     id: int,
     *     name: string,
     *     role: string,
     *    isLoggedIn: bool
     * } $currentUser
     */

    $isLoggedIn = (bool) ($currentUser['isLoggedIn'] ?? false);
    $userName   = (string) ($currentUser['name'] ?? '');
    $userRole   = (string) ($currentUser['role'] ?? 'guest');
    $groupName  = (string) ($currentUser['group_name'] ?? '');
    ?>

    <?php if ($isLoggedIn): ?>

        <!-- ═══════════════════════════════════════════════════════
         SIDEBAR
        ════════════════════════════════════════════════════════ -->
        <?= $this->include('layout/navbar') ?>

        <!-- Mobile overlay -->
        <div id="sidebar-overlay" onclick="closeSidebar()"></div>

        <!-- ═══════════════════════════════════════════════════════
         TOP BAR
        ════════════════════════════════════════════════════════ -->
        <header id="topbar">

            <!-- Hamburger — mobile only -->
            <button onclick="toggleSidebar()" class="icon-btn mobile-only" aria-label="Open menu">
                <i data-lucide="menu"></i>
            </button>

            <!-- Collapse toggle — desktop only -->
            <button onclick="toggleSidebarDesktop()" aria-label="Collapse sidebar"
                class="icon-btn hidden lg:flex" id="sidebar-desktop-toggle">
                <i data-lucide="panel-left-close" id="sidebar-toggle-icon"></i>
            </button>

            <!-- Breadcrumb / page title -->
            <div class="flex-1 min-w-0">
                <span id="topbar-title" class="text-sm font-semibold text-surface-700"></span>
            </div>

            <!-- Right actions -->
            <div class="flex items-center gap-2.5">

                <!-- Group name badge -->
                <?php if ($groupName !== ''): ?>
                    <span class="chip sm-show" id="group-badge">
                        <i data-lucide="home"></i>
                        <?= esc($groupName) ?>
                    </span>
                <?php endif; ?>

                <!-- Current month chip -->
                <span class="chip" id="month-chip">
                    <i data-lucide="calendar"></i>
                    <?= date('F Y') ?>
                </span>

                <!-- Command Palette & Theme Toggle -->
                <button type="button" class="ss-tool-pill" onclick="window.openSsCmd()" title="Command Palette (Ctrl+K)">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Ctrl+K</span>
                </button>
                <button type="button" class="ss-tool-pill" id="ss-theme-btn" onclick="window.toggleSsTheme()" title="Toggle Light / Dark Mode">
                    <i data-lucide="moon" class="w-3.5 h-3.5"></i>
                </button>

                <!-- User avatar + dropdown -->
                <div class="relative" id="user-menu-wrapper">
                    <button onclick="toggleUserMenu()" class="user-menu-btn">
                        <div class="avatar-circle">
                            <?= esc(strtoupper(substr($userName, 0, 1))) ?>
                        </div>
                        <span id="topbar-username" class="hidden text-sm font-medium text-surface-700 max-w-[120px] truncate">
                            <?= esc($userName) ?>
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-surface-400" id="user-chevron"></i>
                    </button>

                    <!-- Dropdown -->
                    <div id="user-dropdown" class="dropdown-menu">
                        <!-- User info -->
                        <div class="px-4 pt-3 pb-2.5 border-b border-surface-100">
                            <div class="text-[13px] font-semibold text-surface-900 truncate">
                                <?= esc($userName) ?>
                            </div>
                            <div class="text-[11px] text-surface-400 mt-0.5 capitalize">
                                <?= esc($userRole) ?>
                                <?php if ($groupName !== ''): ?>
                                    · <?= esc($groupName) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- Menu items -->
                        <a href="<?= base_url('/profile') ?>" class="dropdown-item">
                            <i data-lucide="user" class="w-[15px] h-[15px]"></i> Profile
                        </a>
                        <a href="#" class="dropdown-item">
                            <i data-lucide="settings" class="w-[15px] h-[15px]"></i> Settings
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url('/auth/logout') ?>" class="dropdown-item dropdown-item-danger">
                            <i data-lucide="log-out" class="w-[15px] h-[15px]"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- ═══════════════════════════════════════════════════════
         MAIN CONTENT
        ════════════════════════════════════════════════════════ -->
        <main id="main-content">
            <div class="page-content">
                <?= $this->renderSection('content') ?>
            </div>
            <?= $this->include('layout/footer') ?>
        </main>

    <?php else: ?>
        <!-- Not logged in — full-page centred layout -->
        <div class="min-h-screen flex items-center justify-center bg-surface-50">
            <?= $this->renderSection('content') ?>
        </div>
    <?php endif; ?>

    <!-- Toast container -->
    <div id="ss-toast"></div>

    <!-- ── ssConfirm modal ──────────────────────────────────────────── -->
    <div id="ssConfirmBackdrop" class="modal-backdrop" style="transition:opacity .18s;" onclick="ssConfirmCancel()"></div>
    <div id="ssConfirmModal" class="modal-panel" style="transition:opacity .18s,transform .18s;">
        <div class="bg-white rounded-2xl px-6 pt-7 pb-6">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <i data-lucide="triangle-alert" class="w-[22px] h-[22px] text-red-600"></i>
                </div>
                <div>
                    <div id="ssConfirmTitle" class="text-base font-bold text-surface-900 mb-1.5"></div>
                    <div id="ssConfirmMessage" class="text-[13px] text-surface-500 leading-relaxed"></div>
                </div>
            </div>
            <div class="flex gap-2.5 mt-6">
                <button onclick="ssConfirmCancel()" class="ss-btn ss-btn-ghost flex-1 justify-center">
                    <span id="ssConfirmCancelText">Cancel</span>
                </button>
                <button onclick="ssConfirmProceed()" id="ssConfirmBtn" class="ss-btn flex-1 justify-center bg-red-600 text-white border-none">
                    <span id="ssConfirmBtnText">Delete</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ── Recovery Code reveal modal (global, one-time reveal) ───────
         No backdrop-click-to-close and no header X — dismissing this
         accidentally would lose a code that's never shown again, so
         the only way out is the explicit "I've saved this code" button. -->
    <div id="recovery-code-backdrop" class="modal-backdrop"></div>
    <div id="recovery-code-modal" class="modal-panel modal-shell" style="max-width:440px;">
        <div class="modal-header">
            <div class="modal-header-info">
                <div class="modal-header-icon bg-emerald-100">
                    <i data-lucide="life-buoy" class="w-4 h-4 text-emerald-600"></i>
                </div>
                <div>
                    <h3 id="recovery-code-title" class="modal-header-title">Recovery Code</h3>
                    <p id="recovery-code-subtitle" class="modal-header-subtitle">Save this somewhere safe</p>
                </div>
            </div>
        </div>
        <div class="modal-body">
            <div class="modal-form">
                <div class="hint-box hint-warn" style="align-items:flex-start;margin-bottom:16px;">
                    <i data-lucide="triangle-alert" class="w-[14px] h-[14px] flex-shrink-0 mt-px"></i>
                    <p class="m-0" style="line-height:1.5;">
                        This code is shown only once. Anyone with it and the account's email can reset
                        that password — store it somewhere safe and don't share it carelessly.
                    </p>
                </div>

                <div class="field-group-lg">
                    <label class="ss-label">Recovery code</label>
                    <div class="flex items-center gap-2">
                        <div id="recovery-code-value" class="ss-input font-mono text-center"
                            style="letter-spacing:.05em;font-weight:700;font-size:16px;user-select:all;"></div>
                        <button type="button" onclick="copyRecoveryCode()" class="icon-btn icon-btn-muted"
                            style="min-width:44px;min-height:44px;flex-shrink:0;" aria-label="Copy code">
                            <i data-lucide="copy" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <button type="button" onclick="closeRecoveryCodeModal()" class="ss-btn ss-btn-primary w-full justify-center">
                    I've saved this code
                </button>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════
     GLOBAL JAVASCRIPT
════════════════════════════════════════════════════════ -->
    <script>
        // Run Lucide on initial paint
        lucide.createIcons();

        // Show topbar chips on wider screens — done in JS to avoid
        // a flash of hidden content before CSS loads.
        (function() {
            var w = window.innerWidth;
            var monthChip = document.getElementById('month-chip');
            var groupBadge = document.getElementById('group-badge');
            var username = document.getElementById('topbar-username');
            var chevron = document.getElementById('user-chevron');
            if (w >= 640) {
                if (monthChip) {
                    monthChip.style.display = 'inline-flex';
                }
                if (groupBadge) {
                    groupBadge.style.display = 'inline-flex';
                }
                if (username) {
                    username.style.display = 'block';
                }
            }
            // Show desktop sidebar toggle button
            var desktopToggle = document.getElementById('sidebar-desktop-toggle');
            if (desktopToggle && w >= 1024) desktopToggle.style.display = 'flex';
        })();

        // Sync topbar title from active nav link text
        (function() {
            var active = document.querySelector('.nav-link.active');
            var el = document.getElementById('topbar-title');
            if (active && el) {
                var navText = active.querySelector('.nav-text');
                el.textContent = navText ? navText.textContent.trim() : '';
            }
        })();

        // ── Sidebar — mobile ──────────────────────────────────
        function toggleSidebar() {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            var isOpen = sidebar.classList.contains('mobile-open');
            sidebar.classList.toggle('mobile-open', !isOpen);
            overlay.style.display = isOpen ? 'none' : 'block';
            document.body.style.overflow = isOpen ? '' : 'hidden';
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('mobile-open');
            document.getElementById('sidebar-overlay').style.display = 'none';
            document.body.style.overflow = '';
        }

        // Close sidebar on nav-link tap (mobile)
        document.querySelectorAll('#sidebar .nav-link').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth < 1024) closeSidebar();
            });
        });

        // Close sidebar on Escape (mobile)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (window.innerWidth < 1024) closeSidebar();
            }
        });

        // Swipe left to close sidebar on mobile
        (function() {
            var startX = 0;
            var sidebar = document.getElementById('sidebar');
            sidebar?.addEventListener('touchstart', function(e) {
                startX = e.touches[0].clientX;
            }, {
                passive: true
            });
            sidebar?.addEventListener('touchend', function(e) {
                var dx = e.changedTouches[0].clientX - startX;
                if (dx < -60 && window.innerWidth < 1024) closeSidebar();
            }, {
                passive: true
            });
        })();

        // ── Sidebar — desktop collapse ────────────────────────
        var sidebarCollapsed = false;

        function toggleSidebarDesktop() {
            sidebarCollapsed = !sidebarCollapsed;
            document.getElementById('sidebar').classList.toggle('collapsed', sidebarCollapsed);
            document.getElementById('topbar').classList.toggle('sidebar-collapsed', sidebarCollapsed);
            document.getElementById('main-content').classList.toggle('sidebar-collapsed', sidebarCollapsed);
            window.setLucideIcon('sidebar-toggle-icon', sidebarCollapsed ? 'panel-left-open' : 'panel-left-close');
        }

        // ── User dropdown ─────────────────────────────────────
        function toggleUserMenu() {
            var dd = document.getElementById('user-dropdown');
            dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
        }

        function closeUserDropdown() {
            document.getElementById('user-dropdown').style.display = 'none';
        }
        // Click outside closes dropdown
        document.addEventListener('click', function(e) {
            var wrapper = document.getElementById('user-menu-wrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                closeUserDropdown();
            }
        });

        // ── Toast ─────────────────────────────────────────────
        window.ssToast = function(message, type) {
            type = type || 'success';
            var container = document.getElementById('ss-toast');
            var icons = {
                success: 'check-circle',
                error: 'x-circle',
                info: 'info'
            };
            var toast = document.createElement('div');
            toast.className = 'toast-item toast-' + type;
            toast.innerHTML = '<i data-lucide="' + (icons[type] || 'info') + '" style="width:18px;height:18px;flex-shrink:0;"></i>' +
                '<span>' + message + '</span>';
            container.appendChild(toast);
            lucide.createIcons({
                nodes: [toast]
            });
            setTimeout(function() {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(20px)';
                toast.style.transition = 'all .3s ease';
                setTimeout(function() {
                    toast.remove();
                }, 300);
            }, 3500);
        };

        // NEW
        // Generalized: takes an element reference so shared helpers in app.js
        // (password toggle, submit-loading state, etc.) can swap icons without
        // needing a unique id on every icon in the app.
        // FIX: now also preserves `class` — the old version only kept `style`,
        // so any icon sized via a Tailwind class (e.g. w-4 h-4) silently
        // reverted to Lucide's 24px default after its first swap.
        window.swapLucideIcon = function(el, iconName) {
            if (!el) return null;
            var fresh = document.createElement('i');
            var existingStyle = el.getAttribute('style') || '';
            var existingClass = el.getAttribute('class') || '';
            fresh.setAttribute('data-lucide', iconName);
            if (el.id) fresh.setAttribute('id', el.id);
            if (existingStyle) fresh.setAttribute('style', existingStyle);
            if (existingClass) fresh.setAttribute('class', existingClass);
            el.parentNode.replaceChild(fresh, el);
            lucide.createIcons({
                nodes: [fresh]
            });
            return fresh;
        };

        // Unchanged signature/behavior for every existing id-based call site —
        // now just delegates to swapLucideIcon.
        window.setLucideIcon = function(id, iconName) {
            return window.swapLucideIcon(document.getElementById(id), iconName);
        };

        var _ssConfirmCallback = null;

        function ssConfirm(opts) {
            document.getElementById('ssConfirmTitle').textContent = opts.title || 'Are you sure?';
            document.getElementById('ssConfirmMessage').textContent = opts.message || 'This action cannot be undone.';
            document.getElementById('ssConfirmBtnText').textContent = opts.confirmText || 'Delete';
            document.getElementById('ssConfirmCancelText').textContent = opts.cancelText || 'Cancel';
            _ssConfirmCallback = opts.onConfirm || null;

            var backdrop = document.getElementById('ssConfirmBackdrop');
            var modal = document.getElementById('ssConfirmModal');
            backdrop.style.opacity = '0';
            modal.style.opacity = '0';
            backdrop.style.display = 'block';
            modal.style.display = 'block';
            lucide.createIcons();
            requestAnimationFrame(function() {
                backdrop.style.opacity = '1';
                modal.style.opacity = '1';
                modal.style.transform = 'translate(-50%,-50%) scale(1)';
            });

            document.addEventListener('keydown', _ssConfirmEsc);
        }

        function ssConfirmCancel() {
            var backdrop = document.getElementById('ssConfirmBackdrop');
            var modal = document.getElementById('ssConfirmModal');
            backdrop.style.opacity = '0';
            modal.style.opacity = '0';
            modal.style.transform = 'translate(-50%,-50%) scale(0.97)';
            setTimeout(function() {
                backdrop.style.display = 'none';
                modal.style.display = 'none';
            }, 180);
            document.removeEventListener('keydown', _ssConfirmEsc);
            _ssConfirmCallback = null;
        }

        function ssConfirmProceed() {
            var cb = _ssConfirmCallback; // ← grab reference before cancel nulls it
            ssConfirmCancel();
            if (typeof cb === 'function') cb();
        }

        function _ssConfirmEsc(e) {
            if (e.key === 'Escape') ssConfirmCancel();
        }

        // ── Recovery code reveal modal (global) ────────────────────
        window.showRecoveryCode = function(code, opts) {
            opts = opts || {};
            document.getElementById('recovery-code-title').textContent = opts.title || 'Recovery Code';
            document.getElementById('recovery-code-subtitle').textContent = opts.subtitle || 'Save this somewhere safe';
            document.getElementById('recovery-code-value').textContent = code;
            window.ssModalOpen({
                modalId: 'recovery-code-modal',
                backdropId: 'recovery-code-backdrop',
                display: 'flex'
            });
        };

        window.closeRecoveryCodeModal = function() {
            window.ssModalClose({
                modalId: 'recovery-code-modal',
                backdropId: 'recovery-code-backdrop'
            });
        };

        window.copyRecoveryCode = function() {
            var el = document.getElementById('recovery-code-value');
            if (!el || !el.textContent) return;
            var text = el.textContent;

            function fallbackCopy() {
                var ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                    ssToast('Recovery code copied to clipboard.', 'success');
                } catch (e) {
                    ssToast('Could not copy code.', 'error');
                }
                document.body.removeChild(ta);
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(function() {
                    ssToast('Recovery code copied to clipboard.', 'success');
                }).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }
        };
    </script>

    <?= $this->renderSection('scripts') ?>

    <?php if (session()->get('is_logged_in')): ?>
        <!-- ── Mobile Bottom App Dock ── -->
        <?php $dockSeg = service('uri')->getSegment(1); ?>
        <nav id="ss-mobile-dock" aria-label="Mobile Navigation">
            <a href="<?= base_url('/') ?>" class="ss-dock-link <?= $dockSeg === '' ? 'active' : '' ?>">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Home</span>
            </a>
            <a href="<?= base_url('/expense') ?>" class="ss-dock-link <?= $dockSeg === 'expense' ? 'active' : '' ?>">
                <i data-lucide="receipt" class="w-4 h-4"></i>
                <span>Expenses</span>
            </a>
            <a href="<?= base_url('/expense') ?>" class="ss-dock-fab" title="Add Expense">
                <i data-lucide="plus" class="w-5 h-5"></i>
            </a>
            <a href="<?= base_url('/finaldistribution') ?>" class="ss-dock-link <?= $dockSeg === 'finaldistribution' ? 'active' : '' ?>">
                <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                <span>Split</span>
            </a>
            <a href="<?= base_url('/profile') ?>" class="ss-dock-link <?= $dockSeg === 'profile' ? 'active' : '' ?>">
                <i data-lucide="user-circle" class="w-4 h-4"></i>
                <span>Profile</span>
            </a>
        </nav>

        <!-- ── Command Palette (Ctrl+K) ── -->
        <div id="ss-cmd-backdrop" onclick="if (event.target === this) window.closeSsCmd()">
            <div id="ss-cmd-dialog" role="dialog" aria-modal="true" aria-label="Command Palette">
                <input type="text" id="ss-cmd-input" class="ss-cmd-input" placeholder="Jump to a page or action…">
                <div id="ss-cmd-list" class="ss-cmd-list">
                    <a href="<?= base_url('/') ?>" class="ss-cmd-item"><span>Dashboard</span><span class="text-xs text-surface-400">Page</span></a>
                    <a href="<?= base_url('/expense') ?>" class="ss-cmd-item"><span>Expenses</span><span class="text-xs text-surface-400">Page</span></a>
                    <a href="<?= base_url('/expensetype') ?>" class="ss-cmd-item"><span>Expense Types</span><span class="text-xs text-surface-400">Page</span></a>
                    <a href="<?= base_url('/absentday') ?>" class="ss-cmd-item"><span>Absent Days</span><span class="text-xs text-surface-400">Page</span></a>
                    <a href="<?= base_url('/finaldistribution') ?>" class="ss-cmd-item"><span>Final Distribution</span><span class="text-xs text-surface-400">Report</span></a>
                    <?php if (session()->get('role') === 'admin'): ?>
                        <a href="<?= base_url('/user') ?>" class="ss-cmd-item"><span>Users</span><span class="text-xs text-surface-400">Admin</span></a>
                    <?php endif; ?>
                    <a href="<?= base_url('/profile') ?>" class="ss-cmd-item"><span>My Profile</span><span class="text-xs text-surface-400">Account</span></a>
                    <button type="button" class="ss-cmd-item" onclick="window.toggleSsTheme(); window.closeSsCmd();"><span>Toggle Light / Dark Mode</span><span class="text-xs text-surface-400">Theme</span></button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        (function() {
            function syncThemeIcon() {
                var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                var btn = document.getElementById('ss-theme-btn');
                if (!btn) return;
                btn.innerHTML = '<i data-lucide="' + (isDark ? 'sun' : 'moon') + '" class="w-3.5 h-3.5"></i>';
                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                    window.lucide.createIcons({ nodes: [btn] });
                }
            }

            // Apply saved theme immediately
            var saved = localStorage.getItem('ss_theme');
            if (saved === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
            document.addEventListener('DOMContentLoaded', syncThemeIcon);

            window.toggleSsTheme = function() {
                var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                if (isDark) {
                    document.documentElement.removeAttribute('data-theme');
                    localStorage.setItem('ss_theme', 'light');
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('ss_theme', 'dark');
                }
                syncThemeIcon();
            };

            var backdrop = document.getElementById('ss-cmd-backdrop');
            var input = document.getElementById('ss-cmd-input');
            var list = document.getElementById('ss-cmd-list');

            window.openSsCmd = function() {
                if (!backdrop || !input) return;
                backdrop.classList.add('open');
                input.value = '';
                filterCmd('');
                setTimeout(function() { input.focus(); }, 20);
            };

            window.closeSsCmd = function() {
                if (backdrop) backdrop.classList.remove('open');
            };

            function filterCmd(q) {
                if (!list) return;
                var term = (q || '').toLowerCase().trim();
                list.querySelectorAll('.ss-cmd-item').forEach(function(item) {
                    item.style.display = item.textContent.toLowerCase().indexOf(term) !== -1 ? 'flex' : 'none';
                });
            }

            if (input) {
                input.addEventListener('input', function() { filterCmd(this.value); });
            }

            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    window.openSsCmd();
                } else if (e.key === 'Escape') {
                    window.closeSsCmd();
                }
            });
        })();
    </script>
</body>

</html>