<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
farlex_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!farlex_verify_csrf(is_string($token) ? $token : null)) {
        farlex_flash('error', 'Security token expired.');
    } else {
        $id = trim((string) ($_POST['id'] ?? ''));
        if ($id !== '' && farlex_delete_inquiry($id)) {
            farlex_flash('success', 'Inquiry deleted.');
        }
    }
    header('Location: inquiries.php');
    exit;
}

$inquiries = farlex_get_inquiries();
$csrf = farlex_csrf_token();
admin_render_header('Customer Inquiries', 'inquiries');
?>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <div>
            <h2 class="font-heading font-extrabold text-base text-slate-900">Contact &amp; Product Inquiries</h2>
            <p class="text-xs text-slate-500">Submitted from the landing page inquiry form.</p>
        </div>
        <span class="text-xs font-bold bg-emerald-50 text-forest px-3 py-1 rounded-full"><?= count($inquiries) ?> total</span>
    </div>

    <?php if (empty($inquiries)): ?>
        <div class="py-16 text-center text-slate-500">
            <i class="fa-solid fa-envelope-open text-4xl text-slate-300 mb-3 block"></i>
            <div class="font-heading font-bold text-slate-700">No inquiries yet</div>
            <p class="text-xs mt-1">Submissions from the website contact form will appear here automatically.</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-slate-100">
            <?php foreach ($inquiries as $inq): ?>
                <div class="p-5 hover:bg-slate-50/70 transition-colors flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-heading font-extrabold text-slate-900"><?= farlex_e((string) ($inq['name'] ?? '')) ?></span>
                            <a href="tel:<?= farlex_e((string) ($inq['phone'] ?? '')) ?>" class="text-xs font-bold text-emeraldVet bg-emerald-50 px-2.5 py-0.5 rounded-full hover:bg-emerald-100">
                                <i class="fa-solid fa-phone mr-1"></i><?= farlex_e((string) ($inq['phone'] ?? '')) ?>
                            </a>
                            <span class="text-[11px] text-slate-400">
                                <?= farlex_e(str_replace('T', ' ', substr((string) ($inq['created_at'] ?? ''), 0, 19))) ?> UTC
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"><?= farlex_e((string) ($inq['message'] ?? '—')) ?></p>
                    </div>
                    <form method="POST" action="inquiries.php" onsubmit="return confirm('Delete this inquiry?');" class="shrink-0">
                        <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                        <input type="hidden" name="id" value="<?= farlex_e((string) ($inq['id'] ?? '')) ?>">
                        <button type="submit" class="text-xs font-bold bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 px-3 py-1.5 rounded-lg transition-colors">
                            <i class="fa-solid fa-trash mr-1"></i> Delete
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php admin_render_footer(); ?>
