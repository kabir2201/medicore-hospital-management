@extends("doctor.head_footer")
@section("title")
Dashboard
@endsection
@section("content")

<div class="topbar">
  <div class="topbar-left">
    <h1>Doctor Dashboard</h1>
    <p>Select your disease/case type below to see matching patients</p>
  </div>
</div>

<div class="content">

  <!-- DOCTOR INFO -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-head">
      <div><div class="card-title">My Information</div><div class="card-sub">Your registered profile</div></div>
    </div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Name</label>
          <input type="text" class="form-ctrl" value="{{ $doctor->name }}" disabled>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="text" class="form-ctrl" value="{{ $doctor->email }}" disabled>
        </div>
        <div class="form-group">
          <label class="form-label">Phone</label>
          <input type="text" class="form-ctrl" value="{{ $doctor->phone }}" disabled>
        </div>
        <div class="form-group">
          <label class="form-label">Address</label>
          <input type="text" class="form-ctrl" value="{{ $doctor->address }}" disabled>
        </div>
      </div>
    </div>
  </div>

  <!-- DISEASE TYPE FILTER -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-head">
      <div><div class="card-title">Select Disease Type</div><div class="card-sub">Choose your specialization from the admin's list</div></div>
    </div>
    <div class="card-body">
      <form method="GET" action="{{ route('dashboard') }}">
        <div class="form-group">
          <label class="form-label">Disease / Case Type</label>
          <select name="doc_case_type_id" class="form-ctrl" onchange="this.form.submit()">
            <option value="">-- Select --</option>
            @foreach($types as $type)
              <option value="{{ $type->id }}" @selected($selectedType == $type->id)>{{ $type->doc_type }}</option>
            @endforeach
          </select>
        </div>
      </form>
    </div>
  </div>

  <!-- PATIENTS LIST -->
  <div class="card">
    <div class="card-head">
      <div><div class="card-title">Pending Appointments</div><div class="card-sub">Pending patients for the selected disease type</div></div>
    </div>
    <div class="card-body">
      @if(!$selectedType)
        <p style="color:var(--text3); font-size:13px;">Please select a disease type above first.</p>
      @elseif($appointments->count() == 0)
        <p style="color:var(--text3); font-size:13px;">There are no pending appointments for this disease type right now.</p>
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
              <td>
                <form method="POST" action="{{ route('doctor.accept', $a->id) }}" style="display:flex; flex-direction:column; gap:6px; align-items:flex-start; min-width:170px;">
                  @csrf
                  <input type="hidden" name="doc_case_type_id" value="{{ $selectedType }}">
                  <input type="datetime-local" name="scheduled_time" class="form-ctrl" style="width:170px; padding:6px 8px; font-size:12px;" required>
                  <button type="submit" class="btn-p">Accept</button>
                </form>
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