<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="relative w-full min-h-screen flex items-center justify-center px-4 py-8 bg-surface-100">

    <!-- Split Card -->
    <div class="bg-white border border-surface-200 rounded-[20px] shadow-[0_8px_36px_rgba(15,23,42,.08)] w-full max-w-[820px] overflow-hidden grid grid-cols-1 md:grid-cols-[1fr_1.15fr]">

        <!-- Left brand panel (desktop) -->
        <div class="hidden md:flex flex-col justify-between bg-brand-950 text-white p-9">
            <div>
                <img src="<?= base_url('/assets/smartsplit-dark.svg') ?>" alt="SmartSplit Logo"
                    class="w-[180px] h-auto mb-8">
                <h2 class="text-[22px] font-bold leading-snug tracking-[-0.02em] mb-3">
                    Shared expenses, settled without the stress.
                </h2>
                <p class="text-sm text-brand-200 leading-relaxed m-0">
                    Track household bills, split by days present or equally, and share monthly settlements in one click.
                </p>
            </div>

            <div class="flex flex-col gap-3.5 pt-8 border-t border-white/10">
                <div class="flex items-center gap-3 text-[13px] text-brand-100">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="split" class="w-4 h-4 text-brand-300"></i>
                    </div>
                    <span>Equal &amp; days-present splitting</span>
                </div>
                <div class="flex items-center gap-3 text-[13px] text-brand-100">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-brand-300"></i>
                    </div>
                    <span>Formatted Excel reports</span>
                </div>
                <div class="flex items-center gap-3 text-[13px] text-brand-100">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="share-2" class="w-4 h-4 text-brand-300"></i>
                    </div>
                    <span>Instant WhatsApp settlement summaries</span>
                </div>
            </div>
        </div>

        <!-- Right form panel -->
        <div class="py-10 px-8 sm:px-10 flex flex-col justify-center">

            <!-- Logo (mobile only) + heading -->
            <div class="text-center md:text-left mb-7">
                <img src="<?= base_url('/assets/smartsplit-horizontal.svg') ?>" alt="SmartSplit Logo"
                    class="w-full max-w-[220px] h-auto mb-5 mx-auto md:hidden">
                <h1 class="text-[24px] font-bold text-surface-900 tracking-[-0.02em] mb-1.5">Welcome back</h1>
                <p class="text-sm text-surface-500 m-0">Sign in to your SmartSplit account</p>
            </div>

        <!-- Flash messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="status-banner status-error mb-5">
                <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php elseif (session()->getFlashdata('success')): ?>
            <div class="status-banner status-success mb-5">
                <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
                <span><?= esc(session()->getFlashdata('success')) ?></span>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="post" action="<?= base_url('/auth/authenticate') ?>" id="loginForm" data-loading-submit>

            <?= csrf_field() ?>

            <!-- Email -->
            <div class="mb-[18px]">
                <label for="email" class="ss-label">Email address</label>
                <div class="field-icon-wrap">
                    <i data-lucide="mail" class="field-icon"></i>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required
                        autocomplete="email" class="ss-input pl-10">
                </div>
            </div>

            <!-- Password -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="ss-label mb-0">Password</label>
                    <a href="<?= base_url('/auth/forgotPassword') ?>"
                        class="text-xs font-semibold text-brand-600 no-underline hover:underline">
                        Forgot password?
                    </a>
                </div>
                <div class="field-icon-wrap">
                    <i data-lucide="lock" class="field-icon"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required
                        autocomplete="current-password" class="ss-input pl-10 pr-11">
                    <!-- Show/hide toggle -->
                    <button type="button" data-toggle-password="password"
                        class="absolute right-3 top-1/2 -translate-y-1/2 bg-transparent border-none cursor-pointer text-surface-400 p-1 flex items-center justify-center min-w-[32px] min-h-[32px]">
                        <i data-lucide="eye" class="w-[15px] h-[15px]"></i>
                    </button>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="ss-btn ss-btn-primary w-full"
                data-loading-text="Signing in…" data-loading-icon="loader">
                <i data-lucide="log-in" class="w-4 h-4"></i>
                <span>Sign in</span>
            </button>

        </form>

        <!-- Footer note -->
        <p class="text-center md:text-left text-xs text-surface-400 mt-6 m-0">
            SmartSplit &copy; <?= date('Y') ?> &mdash; Expense sharing made simple
        </p>

        </div>
    </div>
</div>

<?= $this->endSection() ?>