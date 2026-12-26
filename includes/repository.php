<?php
declare(strict_types=1);

const FARLEX_ROOT = __DIR__ . '/..';
const FARLEX_STORAGE_DIR = FARLEX_ROOT . '/storage';
const FARLEX_PRODUCTS_FILE = FARLEX_STORAGE_DIR . '/products.json';
const FARLEX_INQUIRIES_FILE = FARLEX_STORAGE_DIR . '/inquiries.json';
const FARLEX_ADMIN_FILE = FARLEX_STORAGE_DIR . '/admin.json';
const FARLEX_ADMIN_USERS_FILE = FARLEX_STORAGE_DIR . '/admin_users.json';
const FARLEX_UPLOAD_DIR = FARLEX_ROOT . '/uploads/products';
const FARLEX_UPLOAD_URL = 'uploads/products/';

function farlex_ensure_dir(string $dir): void
{
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

function farlex_slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug) ?? '';
    $slug = trim($slug, '-');
    return $slug !== '' ? $slug : 'product-' . bin2hex(random_bytes(3));
}

function farlex_read_json(string $file): array
{
    if (!is_file($file)) {
        return [];
    }
    $content = @file_get_contents($file);
    if (!is_string($content) || trim($content) === '') {
        return [];
    }
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

function farlex_write_json(string $file, array $data): bool
{
    farlex_ensure_dir(dirname($file));
    $handle = @fopen($file, 'c+');
    if ($handle === false) {
        return false;
    }
    try {
        flock($handle, LOCK_EX);
        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        fflush($handle);
        flock($handle, LOCK_UN);
        return true;
    } finally {
        fclose($handle);
    }
}

function farlex_catalog_seed(): array
{
    return require FARLEX_ROOT . '/data/catalog.php';
}

function farlex_get_categories(): array
{
    $seed = farlex_catalog_seed();
    return $seed['categories'] ?? [];
}

/**
 * Loads all products from storage/products.json, auto-seeding from data/catalog.php on first run.
 */
function farlex_get_all_products(): array
{
    farlex_ensure_dir(FARLEX_STORAGE_DIR);
    if (!is_file(FARLEX_PRODUCTS_FILE)) {
        $seed = farlex_catalog_seed();
        $now = gmdate('c');
        $usedSlugs = [];
        $items = [];
        foreach (($seed['products'] ?? []) as $idx => $p) {
            $baseSlug = farlex_slugify((string) ($p['name'] ?? ('product-' . ($idx + 1))));
            $slug = $baseSlug;
            $n = 2;
            while (isset($usedSlugs[$slug])) {
                $slug = $baseSlug . '-' . $n;
                $n++;
            }
            $usedSlugs[$slug] = true;

            $items[] = [
                'id' => sprintf('prd-%03d', $idx + 1),
                'slug' => $slug,
                'name' => (string) ($p['name'] ?? ''),
                'category' => (string) ($p['category'] ?? 'Feed Liquid'),
                'comp' => (string) ($p['comp'] ?? ''),
                'uses' => (string) ($p['uses'] ?? ''),
                'pack' => (string) ($p['pack'] ?? ''),
                'description' => (string) ($p['description'] ?? ''),
                'image' => (string) ($p['image'] ?? ''),
                'featured' => (bool) ($p['featured'] ?? false),
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        farlex_write_json(FARLEX_PRODUCTS_FILE, $items);
        return $items;
    }

    return farlex_read_json(FARLEX_PRODUCTS_FILE);
}

function farlex_get_published_products(): array
{
    return array_values(array_filter(
        farlex_get_all_products(),
        static fn(array $p): bool => ($p['status'] ?? 'published') === 'published'
    ));
}

function farlex_find_product_by_id(string $id): ?array
{
    foreach (farlex_get_all_products() as $p) {
        if (($p['id'] ?? '') === $id) {
            return $p;
        }
    }
    return null;
}

function farlex_find_product_by_slug(string $slug, bool $includeDraft = false): ?array
{
    foreach (farlex_get_all_products() as $p) {
        if (($p['slug'] ?? '') === $slug) {
            if (!$includeDraft && ($p['status'] ?? 'published') !== 'published') {
                return null;
            }
            return $p;
        }
    }
    return null;
}

function farlex_unique_slug(string $name, ?string $excludeId = null): string
{
    $base = farlex_slugify($name);
    $all = farlex_get_all_products();
    $taken = [];
    foreach ($all as $p) {
        if ($excludeId !== null && ($p['id'] ?? '') === $excludeId) {
            continue;
        }
        $taken[(string) ($p['slug'] ?? '')] = true;
    }
    $slug = $base;
    $i = 2;
    while (isset($taken[$slug])) {
        $slug = $base . '-' . $i;
        $i++;
    }
    return $slug;
}

function farlex_save_product(array $payload, ?string $existingId = null): array
{
    $all = farlex_get_all_products();
    $now = gmdate('c');

    if ($existingId !== null) {
        $found = false;
        $saved = null;
        foreach ($all as &$item) {
            if (($item['id'] ?? '') === $existingId) {
                $item['name'] = $payload['name'];
                $item['slug'] = $payload['slug'] !== '' ? farlex_unique_slug($payload['slug'], $existingId) : farlex_unique_slug($payload['name'], $existingId);
                $item['category'] = $payload['category'];
                $item['comp'] = $payload['comp'];
                $item['uses'] = $payload['uses'];
                $item['pack'] = $payload['pack'];
                $item['description'] = $payload['description'];
                $item['image'] = $payload['image'];
                $item['featured'] = $payload['featured'];
                $item['status'] = $payload['status'];
                $item['updated_at'] = $now;
                $saved = $item;
                $found = true;
                break;
            }
        }
        unset($item);
        if (!$found || $saved === null) {
            throw new RuntimeException('Product not found.');
        }
        farlex_write_json(FARLEX_PRODUCTS_FILE, $all);
        return $saved;
    }

    $id = 'prd-' . bin2hex(random_bytes(4));
    $saved = [
        'id' => $id,
        'slug' => $payload['slug'] !== '' ? farlex_unique_slug($payload['slug']) : farlex_unique_slug($payload['name']),
        'name' => $payload['name'],
        'category' => $payload['category'],
        'comp' => $payload['comp'],
        'uses' => $payload['uses'],
        'pack' => $payload['pack'],
        'description' => $payload['description'],
        'image' => $payload['image'],
        'featured' => $payload['featured'],
        'status' => $payload['status'],
        'created_at' => $now,
        'updated_at' => $now,
    ];
    array_unshift($all, $saved);
    farlex_write_json(FARLEX_PRODUCTS_FILE, $all);
    return $saved;
}

function farlex_delete_product(string $id): bool
{
    $all = farlex_get_all_products();
    $removed = null;
    $next = [];
    foreach ($all as $item) {
        if (($item['id'] ?? '') === $id) {
            $removed = $item;
            continue;
        }
        $next[] = $item;
    }
    if ($removed === null) {
        return false;
    }
    if (!empty($removed['image'])) {
        farlex_delete_uploaded_image((string) $removed['image']);
    }
    return farlex_write_json(FARLEX_PRODUCTS_FILE, $next);
}

function farlex_handle_image_upload(array $file): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed (code ' . (int) $file['error'] . ').');
    }
    $maxBytes = 5 * 1024 * 1024; // 5 MB
    if (($file['size'] ?? 0) > $maxBytes) {
        throw new RuntimeException('Image must be 5 MB or smaller.');
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        throw new RuntimeException('Invalid uploaded file.');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->file($tmpPath);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG, WebP, or GIF images are allowed.');
    }

    farlex_ensure_dir(FARLEX_UPLOAD_DIR);
    $filename = 'prod-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $dest = FARLEX_UPLOAD_DIR . '/' . $filename;
    if (!move_uploaded_file($tmpPath, $dest)) {
        throw new RuntimeException('Could not save uploaded image.');
    }
    return FARLEX_UPLOAD_URL . $filename;
}

function farlex_delete_uploaded_image(string $relativePath): void
{
    if (!str_starts_with($relativePath, FARLEX_UPLOAD_URL)) {
        return;
    }
    $basename = basename($relativePath);
    $full = FARLEX_UPLOAD_DIR . '/' . $basename;
    if (is_file($full)) {
        @unlink($full);
    }
}

function farlex_category_counts(array $products): array
{
    $counts = [];
    foreach ($products as $p) {
        $cat = (string) ($p['category'] ?? '');
        $counts[$cat] = ($counts[$cat] ?? 0) + 1;
    }
    return $counts;
}

function farlex_category_style(string $category): array
{
    $map = [
        'Feed Liquid' => ['icon' => 'fa-jug-detergent', 'gradient' => 'from-emerald-900 to-teal-700', 'badge' => 'bg-teal-50 text-teal-700'],
        'Feed Powder' => ['icon' => 'fa-bowl-food', 'gradient' => 'from-amber-800 to-yellow-600', 'badge' => 'bg-amber-50 text-amber-700'],
        'Injections' => ['icon' => 'fa-syringe', 'gradient' => 'from-sky-900 to-blue-700', 'badge' => 'bg-sky-50 text-sky-700'],
        'Bolus' => ['icon' => 'fa-tablets', 'gradient' => 'from-slate-900 to-slate-700', 'badge' => 'bg-slate-100 text-slate-700'],
        'Sprays & Ointments' => ['icon' => 'fa-spray-can-sparkles', 'gradient' => 'from-teal-900 to-emerald-700', 'badge' => 'bg-indigo-50 text-indigo-700'],
        'Pets & Soaps' => ['icon' => 'fa-shield-dog', 'gradient' => 'from-cyan-900 to-teal-700', 'badge' => 'bg-cyan-50 text-cyan-700'],
        'Deworming' => ['icon' => 'fa-pills', 'gradient' => 'from-emerald-900 to-green-700', 'badge' => 'bg-emerald-50 text-emerald-700'],
        'Poultry' => ['icon' => 'fa-feather-pointed', 'gradient' => 'from-rose-900 to-red-700', 'badge' => 'bg-rose-50 text-rose-700'],
    ];
    return $map[$category] ?? ['icon' => 'fa-box-open', 'gradient' => 'from-emerald-900 to-teal-700', 'badge' => 'bg-emerald-50 text-emerald-700'];
}

function farlex_get_inquiries(): array
{
    $items = farlex_read_json(FARLEX_INQUIRIES_FILE);
    usort($items, static fn(array $a, array $b): int => strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? '')));
    return $items;
}

