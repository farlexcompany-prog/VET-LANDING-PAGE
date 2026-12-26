<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
farlex_require_super_admin();

$me = farlex_current_admin_user();
$myId = (string) ($me['id'] ?? '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!farlex_verify_csrf(is_string($token) ? $token : null)) {
        $error = 'Security token expired. Please try again.';
    } else {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'create') {
            try {
                $newUser = farlex_create_admin_user(
                    (string) ($_POST['username'] ?? ''),
                    (string) ($_POST['full_name'] ?? ''),
                    (string) ($_POST['password'] ?? ''),
                    (string) ($_POST['role'] ?? 'editor')
                );
                farlex_flash('success', 'Created admin account @' . $newUser['username'] . ' (' . ($newUser['role'] === 'super_admin' ? 'Super Admin' : 'Editor') . ').');
                header('Location: users.php');
                exit;
            } catch (Throwable $e) {
                $error = $e->getMessage();
            }
        } elseif ($action === 'toggle_active') {
            $targetId = trim((string) ($_POST['id'] ?? ''));
            $users = farlex_get_admin_users();
            $activeSupers = farlex_count_active_super_admins($users);
            foreach ($users as &$u) {
                if (($u['id'] ?? '') !== $targetId) {
                    continue;
                }
                if ($targetId === $myId) {
                    $error = 'You cannot deactivate your own account.';
                    break;
                }
                $willDeactivate = !empty($u['active']);
                if ($willDeactivate && ($u['role'] ?? '') === 'super_admin' && $activeSupers <= 1) {
                    $error = 'Cannot deactivate the last active Super Admin.';
                    break;
                }
                $u['active'] = !$willDeactivate;
                farlex_save_admin_users($users);
                farlex_flash('success', '@' . $u['username'] . ($u['active'] ? ' reactivated.' : ' deactivated. Access revoked immediately.'));
                header('Location: users.php');
                exit;
            }
            unset($u);
        } elseif ($action === 'change_role') {
            $targetId = trim((string) ($_POST['id'] ?? ''));
            $newRole = ($_POST['role'] ?? 'editor') === 'super_admin' ? 'super_admin' : 'editor';
            $users = farlex_get_admin_users();
            $activeSupers = farlex_count_active_super_admins($users);
            foreach ($users as &$u) {
                if (($u['id'] ?? '') !== $targetId) {
                    continue;
                }
                if (($u['role'] ?? '') === 'super_admin' && $newRole !== 'super_admin' && !empty($u['active']) && $activeSupers <= 1) {
                    $error = 'At least one active Super Admin is required.';
                    break;
                }
                $u['role'] = $newRole;
                farlex_save_admin_users($users);
                farlex_flash('success', 'Updated role for @' . $u['username'] . ' to ' . ($newRole === 'super_admin' ? 'Super Admin' : 'Editor') . '.');
                header('Location: users.php');
                exit;
            }
            unset($u);
        } elseif ($action === 'reset_password') {
            $targetId = trim((string) ($_POST['id'] ?? ''));
            $newPwd = (string) ($_POST['new_password'] ?? '');
            if (strlen($newPwd) < 8) {
                $error = 'New password must be at least 8 characters long.';
            } elseif (farlex_update_admin_user_password($targetId, $newPwd)) {
                farlex_flash('success', 'Password reset successfully.');
                header('Location: users.php');
                exit;
            } else {
                $error = 'Admin user not found.';
            }
        } elseif ($action === 'delete') {
            $targetId = trim((string) ($_POST['id'] ?? ''));
            if ($targetId === $myId) {
                $error = 'You cannot delete your own account.';
            } else {
                $users = farlex_get_admin_users();
                $activeSupers = farlex_count_active_super_admins($users);
                $target = farlex_find_admin_user_by_id($targetId);
                if ($target === null) {
                    $error = 'Admin user not found.';
                } elseif (($target['role'] ?? '') === 'super_admin' && !empty($target['active']) && $activeSupers <= 1) {
                    $error = 'Cannot delete the last active Super Admin.';
                } else {
                    $next = array_values(array_filter($users, static fn(array $u): bool => ($u['id'] ?? '') !== $targetId));
                    farlex_save_admin_users($next);
                    farlex_flash('success', 'Removed admin account @' . $target['username'] . '.');
                    header('Location: users.php');
                    exit;
                }
            }
        }
    }
}

$users = farlex_get_admin_users();
$csrf = farlex_csrf_token();
admin_render_header('Admin Users & Access', 'users');
?>

<?php if ($error !== ''): ?>
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold rounded-2xl px-4 py-3.5 flex items-center gap-2.5">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><?= farlex_e($error) ?></span>
    </div>
