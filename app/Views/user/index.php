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

<!-- ── Hero Header ─────────────────────────────────────────────── -->
<div class="bg-brand-950 text-white rounded-2xl p-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-[0_8px_28px_rgba(26,27,75,.16)]">
    <div>
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-brand-200 text-xs font-semibold mb-2.5">
            <i data-lucide="users" class="w-3.5 h-3.5"></i>
            <span>Members &amp; Access</span>
        </div>
        <h1 class="text-[24px] font-extrabold tracking-[-0.03em] leading-tight m-0 text-white"><?= $pageTitle ?></h1>
        <p class="text-sm text-brand-200 mt-1 mb-0">Manage roommates, roles, passwords, and recovery codes</p>
    </div>
    <?php if ($isAdmin): ?>
        <button onclick="openAddModal()" class="ss-btn ss-btn-primary whitespace-nowrap">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            Add User
        </button>
    <?php endif; ?>
</div>

<!-- ── Users table card ────────────────────────────────────────── -->
<div class="ss-card border-t-2 border-t-brand-500">
    <div class="ss-card-header flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-[15px] font-bold text-surface-900 m-0">All Users</h2>
            <p class="text-[13px] text-surface-400 mt-[3px] mb-0">
                <span id="user-count">—</span> registered members
            </p>
        </div>
    </div>

    <div class="ss-table-wrap border-0 rounded-none">
        <table id="usersTable" class="w-full border-collapse" style="min-width:500px;">
            <thead>
                <tr class="bg-surface-50">
                    <th class="abs-th text-left">Member</th>
                    <th class="abs-th text-left">Email</th>
                    <th class="abs-th text-left">Role</th>
                    <?php if ($isAdmin): ?>
                        <th class="abs-th text-right">Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody id="users-tbody">
                <tr>
                    <td colspan="4" class="mini-table-empty-td">
                        <div class="flex flex-col items-center gap-2">
                            <i data-lucide="loader" class="w-5 h-5 text-surface-200"></i>
                            <span class="text-sm">Loading users…</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<!-- ══════════════════════════════════════════════════════════════
     ADD USER MODAL  (admin only)
════════════════════════════════════════════════════════════════ -->
<?php if ($isAdmin): ?>

    <div id="modal-backdrop" onclick="closeAddModal()" class="modal-backdrop" style="z-index:100;"></div>

    <div id="add-user-modal" class="modal-panel modal-shell" style="z-index:101;max-width:460px;">
        <div class="modal-header">
            <div class="modal-header-info">
                <div class="modal-header-icon bg-brand-50">
                    <i data-lucide="user-plus" class="w-4 h-4 text-brand-600"></i>
                </div>
                <div>
                    <h3 class="modal-header-title">Add New User</h3>
                    <p class="modal-header-subtitle">Fill in the details below</p>
                </div>
            </div>
            <button onclick="closeAddModal()" class="icon-btn icon-btn-muted icon-btn-sm">
                <i data-lucide="x"></i>
            </button>
        </div>

        <div class="modal-body">
            <form id="addUserForm" class="modal-form">

                <?= csrf_field() ?>

                <!-- Name -->
                <div class="field-group">
                    <label class="ss-label" for="u-name">Full Name</label>
                    <div class="field-icon-wrap">
                        <i data-lucide="user" class="field-icon"></i>
                        <input type="text" id="u-name" name="name" placeholder="e.g. Rahul Sharma" required
                            autocomplete="off" class="ss-input pl-[38px]">
                    </div>
                </div>

                <!-- Email -->
                <div class="field-group">
                    <label class="ss-label" for="u-email">Email Address</label>
                    <div class="field-icon-wrap">
                        <i data-lucide="mail" class="field-icon"></i>
                        <input type="email" id="u-email" name="email" placeholder="rahul@example.com" required
                            autocomplete="off" class="ss-input pl-[38px]">
                    </div>
                </div>

                <!-- Password -->
                <div class="field-group">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="ss-label mb-0" for="u-password">Password</label>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="generatePassword('u-password')"
                                class="text-xs font-semibold text-brand-600 bg-transparent border-none cursor-pointer flex items-center gap-1 px-1.5 py-1 rounded hover:bg-surface-100">
                                <i data-lucide="dices" class="w-3.5 h-3.5"></i> Generate
                            </button>
                            <button type="button" onclick="copyPasswordField('u-password')"
                                class="text-xs font-semibold text-surface-500 bg-transparent border-none cursor-pointer flex items-center gap-1 px-1.5 py-1 rounded hover:bg-surface-100">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i> Copy
                            </button>
                        </div>
                    </div>
                    <div class="field-icon-wrap">
                        <i data-lucide="lock" class="field-icon"></i>
                        <input type="password" id="u-password" name="password" placeholder="••••••••" required
                            autocomplete="new-password" class="ss-input pl-[38px] pr-11">
                        <button type="button" data-toggle-password="u-password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 bg-transparent border-none cursor-pointer text-surface-400 p-1 flex items-center justify-center min-w-[32px] min-h-[32px]">
                            <i data-lucide="eye" class="w-[15px] h-[15px]"></i>
                        </button>
                    </div>
                </div>

                <!-- Role -->
                <div class="field-group-lg">
                    <label class="ss-label" for="u-role">Role</label>
                    <div class="field-icon-wrap">
                        <i data-lucide="shield" class="field-icon"></i>
                        <select id="u-role" name="role" required class="ss-input ss-input-icon">
                            <option value="">— Select role —</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                        <i data-lucide="chevron-down" class="field-icon-trail"></i>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-2.5">
                    <button type="button" onclick="closeAddModal()" class="ss-btn ss-btn-ghost flex-1">Cancel</button>
                    <button type="submit" id="addUserBtn" class="ss-btn ss-btn-primary flex-[2]">
                        <i data-lucide="user-plus" class="w-[15px] h-[15px]" id="addUserBtnIcon"></i>
                        <span id="addUserBtnText">Save User</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

