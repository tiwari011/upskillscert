/**
 * UpskillsCert — Google Sheets Lead Capture Webhook (Columns A–K)
 *
 * Setup:
 * 1. Open your Google Sheet → Extensions → Apps Script.
 * 2. Paste this entire script and Save.
 * 3. Click Deploy → New deployment → Select type: Web app.
 * 4. Execute as: "Me" | Who has access: "Anyone".
 * 5. Copy the Web App URL and paste it into GOOGLE_SHEETS_WEBHOOK_URL in public_html/config/config.php.
 */
function doPost(e) {
  try {
    var EXPECTED_SECRET = 'REPLACE_WITH_GOOGLE_SHEETS_SECRET';
    var sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
    var data = JSON.parse(e.postData.contents);

    if (EXPECTED_SECRET !== 'REPLACE_WITH_GOOGLE_SHEETS_SECRET' && data.secret !== EXPECTED_SECRET) {
      return ContentService
        .createTextOutput(JSON.stringify({ ok: false, error: 'Unauthorized' }))
        .setMimeType(ContentService.MimeType.JSON);
    }

    // Add header row automatically if sheet is empty
    if (sheet.getLastRow() === 0) {
      sheet.appendRow([
        'Lead ID',
        'Enquiry Date',
        'Name',
        'Email',
        'Country',
        'Course',
        'Lead Source',
        'Assigned Employee',
        'Status',
        'Follow-up Date',
        'Notes'
      ]);
    }

    sheet.appendRow([
      data.lead_id || '',
      data.enquiry_date || '',
      data.name || '',
      data.email || '',
      data.country || 'USA',
      data.course || '',
      data.lead_source || '',
      data.assigned_employee || 'Unassigned',
      data.status || 'New',
      data.follow_up_date || '',
      data.notes || ''
    ]);

    return ContentService
      .createTextOutput(JSON.stringify({ ok: true }))
      .setMimeType(ContentService.MimeType.JSON);
  } catch (err) {
    return ContentService
      .createTextOutput(JSON.stringify({ ok: false, error: err.message }))
      .setMimeType(ContentService.MimeType.JSON);
  }
}
