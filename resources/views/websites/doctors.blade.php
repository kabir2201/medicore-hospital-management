@extends("websites.head_footer")
@section("mytitle")
Our Doctors
@endsection
@section("mycontent")

<style>
  .doc-wrap{padding:60px 0;}
  .doc-search-row{margin-bottom:35px;}
  .doc-search-row input{
    width:100%;padding:12px 16px;border:1px solid #e2e2e2;border-radius:4px;font-size:14px;
  }
  .doc-search-row button{
    background:#a5c422;color:#fff;border:none;border-radius:4px;padding:12px 22px;font-weight:600;
  }
  .doc-card{
    background:#fff;border:1px solid #ececec;border-radius:6px;padding:26px 22px;margin-bottom:28px;
    box-shadow:0 4px 14px rgba(0,0,0,.04);text-align:center;height:100%;
  }
  .doc-avatar{
    width:74px;height:74px;border-radius:50%;background:#a5c422;color:#fff;
    display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;
    margin:0 auto 16px auto;
  }
  .doc-card h4{margin:0 0 4px 0;font-size:17px;color:#393939;}
  .doc-card p{color:#858585;font-size:13px;margin:2px 0;}
  .doc-card .doc-book-btn{
    display:inline-block;margin-top:16px;background:#a5c422;color:#fff;padding:9px 22px;
    border-radius:3px;font-size:13px;font-weight:600;text-decoration:none;
  }
  .doc-card .doc-book-btn:hover{background:#4267b2;color:#fff;}
</style>

<section class="doc-wrap">
  <div class="container">

    <div class="row">
      <div class="col-md-12">
        <h2 class="wow fadeInUp">Our Doctors</h2>
        <p class="wow fadeInUp" data-wow-delay="0.2s">Search for your family doctor or any specialist below, and book an appointment directly with them.</p>
      </div>
    </div>

    <div class="row doc-search-row">
      <form method="GET" action="{{ route('doctors.index') }}">
        <div class="col-md-9 col-sm-8">
          <input type="text" name="search" placeholder="Search doctor by name..." value="{{ $search }}">
        </div>
        <div class="col-md-3 col-sm-4">
          <button type="submit">Search</button>
        </div>
      </form>
    </div>

    <div class="row">
      @forelse($doctors as $doc)
        <div class="col-md-4 col-sm-6">
          <div class="doc-card">
            <div class="doc-avatar">{{ strtoupper(substr($doc->name, 0, 2)) }}</div>
            <h4>Dr. {{ $doc->name }}</h4>
            <p><i class="fa fa-phone"></i> {{ $doc->phone }}</p>
            <p><i class="fa fa-envelope-o"></i> {{ $doc->email }}</p>
            <a href="/?doctor_id={{ $doc->id }}#appointment" class="doc-book-btn">Book Appointment</a>
          </div>
        </div>
      @empty
        <div class="col-md-12">
          <p>No doctors found{{ $search ? ' for "'.$search.'"' : '' }}.</p>
        </div>
      @endforelse
    </div>

  </div>
</section>

@endsection
