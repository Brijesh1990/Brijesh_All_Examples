@extends('addemployee.layout')
@section('title_name')
::Home page
@endsection
@section('content')
<div class="container-fluid p-5 header">

<div class="fade modal" tabindex="-1" id="ademp" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Employee</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <form method="post">
            @csrf

            <div class="row">
            <div class="form-input mt-3 col-md-6">
                <input type="text" name="firstname" placeholder="FirstName *" required class="form-control">
            </div>
            
            <div class="form-input mt-3 col-md-6">
                <input type="text" name="lastname" placeholder="LastName *" required class="form-control">
            </div>
            </div>

            
            <div class="form-input mt-3">
                <input type="text" name="email" placeholder="Email *" required class="form-control">
            </div>

            
            <div class="form-input mt-3">
                <input type="password" name="password" placeholder="Password *" required class="form-control">
            </div>

            
            <div class="form-input mt-3">
                Male :<input type="radio" name="gender" value="male" class="">
                Female :<input type="radio" name="gender" value="female" class="">
                Other :<input type="radio" name="gender" value="other" class="">
            </div>

            
            <div class="form-input mt-3">
                <input type="text" name="phone" placeholder="Phone *" required class="form-control">
            </div>

            
            <div class="form-input mt-3">
                <select  name="country" placeholder="Country *" required class="form-control">
                <option value="">-select country-</option>
                @foreach($country as $country1)
                <option value="{{ $country1->id }}">{{ $country1->countryname }}</option>    
                @endforeach 
                </select>
            </div>

              
            <div class="form-input mt-3">
              <select  name="state" placeholder="State *" required class="form-control">
              <option value="">-select state-</option>
              @foreach($state as $state1)
              <option value="{{ $state1->id }}">{{ $state1->statename }}</option>    
              @endforeach 
              </select>
          </div>

            
          <div class="form-input mt-3">
            <select  name="city" placeholder="City *" required class="form-control">
            <option value="">-select city-</option>
            @foreach($city as $city1)
            <option value="{{ $city1->id }}">{{ $city1->cityname }}</option>    
            @endforeach      
            </select>
        </div>

          
        <div class="form-input mt-3">
          <textarea name="address" placeholder="Address *" required class="form-control"></textarea>
      </div>

            
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
  


<div class="container">  
<div class="row">
<div class="col-md-4">  
<button type="button" class="btn btn-secondary text-white mt-5 p-1" data-bs-toggle="modal" data-bs-target="#ademp">Add Employee  <span class="bi bi-person"></span></button>
</div>
<div class="col-md-8">

  
  <p align="justify"> <img src="https://www.softprodigy.com/storage/2021/02/SP-97.gif"  style="float: left; width:300px; height: 250px; padding: 10px;"> Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem tempore adipisci possimus vel iure unde qui officia eos, culpa minus reiciendis nulla alias consequuntur, tenetur perferendis temporibus ab, repudiandae fuga.Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem tempore adipisci possimus vel iure unde qui officia eos, culpa minus reiciendis nulla alias consequuntur, tenetur perferendis temporibus ab, repudiandae fuga.Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem tempore adipisci possimus vel iure unde qui officia eos, culpa minus reiciendis nulla alias consequuntur, tenetur perferendis temporibus ab, repudiandae fuga.Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem tempore adipisci possimus vel iure unde qui officia eos, culpa minus reiciendis nulla alias consequuntur, tenetur perferendis temporibus ab, repudiandae fuga.Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem tempore adipisci possimus vel iure unde qui officia eos, culpa minus reiciendis nulla alias consequuntur, tenetur perferendis temporibus ab, repudiandae fuga.</p>
</div>
</div>

</div>

</div>
@endsection
    

