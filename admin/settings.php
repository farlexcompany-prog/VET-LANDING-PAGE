<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
farlex_require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!farlex_verify_csrf(is_string($token) ? $token : null)) {
        $error = 'Security token expired.';
    } else {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $me = farlex_current_admin_user();

        if ($me === null || !password_verify($current, (string) ($me['password_hash'] ?? ''))) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 8) {
            $error = 'New password must be at least 8 characters long.';
        } elseif ($new !== $confirm) {
            $error = 'New passwords do not match.';
        } else {
            farlex_update_admin_user_password((string) $me['id'], $new);
            farlex_flash('success', 'Your password has been updated successfully.');
            header('Location: settings.php');
            exit;
        }
    }
}

$products = farlex_get_all_products();
$inquiries = farlex_get_inquiries();
$users = farlex_get_admin_users();
$csrf = farlex_csrf_token();

admin_render_header('CMS Settings', 'settings');
?>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h2 class="font-heading font-extrabold text-xl text-slate-900 mb-1">Change Admin Password</h2>
        <p class="text-xs text-slate-500 mb-6">Update the password used to access the Farlex Admin CMS portal.</p>

        <?php if ($error !== ''): ?>
            <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-xl px-4 py-3 flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?= farlex_e($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="settings.php" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
            <div>
                <label for="current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Current Password</label>
                <input id="current_password" name="current_password" type="password" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            </div>
            <div>
                <label for="new_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">New Password (min 8 chars)</label>
                <input id="new_password" name="new_password" type="password" required minlength="8" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            </div>
            <div>
                <label for="confirm_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Confirm New Password</label>
                <input id="confirm_password" name="confirm_password" type="password" required minlength="8" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            </div>
            <button type="submit" class="bg-forest hover:bg-emeraldVet text-white font-bold text-sm px-6 py-3 rounded-xl shadow-sm transition-colors">
                <i class="fa-solid fa-key text-gold mr-1.5"></i> Update Password
            </button>
        </form>
    </div>

    <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h3 class="font-heading font-extrabold text-base text-slate-900">CMS Storage Info</h3>
        <div class="space-y-3 text-xs">
            <div class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-xl p-3">
                <span class="font-bold text-slate-600">Products Store</span>
                <span class="font-mono text-forest font-bold">storage/products.json (<?= count($products) ?>)</span>
            </div>
            <div class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-xl p-3">
                <span class="font-bold text-slate-600">Inquiries Log</span>
                <span class="font-mono text-forest font-bold">storage/inquiries.json (<?= count($inquiries) ?>)</span>
            </div>
            <div class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-xl p-3">
                <span class="font-bold text-slate-600">Admin Users</span>
                <span class="font-mono text-forest font-bold">storage/admin_users.json (<?= count($users) ?>)</span>
            </div>
            <div class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-xl p-3">
                <span class="font-bold text-slate-600">Uploads Folder</span>
                <span class="font-mono text-forest font-bold">uploads/products/</span>
            </div>
            <div class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-xl p-3">
                <span class="font-bold text-slate-600">PHP Version</span>
                <span class="font-mono text-slate-800 font-bold"><?= farlex_e(PHP_VERSION) ?></span>
            </div>
        </div>
    </div>
</div>

<?php admin_render_footer(); ?>