<?php endif; ?>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    <!-- Create New Admin Account -->
    <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center gap-2.5 mb-1">
            <span class="w-9 h-9 rounded-xl bg-emerald-50 text-forest flex items-center justify-center"><i class="fa-solid fa-user-plus"></i></span>
            <h2 class="font-heading font-extrabold text-lg text-slate-900">Create Admin ID</h2>
        </div>
        <p class="text-xs text-slate-500 mb-5">Only accounts listed here can access the Farlex Admin CMS portal.</p>

        <form method="POST" action="users.php" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
            <input type="hidden" name="action" value="create">

            <div>
                <label for="full_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Full Name</label>
                <input id="full_name" name="full_name" type="text" required placeholder="e.g. Rajesh Sharma"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            </div>

            <div>
                <label for="username" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Login Username (ID)</label>
                <input id="username" name="username" type="text" required pattern="[A-Za-z0-9._-]{3,32}" placeholder="e.g. rajesh.farlex"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-forest">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Password (min 8 chars)</label>
                <input id="password" name="password" type="password" required minlength="8" placeholder="Create strong password"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            </div>

            <div>
                <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Access Role</label>
                <select id="role" name="role" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-forest">
                    <option value="editor">Editor (Products, CSV Import, Pages, Inquiries)</option>
                    <option value="super_admin">Super Admin (Full access + Manage Admin Users)</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-forest hover:bg-emeraldVet text-white font-bold text-sm py-3 rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                <i class="fa-solid fa-user-shield text-gold"></i> Create Authorized Account
            </button>
        </form>
    </div>

    <!-- Authorized Users List -->
    <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="font-heading font-extrabold text-base text-slate-900">Authorized Admin Accounts</h2>
                <p class="text-xs text-slate-500">Deactivating an account immediately blocks their CMS access.</p>
            </div>
            <span class="text-xs font-bold bg-emerald-50 text-forest px-3 py-1 rounded-full"><?= count($users) ?> accounts</span>
        </div>

        <div class="divide-y divide-slate-100">
            <?php foreach ($users as $u): ?>
                <?php
                $isMe = ($u['id'] ?? '') === $myId;
                $isActive = !empty($u['active']);
                $isSuper = ($u['role'] ?? '') === 'super_admin';
                ?>
                <div class="p-5 space-y-3 hover:bg-slate-50/70 transition-colors">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-full <?= $isSuper ? 'bg-forest text-gold' : 'bg-slate-100 text-slate-700' ?> flex items-center justify-center font-heading font-extrabold text-sm shrink-0">
                                <?= farlex_e(strtoupper(substr((string) ($u['full_name'] ?: $u['username']), 0, 1))) ?>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-heading font-extrabold text-slate-900"><?= farlex_e((string) ($u['full_name'] ?: $u['username'])) ?></span>
                                    <span class="font-mono text-xs text-slate-500">@<?= farlex_e((string) $u['username']) ?></span>
                                    <?php if ($isMe): ?>
                                        <span class="text-[10px] font-bold bg-sky-50 text-sky-700 px-2 py-0.5 rounded-full">You</span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 mt-1 text-[11px]">
                                    <span class="font-bold px-2 py-0.5 rounded-full <?= $isSuper ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' ?>">
                                        <?= $isSuper ? 'Super Admin' : 'Editor' ?>
                                    </span>
                                    <span class="font-bold px-2 py-0.5 rounded-full <?= $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>">
                                        <?= $isActive ? 'Active' : 'Deactivated' ?>
                                    </span>
                                    <span class="text-slate-400">
                                        Last login: <?= !empty($u['last_login_at']) ? farlex_e(str_replace('T', ' ', substr((string) $u['last_login_at'], 0, 16))) . ' UTC' : 'Never' ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <?php if (!$isMe): ?>
                                <form method="POST" action="users.php" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                                    <input type="hidden" name="action" value="toggle_active">
                                    <input type="hidden" name="id" value="<?= farlex_e((string) $u['id']) ?>">
                                    <button type="submit" class="text-xs font-bold px-3 py-1.5 rounded-lg border transition-colors <?= $isActive ? 'bg-amber-50 border-amber-200 text-amber-800 hover:bg-amber-100' : 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100' ?>">
                                        <?= $isActive ? 'Deactivate' : 'Activate' ?>
                                    </button>
                                </form>

                                <form method="POST" action="users.php" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                                    <input type="hidden" name="action" value="change_role">
                                    <input type="hidden" name="id" value="<?= farlex_e((string) $u['id']) ?>">
                                    <input type="hidden" name="role" value="<?= $isSuper ? 'editor' : 'super_admin' ?>">
                                    <button type="submit" class="text-xs font-bold px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors">
                                        Make <?= $isSuper ? 'Editor' : 'Super Admin' ?>
                                    </button>
                                </form>

                                <form method="POST" action="users.php" class="inline" onsubmit="return confirm('Delete @<?= farlex_e(addslashes((string) $u['username'])) ?> permanently?');">
                                    <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= farlex_e((string) $u['id']) ?>">
                                    <button type="submit" title="Delete User" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 inline-flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Inline Password Reset -->
                    <form method="POST" action="users.php" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-slate-100">
                        <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                        <input type="hidden" name="action" value="reset_password">
                        <input type="hidden" name="id" value="<?= farlex_e((string) $u['id']) ?>">
                        <input type="password" name="new_password" required minlength="8" placeholder="Set new password for @<?= farlex_e((string) $u['username']) ?> (min 8 chars)"
                               class="flex-1 text-xs px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-forest">
                        <button type="submit" class="text-xs font-bold bg-forest hover:bg-emeraldVet text-white px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
                            <i class="fa-solid fa-key text-gold mr-1"></i> Reset Password
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php admin_render_footer(); ?>
