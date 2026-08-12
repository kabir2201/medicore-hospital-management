<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title> @yield("title") - MediCore Doctor Panel</title>
<link rel="icon" type="image/png" href="/favicon.png">
<link rel="shortcut icon" href="/favicon.ico">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/dashbaordassets/css/style.css">
</head>
<body>
<div class="shell">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sb-logo">
    <div class="sb-logo-icon">
      <svg viewBox="0 0 24 24" stroke-width="2.5"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
    </div>
    <div>
      <div class="sb-logo-name">MediCore</div>
      <div class="sb-logo-sub">Doctor Panel</div>
    </div>
  </div>

  <div class="sb-section">Main</div>
  <div class="sb-nav">
    <a class="nav-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="text-decoration:none;" href="{{ route('dashboard') }}">
      <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <a class="nav-btn {{ request()->routeIs('doctor.myAppointments') ? 'active' : '' }}" style="text-decoration:none;" href="{{ route('doctor.myAppointments') }}">
      <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      My Appointments
      @if(isset($pendingCount) && $pendingCount > 0)
        <span class="nav-badge">{{ $pendingCount }}</span>
      @endif
    </a>
  </div>

  <div class="sb-footer">
    <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'D', 0, 2)) }}</div>
    <div>
      <div class="sb-user-name">{{ auth()->user()->name ?? 'Doctor' }}</div>
      <div class="sb-user-role">Doctor</div>
    </div>
    <form method="POST" action="{{ route('logout') }}" style="margin-left:auto;">
      @csrf
      <button type="submit" class="icon-btn" title="Logout">
        <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      </button>
    </form>
  </div>
</aside>

<!-- MAIN -->
<div class="main">

@yield("content")

<!-- /content -->
</div><!-- /main -->
</div><!-- /shell -->

</body>
</html>