@extends("admin.head_footer")
@section("title")
Cases
@endsection
@section("content")
<div class="topbar">
  <div class="topbar-left">
    <h1>Disease / Case Types</h1>
    <p>All disease types added to the system</p>
  </div>
</div>
<div class="content">
   <div class="card">
        <div class="card-head">
          <div><div class="card-title">Case Types</div><div class="card-sub">Full list of disease types</div></div>
          <a class="card-link" href="{{ route('admin.cases.export') }}">Download Excel &darr;</a>
        </div>
        <table>
          <thead><tr><th>ID</th><th>Case Type</th><th>Description</th></tr></thead>
          <tbody>
              @foreach($type as $t)
            <tr> <td>{{$t->id}}</td><td>{{$t->doc_type}}</td><td>{{$t->doc_decription}}</td></tr>
             @endforeach
          </tbody>
        </table>
    </div>
</div>
@endsection