<?php endif; ?>

<!-- ══════════════════════════════════════════════════════════════
     RESET PASSWORD MODAL  (admin only)
════════════════════════════════════════════════════════════════ -->
<?php if ($isAdmin): ?>

    <div id="reset-backdrop" onclick="closeResetModal()" class="modal-backdrop" style="z-index:100;"></div>

    <div id="reset-pwd-modal" class="modal-panel modal-shell" style="z-index:101;max-width:420px;">
        <div class="modal-header">
            <div class="modal-header-info">
                <div class="modal-header-icon bg-yellow-100">
                    <i data-lucide="key-round" class="w-4 h-4 text-yellow-700"></i>
                </div>
                <div>
                    <h3 class="modal-header-title">Reset Password</h3>
                    <p id="reset-modal-subtitle" class="modal-header-subtitle">Set a new password for this user</p>
                </div>
            </div>
            <button onclick="closeResetModal()" class="icon-btn icon-btn-muted icon-btn-sm">
                <i data-lucide="x"></i>
            </button>
        </div>

        <div class="modal-body">
            <form id="resetPwdForm" class="modal-form">

                <?= csrf_field() ?>

                <input type="hidden" id="reset-user-id" value="">

                <!-- Info strip -->
                <div class="hint-box hint-warn" style="align-items:flex-start;margin-bottom:16px;">
                    <i data-lucide="info" class="w-[14px] h-[14px] flex-shrink-0 mt-px"></i>
                    <p class="m-0" style="line-height:1.5;">
                        The user will need to use this new password on their next login.
                        Share it with them securely.
                    </p>
                </div>

                <!-- New password -->
                <div class="field-group">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="ss-label mb-0" for="reset-pwd">New Password <span class="required-star">*</span></label>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="generatePassword('reset-pwd', { mirrorId: 'reset-pwd-confirm', afterFill: validateResetPwd })"
                                class="text-xs font-semibold text-brand-600 bg-transparent border-none cursor-pointer flex items-center gap-1 px-1.5 py-1 rounded hover:bg-surface-100">
                                <i data-lucide="dices" class="w-3.5 h-3.5"></i> Generate
                            </button>
                            <button type="button" onclick="copyPasswordField('reset-pwd')"
                                class="text-xs font-semibold text-surface-500 bg-transparent border-none cursor-pointer flex items-center gap-1 px-1.5 py-1 rounded hover:bg-surface-100">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i> Copy
                            </button>
                        </div>
                    </div>
                    <div class="field-icon-wrap">
                        <i data-lucide="lock" class="field-icon"></i>
                        <input type="password" id="reset-pwd" name="password" placeholder="Min. 6 characters" required
                            autocomplete="new-password" class="ss-input pl-[38px] pr-11" oninput="validateResetPwd()">
                        <button type="button" data-toggle-password="reset-pwd"
                            class="absolute right-3 top-1/2 -translate-y-1/2 bg-transparent border-none cursor-pointer text-surface-400 p-1 flex items-center justify-center min-w-[32px] min-h-[32px]">
                            <i data-lucide="eye" class="w-[15px] h-[15px]"></i>
                        </button>
                    </div>
                    <p id="reset-pwd-error" class="field-hint hidden">Password must be at least 6 characters.</p>
                </div>

                <!-- Confirm password -->
                <div class="field-group-lg">
                    <label class="ss-label" for="reset-pwd-confirm">Confirm Password <span class="required-star">*</span></label>
                    <div class="field-icon-wrap">
                        <i data-lucide="lock" class="field-icon"></i>
                        <input type="password" id="reset-pwd-confirm" placeholder="Re-enter password" required
                            autocomplete="new-password" class="ss-input pl-[38px]" oninput="validateResetPwd()">
                    </div>
                    <p id="reset-match-error" class="field-hint hidden">Passwords do not match.</p>
                </div>

                <!-- Actions -->
                <div class="flex gap-2.5">
                    <button type="button" onclick="closeResetModal()" class="ss-btn ss-btn-ghost flex-1">Cancel</button>
                    <button type="submit" id="resetPwdSubmitBtn" class="ss-btn ss-btn-primary flex-[2]">
                        <i data-lucide="key-round" class="w-[15px] h-[15px]" id="resetPwdSubmitIcon"></i>
                        <span id="resetPwdSubmitText">Reset Password</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

