@extends("admin.head_footer")
@section("title")
Doc Type
@endsection
@section("content")
 <div class="container">
  <div class="card">
        <div class="card-head"><div class="card-title">Patient information</div><div class="card-sub">Fields marked * are required</div></div>
        <div class="card-body">
          

         
         <form action="/docregisteration" method="post">
          @csrf
           <div class="form-sec">
            <div class="form-sec-title">Doctor Registeration</div>
            <div class="form-grid">
           
            <input type="date">
            <input type="time">

              <div class="form-group fg-full" ><label class="form-label">Name</label>
                <input type="text" name="name" class="form-ctrl" placeholder="Enter your  Type">
              </div>
               <div class="form-group fg-full" ><label class="form-label">Email</label>
                <input type="text" name="email" class="form-ctrl" placeholder="Enter your  Type">
              </div>
               
               <div class="form-group fg-full" ><label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-ctrl" placeholder="Enter your  Type">
              </div>

              <div class="form-group fg-full">
                <label class="form-label">Address</label>
                <textarea id="r-notes" name="address" class="form-ctrl" placeholder="Describe symptoms, medications, or relevant history..."></textarea></div>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn-p" onclick="doRegister()">
              <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
              Add 
            </button>
       
          </div>
         </form>
         
        </div>
      </div>
    </div> 

</div>



       

 </div>      
@endsection