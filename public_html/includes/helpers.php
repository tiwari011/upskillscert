<?php
/**
 * UpskillsCert — Shared Helper & Security Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    $isProd = defined('ENVIRONMENT') && ENVIRONMENT === 'production';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isProd,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Escape HTML output safely.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or return existing CSRF token for forms.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify submitted CSRF token.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize plain text input.
 */
function clean_input(?string $value): string
{
    return trim(strip_tags((string) $value));
}

/**
 * Return current route path without leading/trailing slashes.
 */
function current_route(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    return trim((string) $uri, '/');
}

/**
 * Check if nav item should show active state.
 */
function is_active_route(string $route): string
{
    return current_route() === trim($route, '/') ? 'active' : '';
}

/**
 * Render <option> tags for all Sanity courses + Trainer & Corporate enquiries.
 */
function render_course_enquiry_options(string $selected = ''): string
{
    $courses = function_exists('get_courses') ? get_courses() : [];
    $titles = [];
    foreach ($courses as $c) {
        $t = trim((string) ($c['title'] ?? ''));
        if ($t !== '') {
            $titles[] = $t;
        }
    }

    $extra = [
        'Become a Trainer / Instructor Enquiry',
        'Corporate / Group Training',
        'Other / General Enquiry',
    ];
    foreach ($extra as $item) {
        if (!in_array($item, $titles, true)) {
            $titles[] = $item;
        }
    }

    $html = '';
    foreach ($titles as $title) {
        $isSel = ($selected !== '' && strcasecmp($selected, $title) === 0) ? ' selected' : '';
        $html .= '<option value="' . e($title) . '"' . $isSel . '>' . e($title) . '</option>';
    }
    return $html;
}