<?php endif; ?>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    lucide.createIcons();

    // Avatar color + initials now live globally in app.js
    // (window.avatarColor / window.initials) — no longer copy-pasted
    // per view. Call sites below (avatarColor(...), initials(...))
    // are unchanged; they now resolve to the global versions.

    // ══════════════════════════════════════════════════════════════
    // loadUsers() — row template. Role badge reuses .ss-badge +
    // Tailwind color utilities (bg-brand-100/text-brand-700 for
    // Admin, bg-surface-100/text-surface-600 for User — both exact
    // hex matches to the originals). Action buttons reuse
    // .row-action-btn plus a color modifier each. Row hover's
    // onmouseover/onmouseout is gone — #users-tbody's wrapper already
    // has `.ss-table-wrap`, which already carries the app-wide
    // `tbody tr:hover` rule.
    // ══════════════════════════════════════════════════════════════
    function loadUsers() {
        $.get('/user/getUsers', function(res) {
            const users = res.data || [];
            document.getElementById('user-count').textContent = users.length;

            const isAdmin = <?= $isAdmin ?>;
            const tbody = document.getElementById('users-tbody');

            if (users.length === 0) {
                tbody.innerHTML = `
        <tr>
            <td colspan="${isAdmin ? 4 : 3}" class="mini-table-empty-td">
                <div class="flex flex-col items-center gap-2">
                    <i data-lucide="users" class="w-6 h-6 text-surface-200"></i>
                    <span class="text-sm">No users found</span>
                </div>
            </td>
        </tr>`;
                lucide.createIcons({
                    nodes: [tbody]
                });
                return;
            }

            tbody.innerHTML = users.map(function(u) {
                const [bg, fg] = avatarColor(u.name);
                const isAdminRole = u.role === 'admin';
                const roleBadgeClass = isAdminRole ? 'bg-brand-100 text-brand-700' : 'bg-surface-100 text-surface-600';
                const badgeTxt = isAdminRole ? 'Admin' : 'User';
                // Escaped once, reused everywhere this name/email is interpolated
                // below — including inside data-name="..." attributes, since an
                // unescaped double quote in a name would otherwise break out of
                // the attribute.
                const safeName = window.escHtml(u.name);
                const safeEmail = window.escHtml(u.email);

                return `<tr style="border-bottom:1px solid #f1f5f9;">

        <td class="abs-td" style="white-space:nowrap;">
            <div class="flex items-center gap-2.5">
                <div class="avatar-circle" style="width:36px;height:36px;font-size:13px;background:${bg};color:${fg};">
                    ${initials(u.name)}
                </div>
                <div class="text-sm font-semibold text-surface-900">${safeName || '—'}</div>
            </div>
        </td>

        <td class="abs-td">
            <span class="text-[13px] text-surface-500">${safeEmail || '—'}</span>
        </td>

        <td class="abs-td" style="white-space:nowrap;">
            <span class="ss-badge ${roleBadgeClass}" style="gap:5px;">
                <i data-lucide="${isAdminRole ? 'shield' : 'user'}" class="w-[11px] h-[11px]"></i>
                ${badgeTxt}
            </span>
        </td>

        ${isAdmin ? `
        <td class="abs-td text-right" style="white-space:nowrap;">
            <div class="action-menu-wrap">
                <button type="button" class="action-menu-trigger" aria-label="Actions">
                    <i data-lucide="more-vertical" class="w-4 h-4"></i>
                </button>
                <div class="action-menu-dropdown">
                    <button class="action-menu-item toggleRoleBtn ${isAdminRole ? 'action-menu-warn' : ''}"
                        data-id="${u.id}" data-name="${safeName}" data-role="${u.role}">
                        <i data-lucide="${isAdminRole ? 'shield-off' : 'shield-check'}" class="w-3.5 h-3.5"></i>
                        ${isAdminRole ? 'Demote to User' : 'Promote to Admin'}
                    </button>
                    <button class="action-menu-item resetPwdBtn" data-id="${u.id}" data-name="${safeName}">
                        <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
                        Reset Password
                    </button>
                    <button class="action-menu-item regenRecoveryBtn" data-id="${u.id}" data-name="${safeName}">
                        <i data-lucide="life-buoy" class="w-3.5 h-3.5"></i>
                        Recovery Code
                    </button>
                    <div class="action-menu-divider"></div>
                    <button class="action-menu-item deleteUserBtn action-menu-danger" data-id="${u.id}" data-name="${safeName}">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        Delete User
                    </button>
                </div>
            </div>
        </td>` : ''}
    </tr>`;
            }).join('');

            lucide.createIcons({
                nodes: [tbody]
            });
            initActionMenus(tbody);

            // ── Delete handler ────────────────────────────────────────────
            document.querySelectorAll('.deleteUserBtn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name; // browser decodes entities back automatically
                    ssConfirm({
                        title: 'Delete User',
                        message: 'Are you sure you want to delete user "' + name + '"? This cannot be undone.',
                        confirmText: 'Delete',
                        onConfirm: function() {
                            $.ajax({
                                url: '/user/deleteUser/' + id,
                                type: 'DELETE',
                                success: function() {
                                    ssToast('User deleted successfully.', 'success');
                                    loadUsers();
                                },
                                error: function() {
                                    ssToast('Failed to delete user.', 'error');
                                }
                            });
                        }
                    });
                });
            });

            // ── Role toggle handler ──────────────────────────────────────
            document.querySelectorAll('.toggleRoleBtn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const current = this.dataset.role;
                    const action = current === 'admin' ? 'Demote to User' : 'Promote to Admin';
                    ssConfirm({
                        title: 'Update User Role',
                        message: 'Are you sure you want to ' + action.toLowerCase() + ' "' + name + '"?',
                        confirmText: action,
                        onConfirm: function() {
                            $.ajax({
                                url: '/user/updateRole/' + id,
                                type: 'POST',
                                success: function(res) {
                                    if (res.status === 'success') {
                                        ssToast(name + ' is now ' + (res.new_role === 'admin' ? 'an Admin' : 'a User') + '.', 'success');
                                        loadUsers();
                                    } else {
                                        ssToast(res.message || 'Could not update role.', 'error');
                                    }
                                },
                                error: function(xhr) {
                                    ssToast((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong.', 'error');
                                }
                            });
                        }
                    });
                });
            });

            // ── Reset password handler ───────────────────────────────────
            document.querySelectorAll('.resetPwdBtn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    openResetModal(this.dataset.id, this.dataset.name);
                });
            });

            // ── Regenerate recovery code handler ─────────────────────────
            document.querySelectorAll('.regenRecoveryBtn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    ssConfirm({
                        title: 'Regenerate Recovery Code',
                        message: 'This creates a new recovery code for "' + name + '" and invalidates their old one immediately. Continue?',
                        confirmText: 'Regenerate',
                        onConfirm: function() {
                            $.ajax({
                                url: '/user/regenerateRecoveryCode/' + id,
                                type: 'POST',
                                success: function(res) {
                                    if (res.status === 'success') {
                                        window.showRecoveryCode(res.recovery_code, {
                                            title: 'New Recovery Code',
                                            subtitle: 'For ' + name + ' — share it with them securely'
                                        });
                                    } else {
                                        ssToast(res.message || 'Could not generate recovery code.', 'error');
                                    }
                                },
                                error: function(xhr) {
                                    ssToast((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong.', 'error');
                                }
                            });
                        }
                    });
                });
            });

        }); // end $.get
    } // end loadUsers

    loadUsers();


    // ══════════════════════════════════════════════════════════════
    // Add user modal — display:'block' → 'flex' (now uses .modal-shell,
    // same fix as expensetype/expense/absentday).
    // ══════════════════════════════════════════════════════════════
    function openAddModal() {
        window.ssModalOpen({
            modalId: 'add-user-modal',
            backdropId: 'modal-backdrop',
            display: 'flex',
            focusId: 'u-name'
        });
    }

    function closeAddModal() {
        window.ssModalClose({
            modalId: 'add-user-modal',
            backdropId: 'modal-backdrop',
            onClosed: function() {
                document.getElementById('addUserForm').reset();
                resetAddBtn();
            }
        });
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddModal();
            closeResetModal();
        }
    });


    // ══════════════════════════════════════════════════════════════
    // Button loading-state icon swaps (add/reset submit buttons) —
    // these stay page-specific since each pairs a loading state with
    // bespoke AJAX success/error handling. Password-toggle icon swaps
    // (u-password, reset-pwd) are gone from here entirely — they're
    // now wired globally via data-toggle-password + initPasswordToggles()
    // in app.js, same as login.php and profile.php.
    // ══════════════════════════════════════════════════════════════
    function setAddBtnLoading() {
        const btn = document.getElementById('addUserBtn');
        const text = document.getElementById('addUserBtnText');
        btn.disabled = true;
        btn.style.opacity = '0.75';
        text.textContent = 'Saving…';
        window.setLucideIcon('addUserBtnIcon', 'loader');
    }

    function resetAddBtn() {
        const btn = document.getElementById('addUserBtn');
        if (!btn) return;
        const text = document.getElementById('addUserBtnText');
        btn.disabled = false;
        btn.style.opacity = '1';
        text.textContent = 'Save User';
        window.setLucideIcon('addUserBtnIcon', 'user-plus');
    }

    const addForm = document.getElementById('addUserForm');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            setAddBtnLoading();
            $.ajax({
                url: '/user/addUser',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.status === 'success') {
                        ssToast('User added successfully!', 'success');
                        closeAddModal();
                        loadUsers();
                        if (res.recovery_code) {
                            window.showRecoveryCode(res.recovery_code, {
                                title: 'Recovery Code Created',
                                subtitle: 'Give this to the new user along with their password'
                            });
                        }
                    } else {
                        ssToast(res.message || 'Could not add user.', 'error');
                        resetAddBtn();
                    }
                },
                error: function(xhr) {
                    ssToast(xhr.responseJSON?.message || 'Something went wrong.', 'error');
                    resetAddBtn();
                }
            });
        });
    }


    // ── Reset password modal ─────────────────────────────────────────
    let resetUserId = null;

    function openResetModal(id, name) {
        resetUserId = id;
        document.getElementById('reset-user-id').value = id;
        document.getElementById('reset-modal-subtitle').textContent = 'Set a new password for ' + name;
        document.getElementById('reset-pwd').value = '';
        document.getElementById('reset-pwd-confirm').value = '';
        document.getElementById('reset-pwd-error').classList.add('hidden');
        document.getElementById('reset-match-error').classList.add('hidden');
        document.getElementById('reset-pwd').style.borderColor = '#e2e8f0';
        document.getElementById('reset-pwd-confirm').style.borderColor = '#e2e8f0';
        window.ssModalOpen({
            modalId: 'reset-pwd-modal',
            backdropId: 'reset-backdrop',
            display: 'flex',
            focusId: 'reset-pwd'
        });
    }

    function closeResetModal() {
        window.ssModalClose({
            modalId: 'reset-pwd-modal',
            backdropId: 'reset-backdrop',
            onClosed: function() {
                resetAddResetBtn();
                resetUserId = null;
            }
        });
    }

    function validateResetPwd() {
        const pwd = document.getElementById('reset-pwd').value;
        const confirm = document.getElementById('reset-pwd-confirm').value;
        const lenErr = document.getElementById('reset-pwd-error');
        const matchErr = document.getElementById('reset-match-error');
        const pwdInput = document.getElementById('reset-pwd');
        const confInput = document.getElementById('reset-pwd-confirm');

        if (pwd.length > 0 && pwd.length < 6) {
            lenErr.classList.remove('hidden');
            pwdInput.style.borderColor = '#ef4444';
        } else {
            lenErr.classList.add('hidden');
            pwdInput.style.borderColor = '#e2e8f0';
        }
        if (confirm.length > 0 && pwd !== confirm) {
            matchErr.classList.remove('hidden');
            confInput.style.borderColor = '#ef4444';
        } else {
            matchErr.classList.add('hidden');
            confInput.style.borderColor = '#e2e8f0';
        }
    }

    function setResetBtnLoading() {
        const btn = document.getElementById('resetPwdSubmitBtn');
        if (!btn) return;
        btn.disabled = true;
        btn.style.opacity = '0.75';
        document.getElementById('resetPwdSubmitText').textContent = 'Resetting…';
        window.setLucideIcon('resetPwdSubmitIcon', 'loader');
    }

    function resetAddResetBtn() {
        const btn = document.getElementById('resetPwdSubmitBtn');
        if (!btn) return;
        btn.disabled = false;
        btn.style.opacity = '1';
        document.getElementById('resetPwdSubmitText').textContent = 'Reset Password';
        window.setLucideIcon('resetPwdSubmitIcon', 'key-round');
    }

    const resetForm = document.getElementById('resetPwdForm');
    if (resetForm) {
        resetForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const pwd = document.getElementById('reset-pwd').value;
            const confirm = document.getElementById('reset-pwd-confirm').value;
            if (pwd.length < 6) {
                document.getElementById('reset-pwd-error').classList.remove('hidden');
                return;
            }
            if (pwd !== confirm) {
                document.getElementById('reset-match-error').classList.remove('hidden');
                return;
            }
            setResetBtnLoading();
            $.ajax({
                url: '/user/resetPassword/' + resetUserId,
                type: 'POST',
                data: {
                    password: pwd
                },
                success: function(res) {
                    if (res.status === 'success') {
                        ssToast('Password reset successfully.', 'success');
                        closeResetModal();
                    } else {
                        ssToast(res.message || 'Failed to reset password.', 'error');
                        resetAddResetBtn();
                    }
                },
                error: function(xhr) {
                    ssToast(xhr.responseJSON?.message || 'Something went wrong.', 'error');
                    resetAddResetBtn();
                }
            });
        });
    }
</script>
<?= $this->endSection() ?>