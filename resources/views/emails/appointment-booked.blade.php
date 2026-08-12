<div style="font-family: Arial, sans-serif; max-width:520px; margin:0 auto; padding:24px; color:#333;">
  <h2 style="color:#00a89a;">MediCore Hospital</h2>
  <p>Hi {{ $appointment->name }},</p>
  <p>We've received your appointment request. Here are the details:</p>
  <table style="width:100%; border-collapse:collapse; margin:16px 0;">
    <tr><td style="padding:6px 0; color:#888;">Disease / Case Type</td><td style="padding:6px 0;"><strong>{{ $appointment->caseType->doc_type ?? '-' }}</strong></td></tr>
    <tr><td style="padding:6px 0; color:#888;">Preferred Date</td><td style="padding:6px 0;">{{ $appointment->preferred_date ?? '-' }}</td></tr>
    <tr><td style="padding:6px 0; color:#888;">Status</td><td style="padding:6px 0;"><strong style="color:#e0a020;">Pending</strong></td></tr>
  </table>
  <p>A doctor will review and accept your request shortly. You'll get another email once it's confirmed, and you can also check the status anytime by logging into your MediCore dashboard.</p>
  <p style="margin-top:24px; color:#888; font-size:12px;">MediCore Hospital</p>
</div>
