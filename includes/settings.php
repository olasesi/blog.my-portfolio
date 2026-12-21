<?php
// --- Global settings cache (per-request) ---
function settings_cache(): array {
    static $cache = null;
    if (!empty($GLOBALS['settings_cache_cleared'])) {
        $cache = null;
        unset($GLOBALS['settings_cache_cleared']);
    }
    if ($cache !== null) return $cache;

    $cache = [];
    try {
        $pdo = function_exists('db_safe') ? db_safe() : db();
        if (!$pdo) return $cache;
        $rows = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll();
        foreach ($rows as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    } catch (Throwable $e) {
        // Table may not exist yet - return empty cache.
    }
    return $cache;
}

// --- Get a single setting value with fallback ---
function get_setting(string $key, string $default = ''): string {
    $cache = settings_cache();
    return isset($cache[$key]) ? (string)$cache[$key] : $default;
}

// --- Get all settings as an associative array ---
function all_settings(): array {
    return settings_cache();
}

// --- Get active social links (key => url) with brand icons map ---
function social_links(): array {
    $defs = [
        'linkedin'  => ['label' => 'LinkedIn',  'key' => 'social_linkedin'],
        'github'    => ['label' => 'GitHub',    'key' => 'social_github'],
        'x'         => ['label' => 'X',         'key' => 'social_x'],
        'youtube'   => ['label' => 'YouTube',   'key' => 'social_youtube'],
        'facebook'  => ['label' => 'Facebook',  'key' => 'social_facebook'],
        'instagram' => ['label' => 'Instagram', 'key' => 'social_instagram'],
        'whatsapp'  => ['label' => 'WhatsApp',  'key' => 'social_whatsapp'],
    ];
    $links = [];
    foreach ($defs as $id => $def) {
        $url = trim(get_setting($def['key']));
        if ($url !== '') {
            $links[$id] = ['label' => $def['label'], 'url' => $url];
        }
    }
    return $links;
}

// --- Save or update a single setting ---
function save_setting(string $key, string $value): void {
    $pdo = db();
    $pdo->prepare("
        INSERT INTO settings (setting_key, setting_value)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ")->execute([$key, $value]);
}

// --- Reset the per-request cache so next reads get fresh data ---
function refresh_settings(): void {
    settings_cache_clear();
}

function settings_cache_clear(): void {
    $GLOBALS['settings_cache_cleared'] = true;
}

// --- Render an admin form field from a setting key ---
function render_field(string $key, string $type = 'text'): string {
    $val = htmlspecialchars(get_setting($key), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    if ($type === 'textarea') {
        return "<textarea name=\"{$key}\" class=\"fc\" rows=\"3\">{$val}</textarea>";
    }
    return "<input type=\"text\" name=\"{$key}\" class=\"fc\" value=\"{$val}\">";
}

// --- Brand SVG icon for a social platform id ---
function social_icon_svg(string $id, int $size = 18): string {
    $icons = [
        'linkedin'  => '<path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/>',
        'github'    => '<path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 00-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0020 4.77 5.07 5.07 0 0019.91 1S18.73.65 16 2.48a13.38 13.38 0 00-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 005 4.77a5.44 5.44 0 00-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 009 18.13V22"/>',
        'x'         => '<path d="M18.9 1.15h3.68l-8.04 9.19L24 22.85h-7.41l-5.8-7.59-6.64 7.59H.47l8.6-9.83L0 1.15h7.59l5.24 6.94 6.07-6.94Zm-1.29 19.5h2.04L6.49 3.24H4.3l12.31 17.4Z"/>',
        'youtube'   => '<path d="M23.5 6.19a3.02 3.02 0 00-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 00.5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 002.12 2.14c1.88.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 002.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/>',
        'facebook'  => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>',
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1111.63 7 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.5" y2="6.5"/>',
        'whatsapp'  => '<path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97a.5.5 0 00-.24-.02c-.08.03-.16.15-.24.29-.08.14-.3.47-.37.56-.07.1-.14.11-.26.04a8.58 8.58 0 01-3.17-1.96 8.1 8.1 0 01-1.83-2.28c-.13-.22-.05-.35.02-.47.08-.1.18-.22.27-.33.16-.12.2-.21.27-.36.03-.14.02-.27 0-.32-.06-.11-.26-.95-.35-1.31a3.3 3.3 0 00-.2-.44c-.15-.15-.5-.3-.73-.3h-.32c-.23 0-.6.09-.81.42a3.4 3.4 0 00-.51 1.6 3.8 3.8 0 00.34 1.9c.17.27 1.11 1.7 2.7 3 1 1.01 2.05 1.5 2.6 1.76.58.27.93.34 1.3.28.32-.05 1-.4 1.37-1.2.18-.28.32-.6.47-.87.04-.3-.05-.61-.15-.78zM12 2a10 10 0 00-8.62 15l-1.34 4.36a.5.5 0 00.6.62l4.4-1.35A10 10 0 1012 2z"/>',
    ];
    $d = $icons[$id] ?? '';
    return "<svg width=\"{$size}\" height=\"{$size}\" viewBox=\"0 0 24 24\" fill=\"currentColor\" aria-hidden=\"true\">{$d}</svg>";
}
