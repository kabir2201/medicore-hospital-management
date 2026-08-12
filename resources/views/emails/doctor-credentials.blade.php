<div style="font-family: Arial, sans-serif; max-width:520px; margin:0 auto; padding:24px; color:#333;">
  <h2 style="color:#00a89a;">MediCore Hospital</h2>
  <p>Hi Dr. {{ $doctor->name }},</p>
  <p>An account has been created for you on the MediCore doctor portal. You can log in with the details below:</p>
  <table style="width:100%; border-collapse:collapse; margin:16px 0;">
    <tr><td style="padding:6px 0; color:#888;">Email</td><td style="padding:6px 0;"><strong>{{ $doctor->email }}</strong></td></tr>
    <tr><td style="padding:6px 0; color:#888;">Password</td><td style="padding:6px 0;"><strong>{{ $password }}</strong></td></tr>
  </table>
  <p>Please log in and keep it safe. You can view and accept patient appointments from your dashboard.</p>
  <p style="margin-top:24px; color:#888; font-size:12px;">MediCore Hospital</p>
</div>
