@extends('layouts.default')
@section('content')
<section class="contact">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 section-t8">
            <div class="contact-map box">
           
            </div>
          </div>
        
          <div class="col-sm-12">
            <div class="row justify-content-center">
              <div class="col-md-6">
              <div class="icon-box-title">
                      <h4 class="icon-title text-left">Signup Here
                     
                      </h4>
             </div>
               
                <form id="signupForm"  class="form-horizontal php-email-form">
                @csrf
                  <div class="row">   
                  <div class="ol-md-12 mb-3">
                      <div class="form-group">
                        <input  id="fullname" type="text" name="fullname" class="form-control form-control-lg form-control-a fullname" placeholder="Enter Your Fullname" required="">
                      </div>
                    </div>    
                  
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="email" id="emailaddress" name="emailaddress" class="form-control form-control-lg form-control-a" placeholder="Enter Your Email Address" required="">
                      </div>
                    </div> 
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="text" id="phonenumber" name="phonenumber" class="form-control form-control-lg form-control-a" placeholder="Enter Your Phone number" required="">
                      </div>
                    </div> 
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="password" id="password" name="password" class="form-control form-control-lg form-control-a" placeholder="Enter Your Password" required="">
                      </div>
                    </div> 
                                 
                    <div class="col-md-12 my-3">
                      <div class="mb-3">
                        <div class="loading">Loading</div>
                       
                        <div class="sent-message">Your message has been sent. Thank you!</div>
                      </div>
                    </div>
                    <div class="col-md-12 text-center">
                      <button type="submit" class="btn btn-a">Signup Now</button>
                    </div>
                  </div>
                </form>
              </div>
            
            </div>
          </div>
         
        </div>
      </div>
    </section>
    <script type="text/javascript">
	

		$( document ).ready( function () {
			$( "#signupForm" ).validate( {
				submitHandler: function () {
          var CSRF_TOKEN = $('input[name="_token"]').attr('value');
          
          var form = $(this); 
          var formData =$( "#signupForm" ).serialize();
          var host='<?=url('');?>';
        $.ajax({
          type:"POST",
          dataType:"json", 
          url:host+'/users/store',
          data:formData,
          success:function(resp){
            if(resp.success=='Successfully'){           
           window.location.href='<?=url('/dashboard');?>';
            }else{
             
              $(".error-message2").removeClass("User email already existed");
            }
          }
        })
			
			}
      } );
		} );
	</script>
@stop
