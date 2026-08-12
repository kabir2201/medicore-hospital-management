@extends("admin.head_footer")
@section("title")
Dashboard
@endsection
@section("content")

<div class="topbar">
  <div class="topbar-left">
    <h1>Admin Dashboard</h1>
    <p>Overview of doctors, patients and appointments</p>
  </div>
</div>

<div class="content">

  <div class="stats-grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; margin-bottom:24px;">
    <div class="card" style="padding:20px;">
      <div class="card-sub">Total Doctors</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalDoctors }}</div>
    </div>
    <div class="card" style="padding:20px;">
      <div class="card-sub">Total Patients</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalPatients }}</div>
    </div>
    <div class="card" style="padding:20px;">
      <div class="card-sub">Disease / Case Types</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalCases }}</div>
    </div>
    <div class="card" style="padding:20px;">
      <div class="card-sub">Pending Appointments</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px; color:#e0a020;">{{ $pendingAppointments }}</div>
    </div>
    <div class="card" style="padding:20px;">
      <div class="card-sub">Accepted Appointments</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px; color:#1a8f5e;">{{ $acceptedAppointments }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-head">
      <div><div class="card-title">Recent Appointments</div><div class="card-sub">Latest appointment requests across the hospital</div></div>
    </div>
    <div class="card-body">
      @if($recentAppointments->count() == 0)
        <p style="color:var(--text3); font-size:13px;">No appointments booked yet.</p>
      @else
        <table>
          <thead>
            <tr>
              <th>Patient</th>
              <th>Disease Type</th>
              <th>Doctor</th>
              <th>Status</th>
              <th>Scheduled Time</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recentAppointments as $a)
            <tr>
              <td>{{ $a->name }}</td>
              <td>{{ $a->caseType->doc_type ?? '-' }}</td>
              <td>{{ $a->doctor->name ?? 'Not assigned yet' }}</td>
              <td>
                @if($a->status == 'accepted')
                  <span class="badge badge-admitted">Accepted</span>
                @else
                  <span class="badge badge-new">Pending</span>
                @endif
              </td>
              <td>{{ $a->scheduled_time }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>

</div><!-- /content -->
@endsection
