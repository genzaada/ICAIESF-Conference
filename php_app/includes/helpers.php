<?php
/**
 * Global Utility & Security Helpers
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Context-aware HTML escaping
 */
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Resolve asset URLs accurately whether running in root or subdirectory
 */
function asset_url(string $path): string {
    $path = ltrim($path, '/');
    // If running in a subfolder or root, calculate relative to current script
    static $base = null;
    if ($base === null) {
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $base = ($scriptDir === '/' || $scriptDir === '\\') ? '' : rtrim(str_replace('\\', '/', $scriptDir), '/');
    }
    return ($base ? $base . '/' : '/') . $path;
}

/**
 * Resolve asset URL with automatic filemtime cache-busting query parameter
 */
function asset_v(string $path): string {
    $cleanPath = ltrim($path, '/');
    $decodedPath = rawurldecode($cleanPath);
    $fullPath = __DIR__ . '/../' . $decodedPath;
    $ver = is_file($fullPath) ? (string) filemtime($fullPath) : '2027.9';
    $encodedPath = implode('/', array_map('rawurlencode', explode('/', $decodedPath)));
    return asset_url($encodedPath) . '?v=' . $ver;
}

/**
 * Generate or retrieve CSRF token from session
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token securely
 */
function verify_csrf_token(?string $token): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generate academic monogram initials from member name (e.g. "Dr. H. H. Shinde" -> "HS")
 */
function get_member_initials(?string $name): string {
    if (!$name || trim($name) === '') return '—';
    $cleaned = preg_replace('/^(Dr\.|Prof\.|Mr\.|Mrs\.|Ms\.|Hon[\’\']ble)\s+/i', '', trim($name));
    $words = preg_split('/[\s\.\-]+/', $cleaned, -1, PREG_SPLIT_NO_EMPTY);
    if (empty($words)) return 'MU';
    if (count($words) === 1) return strtoupper(substr($words[0], 0, 2));
    $first = substr($words[0], 0, 1);
    $last = substr(end($words), 0, 1);
    return strtoupper($first . $last);
}

/**
 * Send JSON API response
 */
function json_response(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
