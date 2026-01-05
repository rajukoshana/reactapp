@extends('layouts.default')
@section('content')
<link
      rel="stylesheet"
      href="{{asset('assets/mapassets/leaflet.css')}}"
    />
    <script src="{{asset('assets/mapassets/leaflet.js')}}"></script>
    <link
      rel="stylesheet"
      href="{{asset('assets/mapassets/autocomplete.min.css')}}"
    />
    <script src="{{asset('assets/mapassets/autocomplete.min.js')}}"></script>
    <script src="{{asset('assets/mapassets/github-corner.js')}}"></script>
    <link rel="stylesheet" href="{{asset('assets/mapassets/global.css')}}" />


<section class="contact">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 section-t8">
            <div class="contact-map box">
            <div class="row">
              <div class="col-md-3 mb-1">
              <div class="ui-widget">
              <input
            type="text"
            autocomplete="off"
            id="search"
            class="full-width form-control form-control-lg form-control-a"
            placeholder="enter the city name"
          />
  <input id="tags" placeholder="Leaving From" class="form-control form-control-lg form-control-a">
</div>
              </div>
              <div class="col-md-3 mb-1">
              <div class="ui-widget">
  
  <input id="tags2" placeholder="Where to go" class="form-control form-control-lg form-control-a">
</div>
              </div>
              <div class="col-md-3 mb-1">
             
   
             <input type="date" id="dateofjourney" placeholder="Number For Passengers" class="form-control form-control-lg form-control-a">
             
             </div>
              <div class="col-md-3 mb-1">
             
              <div class="input-group mb-3">
  <input type="number"  id="numofpassengers" placeholder="Number For Passengers" class="form-control form-control-lg form-control-a" aria-label="Recipient's username" aria-describedby="button-addon2">
  <button class="btn btn-primary" type="button" id="button-addon2">Search</button>
</div>
              
              </div>
             

             
              </div>
            </div>
          </div>
          <div class="col-sm-12">
            <div class="row justify-content-center">
              <div class="col-md-12">
              <div class="icon-box-title">
                      <h4 class="icon-title text-left">Search Results</h4>
             </div>
             <section class="section-agents mb-15 section-b">
      <div class="">
        <div class="row">
          <div class="col-md-12">
    <div class="box-comments">
    @csrf
              <ul class="list-comments">
             @foreach($rides as $key => $value)
             <li>
             
                  <div class="comment-avatar">
                    <img src="assets/img/author-2.jpg" alt="">
                  </div>
                  <div class="comment-details">
                  <div class="container">
   
  
  <dl class="row text-border">
  <h4 class="comment-author">{{$value->keywords}}</h4>
    <dt class="col-sm-3 col-xs-3">{{$value->keywords}}</dt>
    <dd class="col-sm-9 col-xs-9">{{date('d-m-Y', strtotime($value->date_valid_from))}}.</dd>

    <dt class="col-sm-3 col-xs-3">{{$value->keywords}}</dt>
    <dd class="col-sm-9 col-xs-9">
      <p>{{date('d-m-Y', strtotime($value->date_valid_from))}}.</p>
         </dd>

    <dt class="col-sm-3 text-truncate">Number Of Passengers({{$value->quantity}})</dt>
    <dd class="col-sm-9">
                        @for($k=0; $k<$value->quantity; $k++)
                       <i class="fa-solid fa-person-walking-luggage text-blue"></i>
                       @endfor
                       <p class="comment-description">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dolores reprehenderit, provident cumque
                        ipsam temporibus maiores
                        quae natus libero optio, at qui beatae ducimus placeat debitis voluptates amet corporis.
                      </p>  
                     </dd>
                  </dl>
  
</div>
                   
                    
                  </div>
                </li>
             @endforeach
             </ul>
            </div>
          </div>
          </div>  </div>
          </section>
              </div>
            
            </div>
          </div>
        </div>
      </div>
    </section>
    <input type="hidden" id="current_state" value="">
   
    <script src="{{asset('assets/mapassets/script.js')}}"></script>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
    <script>
       var state_name;
       var current_state=$("#current_state").val();
$(document).ready(function(){
  if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(showLocation);       
    }
    var host='<?=url('');?>';
    var CSRF_TOKEN = $('input[name="_token"]').attr('value');

    var latitude;
    function showLocation(position,state_name)
    {    
     latitude = position.coords.latitude;
    var longitude = position.coords.longitude; 
       $.ajax({      
              url:host+'/fetchstate?_token='+CSRF_TOKEN,
              data:{
                latitude:latitude,
                longitude:longitude,
                _token:CSRF_TOKEN,
              },
             
              success:function(msg){               
               $("#current_state").val(msg);
               current_state=$("#current_state").val();
              }
          });
        } 
        var current_state=$("#current_state").val();
        alert(current_state);
$("#tags").autocomplete({
source:host+'/fetchregions?_token='+CSRF_TOKEN+'&state='+$("#current_state").val(),
minLength:3,//search after two characters
select: function(event,ui){
    //do something
    }
}).keypress(function (e, data, ui) {
            if (e.which == 13) {
            //selected memberid when pressing enter key
            //self.selectedMemberId(ui.item.value); //selected memberid
              }
            });

$("#tags2").autocomplete({
source:host+'/fetchregions?_token='+CSRF_TOKEN,
minLength: 2,//search after two characters
select: function(event,ui){
    //do something
    }
});
  } );



 
      </script>

    @stop