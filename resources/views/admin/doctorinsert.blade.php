<!-- @extends("admin.head_footer")
@section("title")
doctor
@endsection
@section("content")
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-tittle">Doctor Type</h4>
                        <form action="" method="post" class="forms-sample" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="exampleInputUsername1">DOCTOR NAME</label>
                                <input type="text">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="form-group">
    <label for="exampleInputUsername1">doc_type_id</label>
    <select name="doc_type_id" id="" class="form-control">
        <option selected disabled>select</option>
@foreach($type as $t)

        <option value="">{{$t->doc_type}}</option>
@endforeach
    </select>
</div>

<div class="form-group">
<label for="exampleInputUsername1">image</label>
    <input type="file" class="form-control" name="image" id="exampleInputUsername1">
</div>

<button Type="submit" class=" btn btn-primary me-2">submit</button>
@endsection -->