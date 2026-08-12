@extends("websites.head_footer")
@section("mytitle")
Home
@endsection
@section("mycontent")

 <!-- HOME -->
     <section id="home" class="slider" data-stellar-background-ratio="0.5">
          <div class="container">
               <div class="row">

                         <div class="owl-carousel owl-theme">
                              <div class="item item-first">
                                   <div class="caption">
                                        <div class="col-md-offset-1 col-md-10">
                                             <h3>Let's make your life happier</h3>
                                             <h1>Healthy Living</h1>
                                             <a href="#team" class="section-btn btn btn-default smoothScroll">Meet Our Doctors</a>
                                        </div>
                                   </div>
                              </div>

                              <div class="item item-second">
                                   <div class="caption">
                                        <div class="col-md-offset-1 col-md-10">
                                             <h3>Aenean luctus lobortis tellus</h3>
                                             <h1>New Lifestyle</h1>
                                             <a href="#about" class="section-btn btn btn-default btn-gray smoothScroll">More About Us</a>
                                        </div>
                                   </div>
                              </div>

                              <div class="item item-third">
                                   <div class="caption">
                                        <div class="col-md-offset-1 col-md-10">
                                             <h3>Pellentesque nec libero nisi</h3>
                                             <h1>Your Health Benefits</h1>
                                             <a href="#news" class="section-btn btn btn-default btn-blue smoothScroll">Read Stories</a>
                                        </div>
                                   </div>
                              </div>
                         </div>

               </div>
          </div>
     </section>


     <!-- ABOUT -->
     <section id="about">
          <div class="container">
               <div class="row">

                    <div class="col-md-6 col-sm-6">
                         <div class="about-info">
                              <h2 class="wow fadeInUp" data-wow-delay="0.6s">Welcome to Your <i class="fa fa-h-square"></i>ealth Center</h2>
                              <div class="wow fadeInUp" data-wow-delay="0.8s">
                                   <p>Aenean luctus lobortis tellus, vel ornare enim molestie condimentum. Curabitur lacinia nisi vitae velit volutpat venenatis.</p>
                                   <p>Sed a dignissim lacus. Quisque fermentum est non orci commodo, a luctus urna mattis. Ut placerat, diam a tempus vehicula.</p>
                              </div>
                              <figure class="profile wow fadeInUp" data-wow-delay="1s">
                                   <img assets/images/author-image.jpg" class="img-responsive" alt="">
                                   <figcaption>
                                        <h3>Dr. Neil Jackson</h3>
                                        <p>General Principal</p>
                                   </figcaption>
                              </figure>
                         </div>
                    </div>
                    
               </div>
          </div>
     </section>


     <!-- TEAM -->
     <section id="team" data-stellar-background-ratio="1">
          <div class="container">
               <div class="row">

                    <div class="col-md-6 col-sm-6">
                         <div class="about-info">
                              <h2 class="wow fadeInUp" data-wow-delay="0.1s">Our Doctors</h2>
                         </div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="col-md-4 col-sm-6">
                         <div class="team-thumb wow fadeInUp" data-wow-delay="0.2s">
                              <img src="websiteassets/images/team-image1.jpg" class="img-responsive" alt="">

                                   <div class="team-info">
                                        <h3>Nate Baston</h3>
                                        <p>General Principal</p>
                                        <div class="team-contact-info">
                                             <p><i class="fa fa-phone"></i> 010-020-0120</p>
                                             <p><i class="fa fa-envelope-o"></i> <a href="#">general@company.com</a></p>
                                        </div>
                                        <ul class="social-icon">
                                             <li><a href="#" class="fa fa-linkedin-square"></a></li>
                                             <li><a href="#" class="fa fa-envelope-o"></a></li>
                                        </ul>
                                   </div>

                         </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                         <div class="team-thumb wow fadeInUp" data-wow-delay="0.4s">
                              <img src="websiteassets/images/team-image2.jpg" class="img-responsive" alt="">

                                   <div class="team-info">
                                        <h3>Jason Stewart</h3>
                                        <p>Pregnancy</p>
                                        <div class="team-contact-info">
                                             <p><i class="fa fa-phone"></i> 010-070-0170</p>
                                             <p><i class="fa fa-envelope-o"></i> <a href="#">pregnancy@company.com</a></p>
                                        </div>
                                        <ul class="social-icon">
                                             <li><a href="#" class="fa fa-facebook-square"></a></li>
                                             <li><a href="#" class="fa fa-envelope-o"></a></li>
                                             <li><a href="#" class="fa fa-flickr"></a></li>
                                        </ul>
                                   </div>

                         </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                         <div class="team-thumb wow fadeInUp" data-wow-delay="0.6s">
                              <img src="websiteassets/images/team-image3.jpg" class="img-responsive" alt="">

                                   <div class="team-info">
                                        <h3>Miasha Nakahara</h3>
                                        <p>Cardiology</p>
                                        <div class="team-contact-info">
                                             <p><i class="fa fa-phone"></i> 010-040-0140</p>
                                             <p><i class="fa fa-envelope-o"></i> <a href="#">cardio@company.com</a></p>
                                        </div>
                                        <ul class="social-icon">
                                             <li><a href="#" class="fa fa-twitter"></a></li>
                                             <li><a href="#" class="fa fa-envelope-o"></a></li>
                                        </ul>
                                   </div>

                         </div>
                    </div>
                    
               </div>
          </div>
     </section>


     <!-- NEWS -->
     <section id="news" data-stellar-background-ratio="2.5">
          <div class="container">
               <div class="row">

                    <div class="col-md-12 col-sm-12">
                         <!-- SECTION TITLE -->
                         <div class="section-title wow fadeInUp" data-wow-delay="0.1s">
                              <h2>Latest News</h2>
                         </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                         <!-- NEWS THUMB -->
                         <div class="news-thumb wow fadeInUp" data-wow-delay="0.4s">
                              <a href="news-detail.html">
                                   <img src="websiteassets/images/news-image1.jpg" class="img-responsive" alt="">
                              </a>
                              <div class="news-info">
                                   <span>March 08, 2018</span>
                                   <h3><a href="news-detail.html">About Amazing Technology</a></h3>
                                   <p>Maecenas risus neque, placerat volutpat tempor ut, vehicula et felis.</p>
                                   <div class="author">
                                        <img src="websiteassets/images/author-image.jpg" class="img-responsive" alt="">
                                        <div class="author-info">
                                             <h5>Jeremie Carlson</h5>
                                             <p>CEO / Founder</p>
                                        </div>
                                   </div>
                              </div>
                         </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                         <!-- NEWS THUMB -->
                         <div class="news-thumb wow fadeInUp" data-wow-delay="0.6s">
                              <a href="news-detail.html">
                                   <img src="websiteassets/images/news-image2.jpg" class="img-responsive" alt="">
                              </a>
                              <div class="news-info">
                                   <span>February 20, 2018</span>
                                   <h3><a href="news-detail.html">Introducing a new healing process</a></h3>
                                   <p>Fusce vel sem finibus, rhoncus massa non, aliquam velit. Nam et est ligula.</p>
                                   <div class="author">
                                        <img src="websiteassets/images/author-image.jpg" class="img-responsive" alt="">
                                        <div class="author-info">
                                             <h5>Jason Stewart</h5>
                                             <p>General Director</p>
                                        </div>
                                   </div>
                              </div>
                         </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                         <!-- NEWS THUMB -->
                         <div class="news-thumb wow fadeInUp" data-wow-delay="0.8s">
                              <a href="news-detail.html">
                                   <img src="websiteassets/images/news-image3.jpg" class="img-responsive" alt="">
                              </a>
                              <div class="news-info">
                                   <span>January 27, 2018</span>
                                   <h3><a href="news-detail.html">Review Annual Medical Research</a></h3>
                                   <p>Vivamus non nulla semper diam cursus maximus. Pellentesque dignissim.</p>
                                   <div class="author">
                                        <img src="websiteassets/images/author-image.jpg" class="img-responsive" alt="">
                                        <div class="author-info">
                                             <h5>Andrio Abero</h5>
                                             <p>Online Advertising</p>
                                        </div>
                                   </div>
                              </div>
                         </div>
                    </div>

               </div>
          </div>
     </section>


