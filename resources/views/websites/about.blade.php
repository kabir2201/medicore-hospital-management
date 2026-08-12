@extends("websites.head_footer")
@section("mytitle")
About Us
@endsection
@section("mycontent")

<section id="about-page" style="padding:60px 0;">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h2 class="wow fadeInUp">About MediCore Hospital</h2>
        <p class="wow fadeInUp" data-wow-delay="0.2s">
          MediCore Hospital has been serving our community with compassionate, high quality
          healthcare for years. Our mission is simple: make it easy for every patient to find
          the right doctor, book an appointment in minutes, and get the care they need without
          the usual hassle of hospital paperwork and long waiting times.
        </p>
        <p class="wow fadeInUp" data-wow-delay="0.3s">
          We bring together experienced doctors across a wide range of specialities under one
          roof, backed by a simple online system that lets you search for a doctor, check their
          availability, and book an appointment directly from your phone or computer.
        </p>
      </div>
      <div class="col-md-6">
        <img src="/websiteassets/images/about-bg.jpg" class="img-responsive wow fadeInUp" alt="About MediCore Hospital">
      </div>
    </div>

    <div class="row" style="margin-top:50px;">
      <div class="col-md-4">
        <h4>Our Mission</h4>
        <p>Deliver accessible, affordable and reliable healthcare to every patient who walks
          through our doors, supported by technology that removes friction from booking and
          follow-up care.</p>
      </div>
      <div class="col-md-4">
        <h4>Our Doctors</h4>
        <p>Every doctor on our platform is verified and registered by our administration team,
          so you can search, choose, and book with confidence.</p>
      </div>
      <div class="col-md-4">
        <h4>Easy Appointments</h4>
        <p>Search for a doctor by name or speciality, pick a doctor, and submit your appointment
          request &mdash; you'll see the status update right on your dashboard once it's accepted.</p>
      </div>
    </div>
  </div>
</section>

@endsection
