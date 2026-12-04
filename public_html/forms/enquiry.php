<?php
/**
 * Form Handler: /forms/enquiry.php
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/google-sheets.php';
require_once __DIR__ . '/mailer.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Security check failed. Please refresh and try again.']);
    exit;
}

// Honeypot check (bots fill hidden fields; silently reject)
if (!empty($_POST['company_website'])) {
    echo json_encode(['ok' => true, 'message' => 'Thank you! Your enquiry has been received.']);
    exit;
}

// Session rate limiting: max 5 submissions per 10 minutes & 10s cooldown
$now = time();
$history = array_filter($_SESSION['enquiry_timestamps'] ?? [], static fn($ts) => ($now - (int) $ts) < 600);
$lastSubmit = !empty($history) ? max($history) : 0;
if (($now - $lastSubmit) < 10 || count($history) >= 5) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'message' => 'Please wait a moment before submitting another enquiry.']);
    exit;
}

// IP-based rate limiting: max 10 submissions per 10 minutes & 10s cooldown
$clientIp = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
if ($clientIp !== '') {
    $rlFile = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'uc_rl_' . hash('sha256', $clientIp) . '.json';
    $ipTimestamps = [];
    if (is_file($rlFile)) {
        $decodedRl = json_decode((string) @file_get_contents($rlFile), true);
        if (is_array($decodedRl)) {
            $ipTimestamps = array_values(array_filter($decodedRl, static fn($ts) => ($now - (int) $ts) < 600));
        }
    }
    $ipLast = !empty($ipTimestamps) ? max($ipTimestamps) : 0;
    if (($now - $ipLast) < 10 || count($ipTimestamps) >= 10) {
        http_response_code(429);
        echo json_encode(['ok' => false, 'message' => 'Too many enquiries from your network. Please wait a moment and try again.']);
        exit;
    }
    $ipTimestamps[] = $now;
    @file_put_contents($rlFile, json_encode($ipTimestamps), LOCK_EX);
}

$history[] = $now;
$_SESSION['enquiry_timestamps'] = array_values($history);

$truncateStr = static fn(string $val, int $max): string => function_exists('mb_substr')
    ? mb_substr($val, 0, $max, 'UTF-8')
    : substr($val, 0, $max);

$name       = $truncateStr(clean_input($_POST['name'] ?? ''), 120);
$email      = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$phone      = $truncateStr(clean_input($_POST['phone'] ?? ''), 40);
$country    = $truncateStr(clean_input($_POST['country'] ?? 'USA'), 120);
$course     = $truncateStr(clean_input($_POST['course'] ?? 'PMP Certification Training'), 120);
$leadSource = $truncateStr(clean_input($_POST['lead_source'] ?? 'website'), 120);
$notes      = $truncateStr(clean_input($_POST['notes'] ?? ''), 2000);

if (empty($name) || !$email) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please provide a valid name and email address.']);
    exit;
}

// Lead structure matching Columns A–K in the client specification
$lead = [
    'lead_id'          => 'UC-' . strtoupper(bin2hex(random_bytes(3))),
    'enquiry_date'     => gmdate('Y-m-d H:i:s') . ' UTC',
    'name'             => $name,
    'email'            => $email,
    'country'          => $country ?: 'USA',
    'course'           => $course,
    'lead_source'      => $leadSource,
    'assigned_employee'=> 'Unassigned',
    'status'           => 'New',
    'follow_up_date'   => '',
    'notes'            => trim(($phone ? "Phone: $phone | " : '') . $notes),
];

$sheetsOk = send_lead_to_google_sheets($lead);
$mailOk   = send_lead_email_notification($lead);

echo json_encode([
    'ok' => true,
    'lead_id' => $lead['lead_id'],
    'sheets_synced' => $sheetsOk,
    'email_sent' => $mailOk,
    'message' => 'Thank you! Your enquiry (' . $lead['lead_id'] . ') has been received. An advisor will contact you shortly.',
]);
