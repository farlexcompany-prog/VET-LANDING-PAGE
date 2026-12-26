<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/repository.php';
require_once dirname(__DIR__) . '/includes/logo.php';

if (farlex_is_admin_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!farlex_verify_csrf(is_string($token) ? $token : null)) {
        $error = 'Security token expired. Please refresh and try again.';
    } else {
        $user = farlex_find_admin_user_by_username($username);
        if ($user === null || !password_verify($password, (string) ($user['password_hash'] ?? ''))) {
            $error = 'Invalid username or password.';
        } elseif (empty($user['active'])) {
            $error = 'This admin account has been deactivated. Contact a Super Admin.';
        } else {
            session_regenerate_id(true);
            $_SESSION['farlex_admin_auth'] = true;
            $_SESSION['farlex_admin_id'] = (string) $user['id'];
            $_SESSION['farlex_admin_user'] = (string) $user['username'];
            $_SESSION['farlex_admin_role'] = (string) ($user['role'] ?? 'editor');
            farlex_update_admin_user_login((string) $user['id']);
            farlex_flash('success', 'Welcome back, ' . ($user['full_name'] ?: $user['username']) . '!');
            header('Location: index.php');
            exit;
        }
    }
}
$csrf = farlex_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Farlex Animal Health</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], heading: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        forest: { DEFAULT: '#064e3b', dark: '#022c22' },
                        emeraldVet: '#047857',
                        gold: { DEFAULT: '#d4af37', light: '#f3d77c' },
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-forest-dark via-forest to-emeraldVet flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-white/20 overflow-hidden">
        <div class="p-8 pb-6 text-center border-b border-slate-100">
            <div class="inline-flex justify-center mb-2">
                <?= render_farlex_logo('header') ?>
            </div>
            <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-emeraldVet bg-emerald-50 px-3 py-1 rounded-full">
                <i class="fa-solid fa-shield-halved text-gold"></i> Admin CMS Portal
            </div>
            <h1 class="font-heading font-extrabold text-2xl text-slate-900 mt-3">Sign in to Backend</h1>
            <p class="text-xs text-slate-500 mt-1">Manage products, upload images, and preview single pages.</p>
        </div>

        <form method="POST" action="login.php" class="p-8 space-y-5">
            <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">

            <?php if ($error !== ''): ?>
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-xl px-4 py-3 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= farlex_e($error) ?></span>
                </div>
            <?php endif; ?>

            <div>
                <label for="username" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Username</label>
                <div class="relative">
                    <i class="fa-solid fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input id="username" name="username" type="text" required autocomplete="username" value="admin"
                           class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter admin password"
                           class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
                </div>
            </div>

            <button type="submit" class="w-full bg-forest hover:bg-emeraldVet text-white font-bold text-sm py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-right-to-bracket text-gold"></i> Sign In to CMS
            </button>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-[11px] text-slate-600 leading-relaxed text-center">
                Default credentials: <strong>admin</strong> / <strong>Farlex@2026</strong><br>
                Change anytime inside <em>Settings</em> after signing in.
            </div>

            <div class="text-center pt-1">
                <a href="../index.php" class="text-xs font-bold text-forest hover:text-emeraldVet inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Website
                </a>
            </div>
        </form>
    </div>
</body>
</html>
