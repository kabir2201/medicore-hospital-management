<div style="font-family: Arial, sans-serif; max-width:520px; margin:0 auto; padding:24px; color:#333;">
  <h2 style="color:#00a89a;">MediCore Hospital</h2>
  <p>Hi Dr. {{ $appointment->doctor->name ?? '' }},</p>
  <p>A patient has booked an appointment directly with you. Please log in to your dashboard to review and accept it.</p>
  <table style="width:100%; border-collapse:collapse; margin:16px 0;">
    <tr><td style="padding:6px 0; color:#888;">Patient</td><td style="padding:6px 0;"><strong>{{ $appointment->name }}</strong></td></tr>
    <tr><td style="padding:6px 0; color:#888;">Phone</td><td style="padding:6px 0;">{{ $appointment->phone }}</td></tr>
    <tr><td style="padding:6px 0; color:#888;">Disease / Case Type</td><td style="padding:6px 0;">{{ $appointment->caseType->doc_type ?? '-' }}</td></tr>
    <tr><td style="padding:6px 0; color:#888;">Message</td><td style="padding:6px 0;">{{ $appointment->message ?? '-' }}</td></tr>
  </table>
  <p style="margin-top:24px; color:#888; font-size:12px;">MediCore Hospital</p>
</div>
