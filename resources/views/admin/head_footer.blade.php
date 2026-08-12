<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title> @yield("title") - MediCore Admin</title>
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
      <div class="sb-logo-sub">Hospital Management</div>
    </div>
  </div>

  <div class="sb-section">Main</div>
  <div class="sb-nav">
    <a class="nav-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="text-decoration:none;" href="{{ route('dashboard') }}">
      <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <a class="nav-btn {{ request()->is('doctype') ? 'active' : '' }}" style="text-decoration:none;" href="/doctype">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Types
    </a>
    <a class="nav-btn {{ request()->is('docregisteration') ? 'active' : '' }}" style="text-decoration:none;" href="/docregisteration">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Doctor Registration
    </a>
    <a class="nav-btn {{ request()->is('cases') ? 'active' : '' }}" style="text-decoration:none;" href="/cases">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Cases
    </a>
    <a class="nav-btn {{ request()->is('doctor') ? 'active' : '' }}" style="text-decoration:none;" href="/doctor">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Doctors
    </a>
    <a class="nav-btn {{ request()->is('patient') ? 'active' : '' }}" style="text-decoration:none;" href="/patient">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Patients
    </a>
  </div>

  <div class="sb-section">Site</div>
  <div class="sb-nav">
    <a class="nav-btn" style="text-decoration:none;" href="/" target="_blank">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
      MediCore Hospital (View Site)
    </a>
  </div>

  <div class="sb-footer">
    <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
    <div>
      <div class="sb-user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
      <div class="sb-user-role">Administrator</div>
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
