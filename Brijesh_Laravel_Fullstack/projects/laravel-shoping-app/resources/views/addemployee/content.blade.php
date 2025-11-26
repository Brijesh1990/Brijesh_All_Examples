@extends('addemployee.layout')
@section('title_nm')
Home Page 
@endsection 
@section('content')
  <!-- fashion slider start here -->
  <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item  active">
            <img src="images/slider.png" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block  w-25 mx-auto">
                <p>Some representative placeholder</p>
                <h5>Fashion Lorem</h5>
               
              </div>
          </div>
          <div class="carousel-item">
            <img src="images/slider.png" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block  w-25 mx-auto">
                <p>Some representative placeholder</p>
                <h5>Fashion Lorem</h5>
               
              </div>
          </div>
          <div class="carousel-item">
            <img src="images/slider1.png" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block  w-25 mx-auto">
                <p>Some representative placeholder</p>
                <h5>Fashion Lorem</h5>
               
              </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
  
<section id="content">
        <div class="conatiner">
            <div class="row">
                <div class="col-md-6 mt-5">

                    <div class="card ms-5 border-0">
                            <img src="{{asset('images/image(2).png')}}" style="width:100%">

                            <div class="card-body shadow border-bottom-0">
                            <h6 class="text-danger mt-3">Hot Collection</h6>
                            <h2>New Trend For Women</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur mollis neque eu erat aliquet posuere. Curabitur quis placerat nulla, 
                                nec vulputate arcu</p>

                            <button type="button" class="btn btn-dark text-white btn-sm p-2">Shop Now</button>    
                        </div>
                    </div>
                    </div>

                    <div class="col-md-5 mt-1  p-5">
                     <div class="content-man">
                        <a href="#" class="btn btn-sm   p-3 btn-outline-white position-absolute collection">View Collections</a>
                        <img src="{{asset('images/man image.png')}}">
                       
                     </div>  

                     <div class="content-man mt-5">
                        <a href="#" class="btn btn-sm   p-3 btn-outline-white position-absolute collection">View Collections</a>
                        <img src="{{asset('images/man.png')}}">
                       
                     </div>   
                    </div>
                </div>


                <!-- featured items section start here -->

                <div class="container">
                 
               <h2 align="center" class="featured-hr"><span>Featured Items</span></h2>
                        
                <div class="featured w-25 mx-auto">
                <ul class="featured-link">
                    <li><a href="#">All</a></li>
                    <li><a href="#">Men</a></li>
                    <li><a href="#">Women</a></li>
                    <li><a href="#">Kids</a></li>
                    
                </ul>
                </div>
                <!-- products grid  -->
               <div class="row">
              
              
                <div class="col-md-3">
                    <img src="{{asset('images/image(3).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                    <h4> Womens kurti</h4>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-half text-danger"></span>
                    <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

                </div>

                <div class="col-md-3">
                    <img src="{{asset('images/image(4).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                    <h4> Womens kurti</h4>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-half text-danger"></span>
                    <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

                </div>


                <div class="col-md-3">
                    <img src="{{asset('images/image(5).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                    <h4> Womens kurti</h4>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-half text-danger"></span>
                    <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

                </div>

                <div class="col-md-3">
                    <img src="{{asset('images/image(6).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                    <h4> Womens kurti</h4>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-half text-danger"></span>
                    <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

                </div>



                <div class="col-md-3">
                    <img src="{{asset('images/image(3).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                    <h4> Womens kurti</h4>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-half text-danger"></span>
                    <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

                </div>

                <div class="col-md-3">
                    <img src="{{asset('images/image(4).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                    <h4> Womens kurti</h4>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-half text-danger"></span>
                    <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

                </div>


                <div class="col-md-3">
                    <img src="{{asset('images/image(5).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                    <h4> Womens kurti</h4>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-half text-danger"></span>
                    <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

                </div>

                <div class="col-md-3">
                    <img src="{{asset('images/image(6).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                    <h4> Womens kurti</h4>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-fill text-danger"></span>
                    <span class="bi bi-star-half text-danger"></span>
                    <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                    <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

                </div>
            </div>
            </div>
          </div>
        </div>

        <!-- 70 % off -->
        <div class="off-grid mt-5  position-relative">

        <img src="{{asset('images/slider1.png')}}">
        <div class="carousel-caption1  d-none position-absolute d-md-block">
            <h5 class="text-dark">70% OFF</h5>
            <p class="text-dark">70% off on selected products</p>
          </div>
          
        <img src="{{asset('images/image(6).png')}}">
        
        <div class="carousel-caption2  d-none position-absolute d-md-block">
            <h5 class="text-white">AMR CHEHARA KHARAP NA</h5>
            <p class="text-white">Chehara Dia ki hoy</p>
          </div>
        
          </div>
          

         <!-- trending items -->

           <!-- featured items section start here -->

           <div class="container mt-0">
            <h2 align="center" class="featured-hr"><span>Trending Items</span></h2>
                     
             <!-- products grid  -->
            <div class="row">
           
           
             <div class="col-md-3">
                 <img src="{{asset('images/Layer 10.png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                 <h4> Womens kurti</h4>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-half text-danger"></span>
                 <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

             </div>

             <div class="col-md-3">
                 <img src="{{asset('images/Layer 14.png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                 <h4> Womens kurti</h4>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-half text-danger"></span>
                 <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

             </div>


             <div class="col-md-3">
                 <img src="{{asset('images/Layer 17.png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                 <h4> Womens kurti</h4>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-half text-danger"></span>
                 <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

             </div>

             <div class="col-md-3">
                 <img src="{{asset('images/Layer 18.png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                 <h4> Womens kurti</h4>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-half text-danger"></span>
                 <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/Layer 19.png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

             </div>



             <div class="col-md-3">
                 <img src="{{asset('images/Layer 24.png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                 <h4> Womens kurti</h4>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-half text-danger"></span>
                 <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

             </div>

             <div class="col-md-3">
                 <img src="{{asset('images/image(4).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                 <h4> Womens kurti</h4>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-half text-danger"></span>
                 <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

             </div>


             <div class="col-md-3">
                 <img src="{{asset('images/image(5).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                 <h4> Womens kurti</h4>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-half text-danger"></span>
                 <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

             </div>

             <div class="col-md-3">
                 <img src="{{asset('images/image(6).png')}}" class="img-fluid" style="width: 100%; height: 350px;">
                 <h4> Womens kurti</h4>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-fill text-danger"></span>
                 <span class="bi bi-star-half text-danger"></span>
                 <h3><button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-heart"></i></button>

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><a href="images/image(3).png" download="images/image(3).png"><i class="bi bi-download"></i></a></button>   

                 <button type="button" class="btn btn-sm btn-outline-dark btn-light rounded-circle p-2"><i class="bi bi-share"></i></button> </h3>

             </div>
            </div>
         </div>
       </div>
     </div>

          <hr class="border border-1 w-25 mx-auto border-dark">
          <h5 class="text-center">Load more >></h5>
          <hr  class="border border-1 w-25 mx-auto border-dark">
          <br><br>
    <!--  client block section -->
    <div class="our-client mt-5">
        <div id="carouselExampleIndicators1" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide-to="1" aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner our-client-txt">
              <div class="carousel-item  active">
                <img src="#" class="d-block w-100" alt="...">
                <div class="carousel-caption our-client-section d-none d-md-block  w-75 mx-auto">
                    <blockquote>
                        <p class="text-center"><q>Nunc vulputate odio vitae sapien euismod rhoncus. Vestibulum ante orci, elemet molestie sed, efficitur a augue. Quisque placerat laoreet lorem” </p></q>
                        <p class="text-center"><img src="{{asset('images/Layer 22.png')}}" class="img-fluid  rounded-circle" style="width: 85px !important; height: 85px;"></p>
                        </blockquote>
                   
                  </div>
              </div>
              <div class="carousel-item">
                <img src="#" class="d-block w-100" alt="...">
                <div class="carousel-caption our-client-section d-none d-md-block  w-75 mx-auto">
                    <blockquote>
                        <p class="text-center"><q>Nunc vulputate odio vitae sapien euismod rhoncus. Vestibulum ante orci, elemet molestie sed, efficitur a augue. Quisque placerat laoreet lorem” </p></q>
                        <p class="text-center"><img src="{{asset('images/Layer 22.png')}}" class="img-fluid  rounded-circle" style="width: 85px !important; height: 85px;"></p>
                        </blockquote>
                   
                  </div>
              </div>
              <div class="carousel-item">
                <img src="#" class="d-block w-100" alt="...">
                <div class="carousel-caption our-client-section d-none d-md-block  w-75 mx-auto">
                    
                    <blockquote>
                    <p class="text-center"><q>Nunc vulputate odio vitae sapien euismod rhoncus. Vestibulum ante orci, elemet molestie sed, efficitur a augue. Quisque placerat laoreet lorem” </p></q>
                    <p class="text-center"><img src="{{asset('images/Layer 22.png')}}" class="img-fluid  rounded-circle" style="width: 85px !important; height: 85px;"></p>
                    </blockquote>
                    
                  </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
    </div>


    <!-- our blogs -->
    
     <!--  client block section -->
     <div class="container our-blogs mt-5">
        <h4 class="text-center">Our Blogs</h4>
        <hr  class="border border-1  mx-auto border-dark" style="width: 8%;">
        
        <div class="row">
        
        <div class="col-md-4">
        <div class="card">
            <img src="{{asset('images/Layer 23.png')}}" class="img-fluid" style="width: 100%; height: 250px;">
            <div class="card-body p-3">
            <h4>Some heading here</h4>
            <p>Vivamus ultrices ut erat ut ullamcorper. Sed sem est, pellentesque auctor malesuada in, sollicitupulvinar metus. Aliquam scelerisque aliquet faucibus</p>
            <p><button type="button" class="btn btn-sm btn-outline-dark">Read More</button></p>
            </div>
        </div>
        </div>

            
        <div class="col-md-4">
            <div class="card">
                <img src="{{asset('images/Layer 25.png')}}" class="img-fluid" style="width: 100%; height: 250px;">
                <div class="card-body p-3">
                <h4>Some heading here</h4>
                <p>Vivamus ultrices ut erat ut ullamcorper. Sed sem est, pellentesque auctor malesuada in, sollicitupulvinar metus. Aliquam scelerisque aliquet faucibus</p>
                <p><button type="button" class="btn btn-sm btn-outline-dark">Read More</button></p>
                </div>
            </div>
            </div>


                
        <div class="col-md-4">
            <div class="card">
                <img src="{{asset('images/Layer 24.png')}}" class="img-fluid" style="width: 100%; height: 250px;">
                <div class="card-body p-3">
                <h4>Some heading here</h4>
                <p>Vivamus ultrices ut erat ut ullamcorper. Sed sem est, pellentesque auctor malesuada in, sollicitupulvinar metus. Aliquam scelerisque aliquet faucibus</p>
                <p><button type="button" class="btn btn-sm btn-outline-dark">Read More</button></p>
                </div>
            </div>
            </div>

        
    </div>
</div>   

<!-- shop by brands -->
<div class="container mt-5">
    <h2 align="center" class="featured-hr"><span>Shop by brands</span></h2>
    <!-- apply carsels -->
    <section class="center slider">
        <div>
          <img src="{{asset('images/relience.png')}}" style="width: 100%; height: 150px;">
        </div>
        <div>
          <img src="{{asset('images/jordan.jpg')}}" style="width: 100%; height: 150px;">
        </div>
        <div>
          <img src="{{asset('images/pantaloons.jpg')}}" style="width: 100%; height: 150px;">
        </div>
        <div>
          <img src="{{asset('images/puma.jpg')}}" style="width: 100%; height: 150px;">
        </div>
        <div>
          <img src="{{asset('images/us.jpg') }}" style="width: 100%; height: 150px;">
        </div>
        <div>
          <img src="{{asset('images/zudio.jpg')}}" style="width: 100%; height: 150px;">
        </div>
        <div>
          <img src="{{asset('images/skrechers.webp')}}" style="width: 100%; height: 150px;">
        </div>
         </section>

</div>

</div>    
</section>
@endsection