@extends('layouts.default')
@section('content')

<style>
  body .bbbootstrap {
    background-image: url({{asset('assets/img/ebookcardesk.jpg')}}) !important;
    background-size: cover;
    padding: 300px 0 30px 0;
    background-position: 26% 28%;
}

@media (max-width:320px)  { body .bbbootstrap {
    background-image: none !important;
    padding: 60px 0 30px 0;    
} }
@media (max-width:481px)  { body .bbbootstrap {
    background-image: none !important;
    padding: 60px 0 30px 0;    
} }
@media (max-width:641px)  { body .bbbootstrap {
    background-image: none !important;
    padding: 60px 0 30px 0;    
} }
.bbbootstrap {
    padding: 40px;
    margin-bottom: 22px;
    color: #fff;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
    background-color: #2e9df7;
    -webkit-box-shadow: 0 15px 15px -15px rgba(0, 0, 0, 0.25) inset, 0 -15px 15px -15px rgba(0, 0, 0, 0.25) inset;
    box-shadow: 0 15px 15px -15px rgba(0, 0, 0, 0.25) inset, 0 -15px 15px -15px rgba(0, 0, 0, 0.25) inset;
}

.bbbootstrap form {
    position: relative;
    
    margin: 22px auto 0;
}

span {
    margin: 0;
    padding: 0;
    border: 0;
    outline: 0;
    font-weight: inherit;
    font-style: inherit;
    font-size: 100%;
    font-family: inherit;
    vertical-align: baseline;
}


.bbbootstrap form input[type="text"] {
   
 
    border-color: #007dfe;
    border-radius: 4px;
    border: 2px solid #007dfe;
}
.bbbootstrap form input[type="date"] {
   
    border-color: #007dfe;
    border-radius: 4px;
    border: 2px solid #007dfe;
}
input.InputBox{
    font-family: "lucida grande", "Lucida Sans Unicode", tahoma, sans-serif;
    color: #333;
    font-size: 15px;
    padding: 3px;
    margin: 0;
 
    background: #fff;
    border: 1px solid #999;
    border: 1px solid rgba(0, 0, 0, 0.4);
}
.auto-search-wrapper input {
    border: 1px solid #576570;
    box-shadow: none;
    box-sizing: border-box;
    font-size: 1.25rem;
    padding: 0px 30px;
    border: 2px solid #007dfe;
}


input[type=text] {
    box-sizing: border-box;
}
input[type=date] {
    box-sizing: border-box;
}
.InputBox {
    
    padding: 6px 12px;
    font-size: 15px;
    line-height: 22px;
    border-radius: 4px;
}

.bbbootstrap form input[type="submit"] {
    position: absolute;
  
   
    float: right;
    padding: 15px 25px;
}

body .Button, body .button {
    background-color: #1268b3;
    background-image: none;
}


input[type="submit"] {
    -webkit-appearance: button;
    cursor: pointer;
}

.Button, .Button:hover, .Button:focus, .Button:active {
    text-shadow: none;
    border-color: transparent;
}

