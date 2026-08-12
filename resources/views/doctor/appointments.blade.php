@extends("doctor.head_footer")
@section("title")
My Appointments
@endsection
@section("content")

<div class="topbar">
  <div class="topbar-left">
    <h1>My Appointments</h1>
    <p>Appointments patients booked directly with you from the website</p>
  </div>
</div>

<div class="content">
  <div class="card">
    <div class="card-head">
      <div><div class="card-title">All Appointments</div><div class="card-sub">Pending requests and accepted appointments</div></div>
      <a class="card-link" href="{{ route('doctor.myAppointments.export') }}">Download Excel &darr;</a>
    </div>
    <div class="card-body">
      @if($appointments->count() == 0)
        <p style="color:var(--text3); font-size:13px;">No one has booked an appointment with you directly yet.</p>
      @else
        <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>Patient</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Age</th>
              <th>Gender</th>
              <th>Preferred Date</th>
              <th>Message</th>
              <th>Scheduled Time</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($appointments as $a)
            <tr>
              <td>{{ $a->name }}</td>
              <td>{{ $a->phone }}</td>
              <td>{{ $a->email }}</td>
              <td>{{ $a->age }}</td>
              <td>{{ $a->gender }}</td>
              <td>{{ $a->preferred_date }}</td>
              <td>{{ $a->message }}</td>
              <td>{{ $a->scheduled_time }}</td>
              <td>
                @if($a->status == 'accepted')
                  <span class="badge badge-admitted">Accepted</span>
                @else
                  <span class="badge badge-new">Pending</span>
                @endif
              </td>
              <td>
                @if($a->status == 'pending')
                <form method="POST" action="{{ route('doctor.accept', $a->id) }}" style="display:flex; flex-direction:column; gap:6px; align-items:flex-start; min-width:170px;">
                  @csrf
                  <input type="datetime-local" name="scheduled_time" class="form-ctrl" style="width:170px; padding:6px 8px; font-size:12px;" required>
                  <button type="submit" class="btn-p">Accept</button>
                </form>
                @else
                  &mdash;
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        </div>
      @endif
    </div>
  </div>
</div><!-- /content -->
@endsection