@if(auth()->check() && auth()->user()->role == '0' && $myAppointments->count() > 0)
<section id="my-appointments" style="background:#f7f7f7; padding:50px 0;">
     <div class="container">
          <div class="row">
               <div class="col-md-12">
                    <h2 class="wow fadeInUp">Your Appointments</h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">Here is the current status of your appointment request(s).</p>

                    @foreach($myAppointments as $ap)
                    <div style="background:#fff; border:1px solid #ececec; border-radius:6px; padding:18px 22px; margin-bottom:14px;">
                         @if($ap->status == 'accepted')
                              <p style="margin:0; color:#1a8f5e; font-weight:700;">
                                   Accepted &mdash; your appointment is with
                                   Dr. {{ $ap->doctor->name ?? 'our team' }}
                                   @if($ap->scheduled_time)
                                        at {{ \Carbon\Carbon::parse($ap->scheduled_time)->format('d M Y, h:i A') }}
                                   @endif
                              </p>
                         @else
                              <p style="margin:0; color:#e0a020; font-weight:700;">Pending &mdash; waiting for a doctor to accept your request.</p>
                         @endif
                         <p style="margin:6px 0 0 0; color:#858585; font-size:13px;">
                              Disease Type: {{ $ap->caseType->doc_type ?? '-' }} &nbsp;|&nbsp; Booked on: {{ $ap->created_at->format('d M Y') }}
                         </p>
                    </div>
                    @endforeach
               </div>
          </div>
     </div>