.Button {
    display: inline-block;
    padding: 6px 12px;
    vertical-align: middle;
    font-size: 13px;
    font-weight: 700;
    line-height: 22px;
    text-transform: uppercase;
    border: transparent solid 1px;
    border-radius: 3px;
    -webkit-transition: -webkit-box-shadow 50ms;
    transition: -webkit-box-shadow 50ms;
    -o-transition: box-shadow 50ms;
    transition: box-shadow 50ms;
    transition: box-shadow 50ms, -webkit-box-shadow 50ms;
    -webkit-font-smoothing: inherit;
    color: #fff;
    background-color: #2e9df7;
    background-repeat: repeat-x;
    background-color: #38a2f7;
    background-image: -webkit-linear-gradient(#38a2f7, #2498f7);
    background-image: -webkit-gradient(linear, left top, left bottom, from(#38a2f7), to(#2498f7));
    background-image: -o-linear-gradient(#38a2f7, #2498f7);
    background-image: linear-gradient(#38a2f7, #2498f7);
}
.intro {
    height: auto;
    position: relative;
    color: #ffffff;
}
.swiper-wrapper {
    position: relative;
    width: 100%;
    height: auto;
}
</style>
  <!-- ======= Intro Section ======= -->
  
  <div class="intro intro-carousel swiper position-relative">

 
    <div class="swiper-wrapper" style="display:block !important;">
    <div class="bbbootstrap">
<div class="container">
<form>   <div class="contact-map box">
            <div class="row">
              <div class="col-md-4 mb-1">
              <div class="auto-search-wrapper">
              <input type="text" autocomplete="off"  id="leavingfrom" class="full-width form-control form-control-lg form-control-a leaving_from"  placeholder="Leaving From"  />
 
              </div>
              </div>
              <div class="col-md-4 mb-1">
                  <div class="auto-search-wrapper">  
                      <input id="wheretogo" placeholder="Where to go" class="form-control form-control-lg form-control-a">
                  </div>
              </div>
              <div class="col-md-2 mb-1 span5">
                  <input type="date" id="dateofjourney" placeholder="<?=date('Y-m-d');?>" placeholder="Number For Passengers" class="form-control form-control-lg form-control-a">
            
              </div>
              <div class="col-md-2 mb-1">             
                  <div class="input-group mb-3">
                    <input type="number"  id="numofpassengers"  class="form-control form-control-lg form-control-a" placeholder="Number For Passengers" aria-label="Recipient's username" aria-describedby="button-addon2">
                    <button class="btn btn-primary" type="button" id="button-addon2">Search</button>
                  </div>
              
              </div>             
              </div>
            </div>
</form>
</div>
</div>
    
    </div>
    
  </div><!-- End Intro Section -->

  <main id="main">

    <!-- ======= Services Section ======= -->
    <section class="section-services">
      <div class="container">
        <div class="row hidden">
          <div class="col-md-12">
            <div class="title-wrap d-flex justify-content-between">
              <div class="title-box">
                <h2 class="title-a">Our Services</h2>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <div class="card-box-c foo">
              <div class="card-header-c d-flex">
                
                <div class="card-title-c align-self-center card-box-ico">
                  <h2 class="title-c"><span class="fa fa-wallet"></span> Rides at low prices</h2>
                </div>
              </div>
              <div class="card-body-c">
                <p class="content-c">
                No matter where you`re going, by bus or carpool, find the perfect ride from our wide range of destinations at low prices
                </p>
              </div>
              <div class="card-footer-c">
                <a href="#" class="link-c link-icon">Read more
                  <span class="bi bi-chevron-right"></span>
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-box-c foo">
              <div class="card-header-c d-flex">
               
                <div class="card-title-c align-self-center card-box-ico">
                  <h2 class="title-c"><span class="bi bi-calendar4-week"></span>Trust&Secure who you travel with</h2>
                </div>
              </div>
              <div class="card-body-c">
                <p class="content-c">
                 We know each of our members and bus partners.
                 We check reviews, profiles and IDs, so you know who you`re travelling with and can book your ride at ease on our secure platform.
                </p>
              </div>
              <div class="card-footer-c">
                <a href="#" class="link-c link-icon">Read more
                  <span class="bi bi-calendar4-week"></span>
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-box-c foo">
              <div class="card-header-c d-flex">
                
                <div class="card-title-c align-self-center card-box-ico">
                  <h2 class="title-c"><span class="bi bi-card-checklist"></span>Booking Ride</h2>
                </div>
              </div>
              <div class="card-body-c">
                <p class="content-c">
                Booking a ride has never been easier! Thanks to our simple web application powered by great technology, 
                you can book a ride close to you in just minutes.
                </p>
              </div>
              <div class="card-footer-c">
                <a href="#" class="link-c link-icon">Read more
                  <span class="bi bi-chevron-right"></span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Services Section -->

 
    <section class="section-agents section-t8 bg-blue mb-15 section-b">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="title-wrap d-flex justify-content-between">
              <div class="title-box">
                <h3 class="title-a text-white">Search carpool services in state </h3>
              </div>
              <div class="title-link">
                <a href="agents-grid.html">All States
                  <span class="bi bi-chevron-right"></span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <?php
          $indianStates = ['AR' => 'Arunachal Pradesh',
          'AR' => 'Arunachal Pradesh',
          'AS' => 'Assam',
          'BR' => 'Bihar',
          'CT' => 'Chhattisgarh',
          'GA' => 'Goa',
          'GJ' => 'Gujarat',
          'HR' => 'Haryana',
          'HP' => 'Himachal Pradesh',
          'JK' => 'Jammu and Kashmir',
          'JH' => 'Jharkhand',
          'KA' => 'Karnataka',
          'KL' => 'Kerala',
          'MP' => 'Madhya Pradesh',
          'MH' => 'Maharashtra',
          'MN' => 'Manipur',
          'ML' => 'Meghalaya',
          'MZ' => 'Mizoram',
          'NL' => 'Nagaland',
          'OR' => 'Odisha',
          'PB' => 'Punjab',
          'RJ' => 'Rajasthan',
          'SK' => 'Sikkim',
          'TN' => 'Tamil Nadu',
          'TG' => 'Telangana',
          'TR' => 'Tripura',
          'UP' => 'Uttar Pradesh',
          'UT' => 'Uttarakhand',
          'WB' => 'West Bengal',
          'AN' => 'Andaman and Nicobar Islands',
          'CH' => 'Chandigarh',
          'DN' => 'Dadra and Nagar Haveli',
          'DD' => 'Daman and Diu',
          'LD' => 'Lakshadweep',
          'DL' => 'National Capital Territory of Delhi',
          'PY' => 'Puducherry'];
          foreach($indianStates as $state){
          ?>
          <div class="col-md-3">
            <div class="">
             
              <div class="card-box-ico2 mb-2">
                <div class="card-header-d">
                  <div class="card-title-d align-self-center image-responsive">
                    <h5 class="title-d text-dec">
                      <a href="<?=url('');?>/search?from=<?=strtolower(str_replace(' ','-',$state));?>&to=&date=<?=date("Y-m-d");?>&passengers=1" class="link-two text-white"><?=$state;?>
                       </a>
                    </h5>
                  </div>
                
               
               
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
         
        </div>
        
      </div>
    </section><!-- End Agents Section -->
 
                
                
           
 
  
          </main><!-- End #main -->
  
@stop