function farlex_delete_inquiry(string $id): bool
{
    $items = farlex_read_json(FARLEX_INQUIRIES_FILE);
    $next = array_values(array_filter($items, static fn(array $i): bool => ($i['id'] ?? '') !== $id));
    if (count($next) === count($items)) {
        return false;
    }
    return farlex_write_json(FARLEX_INQUIRIES_FILE, $next);
}

// --- Multi-Admin Users, Roles, Auth & CSRF Helpers ---

function farlex_get_admin_users(): array
{
    farlex_ensure_dir(FARLEX_STORAGE_DIR);
    if (is_file(FARLEX_ADMIN_USERS_FILE)) {
        $users = farlex_read_json(FARLEX_ADMIN_USERS_FILE);
        if (!empty($users)) {
            return $users;
        }
    }

    // Migrate cleanly from legacy single-admin storage/admin.json if present
    $legacy = farlex_read_json(FARLEX_ADMIN_FILE);
    $username = !empty($legacy['username']) ? (string) $legacy['username'] : 'admin';
    $hash = !empty($legacy['password_hash']) ? (string) $legacy['password_hash'] : password_hash('Farlex@2026', PASSWORD_DEFAULT);
    $now = gmdate('c');

    $users = [
        [
            'id' => 'usr-001',
            'username' => $username,
            'full_name' => 'Super Administrator',
            'role' => 'super_admin',
            'password_hash' => $hash,
            'active' => true,
            'created_at' => $now,
            'last_login_at' => '',
        ],
    ];
    farlex_write_json(FARLEX_ADMIN_USERS_FILE, $users);
    return $users;
}

