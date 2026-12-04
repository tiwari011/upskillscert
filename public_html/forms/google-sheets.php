<?php
/**
 * Google Sheets Lead Sync

 */

function safe_sheet_cell(string $value): string
{
    if ($value !== '' && preg_match('/^[=+\-@\t\r]/', $value)) {
        return "'" . $value;
    }
    return $value;
}

function send_lead_to_google_sheets(array $lead): bool
{
    if (empty(GOOGLE_SHEETS_WEBHOOK_URL)) {
        return false;
    }

    foreach (['name', 'country', 'course', 'lead_source', 'notes'] as $field) {
        if (isset($lead[$field])) {
            $lead[$field] = safe_sheet_cell((string) $lead[$field]);
        }
    }

    if (defined('GOOGLE_SHEETS_SECRET') && GOOGLE_SHEETS_SECRET !== '') {
        $lead['secret'] = GOOGLE_SHEETS_SECRET;
    }

    $payload = json_encode($lead);

    if (function_exists('curl_init')) {
        $ch = curl_init(GOOGLE_SHEETS_WEBHOOK_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 6,
            CURLOPT_SSL_VERIFYPEER => (ENVIRONMENT === 'production'),
        ]);
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $code >= 200 && $code < 300;
    }

    if (in_array('https', stream_get_wrappers(), true)) {
        $ctx = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\n",
                'content' => $payload,
                'timeout' => 6,
            ],
        ]);
        return @file_get_contents(GOOGLE_SHEETS_WEBHOOK_URL, false, $ctx) !== false;
    }

    return false;
}
