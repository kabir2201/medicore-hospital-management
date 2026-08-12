@extends("admin.head_footer")
@section("title")
Patients
@endsection
@section("content")
<div class="topbar">
  <div class="topbar-left">
    <h1>Registered Patients</h1>
    <p>All patients registered on MediCore</p>
  </div>
</div>
<div class="content">
   <div class="card">
        <div class="card-head">
          <div><div class="card-title">Registered Patients</div><div class="card-sub">Full list of patients</div></div>
          <a class="card-link" href="{{ route('admin.patients.export') }}">Download Excel &darr;</a>
        </div>
        <table>
          <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
          <tbody>
              @foreach($type as $t)
            <tr> <td>{{$t->id}}</td><td>{{$t->name}}</td><td>{{$t->email}}</td><td>{{$t->phone}}</td></tr>
             @endforeach
          </tbody>
        </table>
    </div>
</div>
@endsection