function farlex_save_admin_users(array $users): bool
{
    return farlex_write_json(FARLEX_ADMIN_USERS_FILE, array_values($users));
}

function farlex_find_admin_user_by_username(string $username): ?array
{
    $needle = strtolower(trim($username));
    foreach (farlex_get_admin_users() as $u) {
        if (strtolower((string) ($u['username'] ?? '')) === $needle) {
            return $u;
        }
    }
    return null;
}

function farlex_find_admin_user_by_id(string $id): ?array
{
    foreach (farlex_get_admin_users() as $u) {
        if (($u['id'] ?? '') === $id) {
            return $u;
        }
    }
    return null;
}

function farlex_create_admin_user(string $username, string $fullName, string $password, string $role = 'editor'): array
{
    $cleanUser = strtolower(trim($username));
    if (!preg_match('/^[a-z0-9._-]{3,32}$/', $cleanUser)) {
        throw new RuntimeException('Username must be 3–32 characters using letters, numbers, dots, underscores, or hyphens.');
    }
    if (strlen($password) < 8) {
        throw new RuntimeException('Password must be at least 8 characters long.');
    }
    if (farlex_find_admin_user_by_username($cleanUser) !== null) {
        throw new RuntimeException('That admin username already exists.');
    }
    $validRole = $role === 'super_admin' ? 'super_admin' : 'editor';
    $user = [
        'id' => 'usr-' . bin2hex(random_bytes(4)),
        'username' => $cleanUser,
        'full_name' => trim($fullName) !== '' ? trim($fullName) : $cleanUser,
        'role' => $validRole,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'active' => true,
        'created_at' => gmdate('c'),
        'last_login_at' => '',
    ];
    $users = farlex_get_admin_users();
    $users[] = $user;
    farlex_save_admin_users($users);
    return $user;
}