</section>
@endif

<section id="appointment">
     <div class="container">
          <div class="row">

               <div class="col-md-6 col-sm-6">
                    <h2 class="wow fadeInUp">Make an Appointment</h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">Fill in the form below and your request will appear on the concerned doctor's dashboard. The doctor will contact you once the appointment is accepted.</p>

                    @if($selectedDoctor)
                    <div class="alert" style="padding:12px 15px; background:#eef6d6; color:#5a6b1e; border-radius:3px; margin-bottom:15px;">
                         You're booking directly with <strong>Dr. {{ $selectedDoctor->name }}</strong>.
                         <a href="{{ route('doctors.index') }}" style="color:#4267b2; text-decoration:underline;">Change doctor</a>
                    </div>
                    @endif

                    @if(session('success'))
                    <div class="alert alert-success" style="padding:12px 15px; background:#a5c422; color:#fff; border-radius:3px; margin-bottom:15px;">
                         {{ session('success') }}
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger" style="padding:12px 15px; background:#e74c3c; color:#fff; border-radius:3px; margin-bottom:15px;">
                         <ul style="margin:0; padding-left:18px;">
                              @foreach($errors->all() as $error)
                                   <li>{{ $error }}</li>
                              @endforeach
                         </ul>
                    </div>
                    @endif

                    <form id="appointment-form" method="POST" action="{{ route('appointment.store') }}">
                         @csrf
                         @if($selectedDoctor)
                         <input type="hidden" name="doctor_id" value="{{ $selectedDoctor->id }}">
                         @endif
                         <div class="row">

                              <div class="col-md-6">
                                   <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name', auth()->check() ? auth()->user()->name : '') }}" required>
                              </div>

                              <div class="col-md-6">
                                   <input type="text" name="phone" class="form-control" placeholder="Phone" value="{{ old('phone', auth()->check() ? auth()->user()->phone : '') }}" required>
                              </div>

                              <div class="col-md-6">
                                   <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}">
                              </div>

                              <div class="col-md-6">
                                   <input type="number" name="age" class="form-control" placeholder="Age" value="{{ old('age') }}">
                              </div>

                              <div class="col-md-6">
                                   <select name="gender" class="form-control">
                                        <option value="">Gender</option>
                                        <option value="Male" @selected(old('gender')=='Male')>Male</option>
                                        <option value="Female" @selected(old('gender')=='Female')>Female</option>
                                        <option value="Other" @selected(old('gender')=='Other')>Other</option>
                                   </select>
                              </div>

                              <div class="col-md-6">
                                   <input type="date" name="preferred_date" class="form-control" value="{{ old('preferred_date') }}">
                              </div>

                              <div class="col-md-12">
                                   <select name="doc_case_type_id" class="form-control" required>
                                        <option value="">-- Select Disease / Case Type --</option>
                                        @foreach($types as $type)
                                             <option value="{{ $type->id }}" @selected(old('doc_case_type_id')==$type->id)>{{ $type->doc_type }}</option>
                                        @endforeach
                                   </select>
                              </div>

                              <div class="col-md-12">
                                   <textarea name="message" class="form-control" rows="4" placeholder="Describe your problem (optional)">{{ old('message') }}</textarea>
                              </div>

                              <div class="col-md-12">
                                   <button type="submit" id="cf-submit" class="btn btn-block">Book Appointment</button>
                              </div>

                         </div>
                    </form>
               </div>

               <div class="col-md-6 col-sm-6">
                    <img src="/websiteassets/images/appointment-image.jpg" class="img-responsive wow fadeInUp" alt="">
               </div>

          </div>
     </div>


       <!-- GOOGLE MAP -->
     <section id="google-map">
     <!-- How to change your own map point
            1. Go to Google Maps
            2. Click on your location point
            3. Click "Share" and choose "Embed map" tab
            4. Copy only URL and paste it within the src="" field below
	-->
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3647.3030413476204!2d100.5641230193719!3d13.757206847615207!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xf51ce6427b7918fc!2sG+Tower!5e0!3m2!1sen!2sth!4v1510722015945" width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
     </section>           

</section>

@endsection
