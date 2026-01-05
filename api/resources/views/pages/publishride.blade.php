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
                      <h4 class="icon-title text-left">Publish Your Ride</h4>
             </div>
               
                <form id="signupForm" method="post" class="form-horizontal php-email-form" action="">
                  <div class="row">   
                  @csrf
                  
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="text" id="leavingfrom" name="leavingfrom" class="form-control form-control-lg form-control-a" placeholder="Leaving From" required="">
                      </div>
                    </div> 
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="text" id="wheretogo" name="wheretogo" class="form-control form-control-lg form-control-a" placeholder="Where to go" required="">
                      </div>
                    </div> 
                   
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="text" id="vehiclename" name="vehiclename" class="form-control form-control-lg form-control-a" placeholder="Vechicle Name" required="">
                      </div>
                    </div> 
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="number" id="journeyprice" name="journeyprice" class="form-control form-control-lg form-control-a" placeholder="Price For one Passenger" required="">
                      </div>
                    </div> 
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="number" id="noofpassengers" name="noofpassengers" class="form-control form-control-lg form-control-a" placeholder="Number For Passengers" required="">
                      </div>
                    </div> 
                    <div class="col-md-6 mb-3">
                      <div class="form-group">
                        <input type="date" id="journey_date" name="journey_date" class="form-control form-control-lg form-control-a" placeholder="Journey Date" required="">
                      </div>
                    </div> 
                    <div class="col-md-6 mb-3">
                   
                      <div class="form-group">
                        <select id="journey_time" name="journey_time" class="form-control form-control-lg form-control-a">
                        <?php
                          for($hours=0; $hours<24; $hours++)
                          {
                              for($mins=0; $mins<60; $mins+=30)
                              { 
                                  $time = str_pad($hours,2,'0',STR_PAD_LEFT).':'.str_pad($mins,2,'0',STR_PAD_LEFT).':00';
                                  echo '<option value= "'.$time.'">'.$time.'</option>';
                              }
                          }
                        ?>
</select>
                              </div>
                    </div> 
                    <div class="col-md-12 mb-3">
                      <div class="form-group">
                        <input type="text" id="journeyhours" name="journeyhours" class="form-control form-control-lg form-control-a" placeholder="Journey Total Hours" required="">
                      </div>
                    </div>  

                    <div class="col-md-12 my-3">
                      <div class="mb-3">
                        <div class="loading">Loading</div>
                        <div class="error-message2"></div>
                        <div class="sent-message2 hidden">Your ride successfully published. Thank you!</div>
                      </div>
                    </div>
                    <div class="col-md-12 text-center">
                      <button type="submit" class="btn btn-a">Publish Now</button>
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

        var leavingfrom=$("#leavingfrom").val();
        var wheretogo=$("#wheretogo").val();
        var vehiclename=$("#vehiclename").val();
        var noofpassengers=$("#noofpassengers").val();
        var journey_date=$("#journey_date").val();
        var journey_time=$("#journey_time").val();
        var journeyhours=$("#journeyhours").val();
        var journeyprice=$("#journeyprice").val();
        var CSRF_TOKEN = $('input[name="_token"]').attr('value');
      
        var host='<?=url('');?>';
        $.ajax({
          type:"POST",
          url: host+'/products/add', 
          dataType:"json",         
          data:{
            leavingfrom:leavingfrom,
            wheretogo:wheretogo,
            vehiclename:vehiclename,
            noofpassengers:noofpassengers,
            journey_date:journey_date,
            journey_time:journey_time,
            journeyhours:journeyhours, 
            journeyprice:journeyprice,
            "_token":CSRF_TOKEN          
          },
          success:function(resp){
           if(resp.success=='Successfully'){
           
              $(".sent-message2").removeClass("hidden");
              $(".sent-message").css("display","block !important");
              $(".error-message2").addClass("hidden");
           }

          }
        })
       

          
			}
      } );
		} );
	</script>

@stop
