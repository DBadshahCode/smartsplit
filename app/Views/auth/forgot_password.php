<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Forgot Password<?= $this->endSection() ?>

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
                    Account recovery made simple.
                </h2>
                <p class="text-sm text-brand-200 leading-relaxed m-0">
                    Use the one-time recovery code from your profile or admin to securely reset your password.
                </p>
            </div>

            <div class="flex flex-col gap-3.5 pt-8 border-t border-white/10">
                <div class="flex items-center gap-3 text-[13px] text-brand-100">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="shield-check" class="w-4 h-4 text-brand-300"></i>
                    </div>
                    <span>One-time hashed recovery codes</span>
                </div>
                <div class="flex items-center gap-3 text-[13px] text-brand-100">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="lock" class="w-4 h-4 text-brand-300"></i>
                    </div>
                    <span>Rate-limited for account safety</span>
                </div>
            </div>
        </div>

        <!-- Right form panel -->
        <div class="py-10 px-8 sm:px-10 flex flex-col justify-center">

            <div class="text-center md:text-left mb-7">
                <img src="<?= base_url('/assets/smartsplit-horizontal.svg') ?>" alt="SmartSplit Logo"
                    class="w-full max-w-[220px] h-auto mb-5 mx-auto md:hidden">
                <h1 class="text-[24px] font-bold text-surface-900 tracking-[-0.02em] mb-1.5">Reset your password</h1>
                <p class="text-sm text-surface-500 m-0">Enter your email and recovery code to set a new password</p>
            </div>

        <!-- Flash messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="status-banner status-error mb-5">
                <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="status-banner status-error mb-5" style="align-items:flex-start;">
                <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0 mt-px"></i>
                <div>
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <div><?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="post" action="<?= base_url('/auth/resetWithRecoveryCode') ?>" id="forgotForm" data-loading-submit>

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

            <!-- Recovery code -->
            <div class="mb-[18px]">
                <label for="recovery_code" class="ss-label">Recovery code</label>
                <div class="field-icon-wrap">
                    <i data-lucide="key-round" class="field-icon"></i>
                    <input type="text" id="recovery_code" name="recovery_code" placeholder="XXXX-XXXX-XXXX-XXXX"
                        required autocomplete="off" class="ss-input pl-10 font-mono uppercase"
                        style="letter-spacing:.03em;">
                </div>
                <p class="text-xs text-surface-400 mt-1.5 m-0">
                    This was shown once when your account was created. Don't have it? Ask your admin to
                    regenerate one for you.
                </p>
            </div>

            <!-- New password -->
            <div class="mb-[18px]">
                <label for="password" class="ss-label">New password</label>
                <div class="field-icon-wrap">
                    <i data-lucide="lock" class="field-icon"></i>
                    <input type="password" id="password" name="password" placeholder="At least 6 characters"
                        required autocomplete="new-password" class="ss-input pl-10 pr-11">
                    <button type="button" data-toggle-password="password"
                        class="absolute right-3 top-1/2 -translate-y-1/2 bg-transparent border-none cursor-pointer text-surface-400 p-1 flex items-center justify-center min-w-[32px] min-h-[32px]">
                        <i data-lucide="eye" class="w-[15px] h-[15px]"></i>
                    </button>
                </div>
            </div>

            <!-- Confirm password -->
            <div class="mb-6">
                <label for="password_confirm" class="ss-label">Confirm new password</label>
                <div class="field-icon-wrap">
                    <i data-lucide="lock" class="field-icon"></i>
                    <input type="password" id="password_confirm" name="password_confirm" placeholder="Re-enter password"
                        required autocomplete="new-password" class="ss-input pl-10 pr-11">
                    <button type="button" data-toggle-password="password_confirm"
                        class="absolute right-3 top-1/2 -translate-y-1/2 bg-transparent border-none cursor-pointer text-surface-400 p-1 flex items-center justify-center min-w-[32px] min-h-[32px]">
                        <i data-lucide="eye" class="w-[15px] h-[15px]"></i>
                    </button>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="ss-btn ss-btn-primary w-full"
                data-loading-text="Resetting…" data-loading-icon="loader">
                <i data-lucide="key-round" class="w-4 h-4"></i>
                <span>Reset password</span>
            </button>

        </form>

        <p class="text-center md:text-left text-xs text-surface-400 mt-6 m-0">
            <a href="<?= base_url('/auth/login') ?>" class="text-brand-600 font-semibold no-underline hover:underline">
                &larr; Back to sign in
            </a>
        </p>

        </div>
    </div>
</div>

<?= $this->endSection() ?>