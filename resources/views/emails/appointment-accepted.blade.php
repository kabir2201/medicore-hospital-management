<div style="font-family: Arial, sans-serif; max-width:520px; margin:0 auto; padding:24px; color:#333;">
  <h2 style="color:#00a89a;">MediCore Hospital</h2>
  <p>Hi {{ $appointment->name }},</p>
  <p>Good news &mdash; your appointment has been <strong style="color:#1a8f5e;">accepted</strong>.</p>
  <table style="width:100%; border-collapse:collapse; margin:16px 0;">
    <tr><td style="padding:6px 0; color:#888;">Doctor</td><td style="padding:6px 0;"><strong>Dr. {{ $appointment->doctor->name ?? '' }}</strong></td></tr>
    <tr><td style="padding:6px 0; color:#888;">Scheduled Time</td><td style="padding:6px 0;"><strong>{{ $appointment->scheduled_time ? \Carbon\Carbon::parse($appointment->scheduled_time)->format('d M Y, h:i A') : '-' }}</strong></td></tr>
    <tr><td style="padding:6px 0; color:#888;">Disease / Case Type</td><td style="padding:6px 0;">{{ $appointment->caseType->doc_type ?? '-' }}</td></tr>
  </table>
  <p>Please arrive a few minutes early. You can also see this on your MediCore dashboard.</p>
  <p style="margin-top:24px; color:#888; font-size:12px;">MediCore Hospital</p>
</div>
