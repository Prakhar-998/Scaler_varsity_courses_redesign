/**
 * Varsity Free Courses — lead receiver.
 * Bound to the "Varsity Free Courses – Leads" Google Sheet.
 *
 * Deploy: Extensions → Apps Script → paste this file → Deploy → New deployment →
 *   Type: Web app · Execute as: Me · Who has access: Anyone → Deploy.
 * Paste the /exec URL into WP → Free Courses → Settings → Lead form endpoint.
 * After editing this file: Deploy → Manage deployments → Edit → Version: New version
 * (keeps the same URL).
 */

var SHEET_NAME = 'Leads';
var HEADERS = ['Timestamp (IST)', 'First name', 'Last name', 'Email', 'Phone', 'I am a', 'Course',
  'Lesson URL', 'UTM source', 'UTM medium', 'UTM campaign', 'UTM content', 'Referrer', 'Consent',
  'Visitor ID', 'User agent'];

function doPost(e) {
  var lock = LockService.getScriptLock();
  try {
    var d = JSON.parse((e && e.postData && e.postData.contents) || '{}');

    // Basic validation; silently drop junk.
    var email = String(d.email || '').trim().toLowerCase();
    var phone = String(d.phone || '').replace(/[^\d+]/g, '');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email) || phone.replace(/\D/g, '').length < 10 || d.website) {
      return json_({ ok: false });
    }

    lock.waitLock(10000);
    var sh = sheet_();
    sh.appendRow([
      Utilities.formatDate(new Date(), 'Asia/Kolkata', 'yyyy-MM-dd HH:mm:ss'),
      clean_(d.first_name), clean_(d.last_name), email, "'" + phone, clean_(d.role), clean_(d.course),
      clean_(d.page_url), clean_(d.utm_source), clean_(d.utm_medium), clean_(d.utm_campaign),
      clean_(d.utm_content), clean_(d.referrer), d.consent === 'yes' ? 'yes' : 'no',
      clean_(d.visitor_id), clean_(d.user_agent)
    ]);
    return json_({ ok: true });
  } catch (err) {
    console.error(err);
    return json_({ ok: false });
  } finally {
    try { lock.releaseLock(); } catch (x) {}
  }
}

/** Health check: open the /exec URL in a browser. */
function doGet() {
  return json_({ ok: true, service: 'varsity-free-courses-leads' });
}

function sheet_() {
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var sh = ss.getSheetByName(SHEET_NAME) || ss.insertSheet(SHEET_NAME);
  if (sh.getLastRow() === 0) sh.appendRow(HEADERS);
  return sh;
}

/** Trim, cap length, and stop spreadsheet formula injection. */
function clean_(v) {
  var s = String(v == null ? '' : v).trim().slice(0, 300);
  return /^[=+\-@]/.test(s) ? "'" + s : s;
}

function json_(o) {
  return ContentService.createTextOutput(JSON.stringify(o)).setMimeType(ContentService.MimeType.JSON);
}
