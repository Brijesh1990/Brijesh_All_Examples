@extends('addemployee.layout')
@section('title_name')
::Home page
@endsection
@section('content')
<div class="container-fluid p-5 header">
<div class="row">
<div class="col-md-4">
    <h2>Edit employee Data</h2>
    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Dolor provident iste dolore, mollitia iure deserunt atque et illum dicta numquam, magni aut possimus non corporis voluptates doloribus voluptatibus porro minus!</p>
</div>
<div class="col-md-8">
<h5 class="modal-title">Edit Employee</h5>
       
          <form method="post">
            @csrf

            <div class="row">
            <div class="form-input mt-3 col-md-6">
                <input type="text" name="firstname" value="{{$data->firstname}}" placeholder="FirstName *" required class="form-control">
            </div>
            
            <div class="form-input mt-3 col-md-6">
                <input type="text" name="lastname" value="{{$data->lastname}}" placeholder="LastName *" required class="form-control">
            </div>
            </div>

            
            <div class="form-input mt-3">
                <input type="text" name="email" value="{{$data->email}}" placeholder="Email *" required class="form-control">
            </div>

            
            <div class="form-input mt-3">
                Male :<input type="radio" name="gender" value="male" {{ $data->gender=='male' ? 'checked' : '' }} class="">
                Female :<input type="radio" name="gender" value="female"  {{ $data->gender=='female' ? 'checked' : '' }} class="">
                Other :<input type="radio" name="gender" value="other" {{ $data->gender=='other' ? 'checked' : '' }} class="">
            </div>

            
            <div class="form-input mt-3">
                <input type="text" name="phone" value="{{$data->phone}}" placeholder="Phone *" required class="form-control">
            </div>

            
            <div class="form-input mt-3">
                <select  name="country" placeholder="Country *" required class="form-control">
                <option value="">-select country-</option>
                @foreach($country as $country1)
                   @if($country1->id==$data->countryid)
                <option value="{{ $data->countryid }}" selected="selected">{{ $data->countryname }}</option>
                   @else 
                <option value="{{ $country1->id }}">{{ $country1->countryname }}</option>
                   @endif    
                @endforeach 
                </select>
            </div>

              
            <div class="form-input mt-3">
              <select  name="state" placeholder="State *" required class="form-control">
              <option value="">-select state-</option>
              @foreach($state as $state1)
              @if($state1->id==$data->stateid)
                <option value="{{ $data->stateid }}" selected="selected">{{ $data->statename }}</option>
                   @else 
              <option value="{{ $state1->id }}">{{ $state1->statename }}</option>  
                @endif  
              @endforeach 
              </select>
          </div>

            
          <div class="form-input mt-3">
            <select  name="city" placeholder="City *" required class="form-control">
            <option value="">-select city-</option>
            @foreach($city as $city1)
            @if($city1->id==$data->cityid)
                <option value="{{ $data->cityid }}" selected="selected">{{ $data->cityname }}</option>
                   @else 
            <option value="{{ $city1->id }}">{{ $city1->cityname }}</option>
                  @endif    
            @endforeach      
            </select>
        </div>

          
        <div class="form-input mt-3">
          <textarea name="address" placeholder="Address *" required class="form-control">{{$data->address}}</textarea>
      </div>

        <div class="form-input mt-3">
            <button type="submit" class="btn btn-primary">Update Employee</button>
        </div>
      </div>
    </div>
</div>


@endsection