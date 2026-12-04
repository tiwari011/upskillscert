<?php
/**
 * Sales Team Email Notification
 */

function send_lead_email_notification(array $lead): bool
{
    if (empty(LEAD_NOTIFY_EMAIL)) {
        return false;
    }

    $safeName   = str_replace(["\r", "\n"], '', $lead['name']);
    $safeCourse = str_replace(["\r", "\n"], '', $lead['course']);
    $safeEmail  = str_replace(["\r", "\n"], '', $lead['email']);

    $subject = '[UpskillsCert Lead ' . $lead['lead_id'] . '] ' . $safeCourse . ' — ' . $safeName;
    $body = implode("\n", [
        'New Website Enquiry Received:',
        'Lead ID: ' . $lead['lead_id'],
        'Date: ' . $lead['enquiry_date'],
        'Name: ' . $lead['name'],
        'Email: ' . $lead['email'],
        'Country: ' . $lead['country'],
        'Course: ' . $lead['course'],
        'Source: ' . $lead['lead_source'],
        'Status: ' . $lead['status'],
        'Notes: ' . $lead['notes'],
    ]);

    $headers = [
        'From: ' . LEAD_FROM_EMAIL,
        'Reply-To: ' . $safeEmail,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    return @mail(LEAD_NOTIFY_EMAIL, $subject, $body, implode("\r\n", $headers));
}
