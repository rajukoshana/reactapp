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
                      <h4 class="icon-title text-left">Login Here</h4>
             </div>
                <form id="loginform" class="php-email-form">
              
                @csrf
                  <div class="row">                  
                    <div class="ol-md-12 mb-3">
                      <div class="form-group">
                        <input name="email" type="email" class="form-control form-control-lg form-control-a email"  placeholder="Enter Your Email Address" required="">
                      </div>
                    </div>
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="password" name="password" class="form-control form-control-lg form-control-a password" placeholder="Enter Your Password" required="">
                      </div>
                    </div>                  
                    <div class="col-md-12 my-3">
                      <div class="mb-3">
                        <div class="loading">Loading</div>
                        <div class="alert alert-danger error-message2 hidden"></div>
                        <div class="sent-message">Your message has been sent. Thank you!</div>
                      </div>
                    </div>
                    <div class="col-md-12 text-center">
                      <button type="submit" class="btn btn-a">Login</button>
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
    $( "#loginform" ).validate( {
      submitHandler: function () {
        var CSRF_TOKEN = $('input[name="_token"]').attr('value');
        
        var form = $(this); 
        var formData =$( "#loginform" ).serialize();
        var host='<?=url('');?>';
      $.ajax({
        type:"POST",
        dataType:"json", 
        url:host+'/users/login_check',
        data:formData,
        success:function(resp){
          if(resp.success=='Successfully'){           
           window.location.href='<?=url('/dashboard');?>';
            }else{              
             
              $(".error-message2").removeClass("hidden");
              $(".error-message2").html("Enter valid logins")
            }
        }
      })
    
    }
    } );
  } );
</script>
    @stop