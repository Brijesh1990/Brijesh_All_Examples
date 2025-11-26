@extends('addemployee.layout')
@section('title_nm')
Contact Us
@endsection 
@section('content')
<section id="content">
        <div class="container mt-5">
        <h2 align="center" class="featured-hr"><span>Contact with us</span></h2>        
        
        <div class="row">
            <div class="col-md-5 p-5 bg-transparent text-dark">
                  <p><b>Office Address : </b> TOPS Technologies, 1st Floor, <br> Aditya Complex, Jalaram 2 Street Number 2, <br> above Sbi Bank, nr. Indira Circle Rajkot-36005</p>
        <p><iframe src="https://www.google.com/maps/embed?pb=!4v1693048267509!6m8!1m7!1srbl6uHbAofibnSzcZmffeg!2m2!1d22.29018211539379!2d70.77483123698964!3f72.03517623877283!4f0!5f0.7820865974627469" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></p>
            </div>
            <div class="col-md-7 p-5">
                <h6>Contact Form </h6>
                <hr class="border border-1 w-50 border-dark">

            <!-- success message of data store -->
@if(Session('success'))
    <div class='alert alert-success p-3'>
    <span class="text-dark">{{session('success')}}</span>
    </div>  
@endif
     <!-- error message of validations -->
     @if($errors->any()) 
    <div class='alert alert-danger p-3'>
            @foreach($errors->all() as $err)
            <ul>
                <li>{{$err}}</li>
        </ul>
        @endforeach           
     </div>  
     @endif

                <form method="post">
                    @csrf

                    <div class="input-group mt-2">
                        <input type="text" name="firstname" placeholder="FirstName *"  class="form-control">
                    </div>

                    <div class="input-group mt-2">
                        <input type="text" name="lastname" placeholder="LastName *"  class="form-control">
                    </div>
                    
                    <div class="input-group mt-2">
                        <input type="text" name="email" placeholder="Email *" class="form-control">
                    </div>
                    
                    <div class="input-group mt-2">
                        <input type="text" name="phone" placeholder="Phone *"  class="form-control">
                    </div>
        
                    
                    <div class="input-group mt-2">
                        <textarea name="message" placeholder="Message *" class="form-control"></textarea>
                    </div>
                  
               
        
                    <div class="input-group mt-2">
                        <input type="submit" name="send" value="Send"  class="btn btn-dark text-white w-25">
                    
                        <input type="reset" name="reset" value="Reset"  class="btn btn-danger text-white w-25 ms-5">
                    
                    </div>
                   
                </form>
            </div>
        
         </div>   
        
        
        
        

        </div>
        </section>
              
        @endsection