function farlex_update_admin_user_login(string $id): void
{
    $users = farlex_get_admin_users();
    foreach ($users as &$u) {
        if (($u['id'] ?? '') === $id) {
            $u['last_login_at'] = gmdate('c');
            break;
        }
    }
    unset($u);
    farlex_save_admin_users($users);
}

function farlex_update_admin_user_password(string $id, string $newPassword): bool
{
    $users = farlex_get_admin_users();
    $found = false;
    foreach ($users as &$u) {
        if (($u['id'] ?? '') === $id) {
            $u['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
            $found = true;
            break;
        }
    }
    unset($u);
    if (!$found) {
        return false;
    }
    return farlex_save_admin_users($users);
}

function farlex_get_admin_credentials(): array
{
    $users = farlex_get_admin_users();
    return $users[0];
}

function farlex_update_admin_password(string $newPassword): bool
{
    $current = farlex_current_admin_user();
    if ($current !== null) {
        return farlex_update_admin_user_password((string) $current['id'], $newPassword);
    }
    $first = farlex_get_admin_credentials();
    return farlex_update_admin_user_password((string) $first['id'], $newPassword);
}

function farlex_start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function farlex_current_admin_user(): ?array
{
    farlex_start_session();
    if (empty($_SESSION['farlex_admin_auth'])) {
        return null;
    }
    $uid = (string) ($_SESSION['farlex_admin_id'] ?? '');
    if ($uid !== '') {
        $u = farlex_find_admin_user_by_id($uid);
        if ($u !== null && !empty($u['active'])) {
            return $u;
        }
        return null;
    }
    $uname = (string) ($_SESSION['farlex_admin_user'] ?? '');
    if ($uname !== '') {
        $u = farlex_find_admin_user_by_username($uname);
        if ($u !== null && !empty($u['active'])) {
            return $u;
        }
    }
    return null;
}

function farlex_is_admin_logged_in(): bool
{
    return farlex_current_admin_user() !== null;
}

function farlex_is_super_admin(): bool
{
    $u = farlex_current_admin_user();
    return $u !== null && ($u['role'] ?? '') === 'super_admin';
}

function farlex_require_admin(): void
{
    if (!farlex_is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function farlex_require_super_admin(): void
{
    farlex_require_admin();
    if (!farlex_is_super_admin()) {
        farlex_flash('error', 'Only Super Admin accounts can manage admin users and access permissions.');
        header('Location: index.php');
        exit;
    }
}

function farlex_count_active_super_admins(array $users): int
{
    return count(array_filter(
        $users,
        static fn(array $u): bool => ($u['role'] ?? '') === 'super_admin' && !empty($u['active'])
    ));
}

// --- CSV Sheet Import / Export Helpers ---

function farlex_normalize_csv_header(string $header): string
{
    $h = preg_replace('/^\xEF\xBB\xBF/', '', $header) ?? $header;
    $h = strtolower(trim($h));
    $h = preg_replace('/[^a-z0-9]+/', '_', $h) ?? $h;
    $h = trim($h, '_');

    $aliases = [
        'product' => 'name',
        'product_name' => 'name',
        'brand' => 'name',
        'brand_name' => 'name',
        'title' => 'name',
        'cat' => 'category',
        'range' => 'category',
        'packing' => 'pack',
        'pack_size' => 'pack',
        'size' => 'pack',
        'composition' => 'comp',
        'salt' => 'comp',
        'ingredients' => 'comp',
        'formula' => 'comp',
        'indications' => 'uses',
        'usage' => 'uses',
        'benefits' => 'uses',
        'indications_uses' => 'uses',
        'details' => 'description',
        'full_description' => 'description',
        'dosage' => 'description',
        'image_url' => 'image',
        'photo' => 'image',
        'img' => 'image',
        'url_slug' => 'slug',
        'visibility' => 'status',
    ];
    return $aliases[$h] ?? $h;
}

function farlex_bool_from_csv(string $value): bool
{
    $v = strtolower(trim($value));
    return in_array($v, ['1', 'true', 'yes', 'y', 'featured', 'on'], true);
}

/**
 * Parses an uploaded CSV file into normalized product rows + error report.
 */
function farlex_parse_products_csv(string $filePath): array
{
    $handle = @fopen($filePath, 'r');
    if ($handle === false) {
        throw new RuntimeException('Unable to read the uploaded CSV file.');
    }

    $validCategories = array_column(farlex_get_categories(), 'id');
    $catMapLower = [];
    foreach ($validCategories as $vc) {
        $catMapLower[strtolower($vc)] = $vc;
    }

    $rows = [];
    $errors = [];
    try {
        $rawHeaders = fgetcsv($handle, 0, ',', '"', '');
        if (!is_array($rawHeaders) || empty($rawHeaders)) {
            throw new RuntimeException('CSV file is empty or missing a header row.');
        }

        $headers = array_map(static fn($h): string => farlex_normalize_csv_header((string) $h), $rawHeaders);
        if (!in_array('name', $headers, true)) {
            throw new RuntimeException('CSV must contain a "name" (or "Product Name") column.');
        }

        $lineNum = 1;
        while (($raw = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            $lineNum++;
            // Skip completely blank lines
            if ($raw === [null] || count(array_filter($raw, static fn($c): bool => trim((string) $c) !== '')) === 0) {
                continue;
            }

            $assoc = [];
            foreach ($headers as $idx => $key) {
                if ($key === '') {
                    continue;
                }
                $assoc[$key] = trim((string) ($raw[$idx] ?? ''));
            }

            $name = $assoc['name'] ?? '';
            if ($name === '') {
                $errors[] = "Row {$lineNum}: Missing product name (skipped).";
                continue;
            }

            $rawCat = $assoc['category'] ?? 'Feed Liquid';
            $category = $catMapLower[strtolower($rawCat)] ?? ($rawCat !== '' ? $rawCat : 'Feed Liquid');
            if (!in_array($category, $validCategories, true)) {
                $category = $validCategories[0] ?? 'Feed Liquid';
            }

            $comp = $assoc['comp'] ?? '';
            $pack = $assoc['pack'] ?? '';
            $statusRaw = strtolower($assoc['status'] ?? 'published');
            $status = in_array($statusRaw, ['draft', 'hidden', 'unpublished', '0'], true) ? 'draft' : 'published';

            $rows[] = [
                'line' => $lineNum,
                'name' => $name,
                'slug' => $assoc['slug'] ?? '',
                'category' => $category,
                'comp' => $comp,
                'uses' => $assoc['uses'] ?? '',
                'pack' => $pack,
                'description' => $assoc['description'] ?? '',
                'image' => $assoc['image'] ?? '',
                'featured' => farlex_bool_from_csv($assoc['featured'] ?? ''),
                'status' => $status,
            ];
        }
    } finally {
        fclose($handle);
    }

    return ['rows' => $rows, 'errors' => $errors];
}

/**
 * Bulk-imports normalized rows into storage/products.json.
 * $mode: 'skip' | 'update' | 'create'
 */
function farlex_bulk_import_products(array $rows, string $mode = 'update'): array
{
    $added = 0;
    $updated = 0;
    $skipped = 0;

    foreach ($rows as $row) {
        $name = trim((string) ($row['name'] ?? ''));
        if ($name === '') {
            $skipped++;
            continue;
        }
        $targetSlug = trim((string) ($row['slug'] ?? '')) !== ''
            ? farlex_slugify((string) $row['slug'])
            : farlex_slugify($name);

        $existing = null;
        if ($mode !== 'create') {
            foreach (farlex_get_all_products() as $p) {
                if (strtolower((string) ($p['name'] ?? '')) === strtolower($name) || ($p['slug'] ?? '') === $targetSlug) {
                    $existing = $p;
                    break;
                }
            }
        }

        if ($existing !== null) {
            if ($mode === 'skip') {
                $skipped++;
                continue;
            }
            farlex_save_product([
                'name' => $name,
                'slug' => $targetSlug,
                'category' => (string) ($row['category'] ?? $existing['category']),
                'comp' => (string) ($row['comp'] !== '' ? $row['comp'] : $existing['comp']),
                'uses' => (string) ($row['uses'] !== '' ? $row['uses'] : $existing['uses']),
                'pack' => (string) ($row['pack'] !== '' ? $row['pack'] : $existing['pack']),
                'description' => (string) ($row['description'] !== '' ? $row['description'] : ($existing['description'] ?? '')),
                'image' => (string) ($row['image'] !== '' ? $row['image'] : ($existing['image'] ?? '')),
                'featured' => (bool) ($row['featured'] ?? false),
                'status' => ($row['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
            ], (string) $existing['id']);
            $updated++;
        } else {
            farlex_save_product([
                'name' => $name,
                'slug' => $targetSlug,
                'category' => (string) ($row['category'] ?? 'Feed Liquid'),
                'comp' => (string) ($row['comp'] ?? ''),
                'uses' => (string) ($row['uses'] ?? ''),
                'pack' => (string) ($row['pack'] ?? ''),
                'description' => (string) ($row['description'] ?? ''),
                'image' => (string) ($row['image'] ?? ''),
                'featured' => (bool) ($row['featured'] ?? false),
                'status' => ($row['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
            ]);
            $added++;
        }
    }

    return ['added' => $added, 'updated' => $updated, 'skipped' => $skipped];
}

function farlex_csrf_token(): string
{
    farlex_start_session();
    if (empty($_SESSION['farlex_csrf'])) {
        $_SESSION['farlex_csrf'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['farlex_csrf'];
}

function farlex_verify_csrf(?string $token): bool
{
    farlex_start_session();
    $expected = (string) ($_SESSION['farlex_csrf'] ?? '');
    return $expected !== '' && is_string($token) && hash_equals($expected, $token);
}

function farlex_flash(?string $type = null, ?string $message = null): ?array
{
    farlex_start_session();
    if ($type !== null && $message !== null) {
        $_SESSION['farlex_flash'] = ['type' => $type, 'message' => $message];
        return null;
    }
    if (!empty($_SESSION['farlex_flash'])) {
        $flash = $_SESSION['farlex_flash'];
        unset($_SESSION['farlex_flash']);
        return $flash;
    }
    return null;
}

function farlex_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
