@extends("admin.head_footer")
@section("title")
Doctors
@endsection
@section("content")
<div class="topbar">
  <div class="topbar-left">
    <h1>Registered Doctors</h1>
    <p>All doctors registered on MediCore</p>
  </div>
</div>
<div class="content">
   <div class="card">
        <div class="card-head">
          <div><div class="card-title">Registered Doctors</div><div class="card-sub">Full list of doctors</div></div>
          <a class="card-link" href="{{ route('admin.doctors.export') }}">Download Excel &darr;</a>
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
