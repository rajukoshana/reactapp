@extends('layouts.default')
@section('content')




<section class="contact">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 section-t8">
            <div class="contact-map box">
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
                  <input type="date" id="dateofjourney" value="<?=date('Y-m-d');?>" placeholder="<?=date('Y-m-d');?>" placeholder="Number For Passengers" class="form-control form-control-lg form-control-a">
            
              </div>
              <div class="col-md-2 mb-1">             
                  <div class="input-group mb-3">
                    <input type="number"  id="numofpassengers"  class="form-control form-control-lg form-control-a" placeholder="Number For Passengers" aria-label="Recipient's username" aria-describedby="button-addon2">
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
                @if(sizeof($rides)>0)
             @foreach($rides as $key => $value)
             @php
                            $values = explode("----",$value->keywords);
                        @endphp
             <li>
             
                  <div class="comment-avatar">
                    <img src="assets/img/author-2.jpg" class="img-rounded" alt="">
                  </div>
                  <div class="comment-details">
                  <div class="container">
   
  
  <dl class="row text-border">
  <h4 class="comment-author"></h4>
    <dt class="col-md-6 col-lg-6 col-sm-3 col-xs-3">{{$values[0]}}</dt>
    <dd class="col-md-6 col-lg-6  col-sm-9 col-xs-9">{{date('d-m-Y', strtotime($value->date_valid_from))}} {{$value->code}}.</dd>

    <dt class="col-md-6 col-lg-6 col-sm-3 col-xs-3">{{$values[1]}}</dt>
    <dd class="col-md-6 col-lg-6  col-sm-9 col-xs-9">
      <p>{{date('d-m-Y', strtotime($value->date_valid_from))}} {{date("H:i:s", strtotime($value->code.' + 3 hours'))}}</p>
         </dd>
        
         <dt class="col-md-6 col-lg-6 col-sm-3 col-xs-3 pt-2">Vechile Name</dt>
                      <dd class="col-md-6 col-lg-6  col-sm-9 col-xs-9">                       
                       <p class="comment-description">
                      <a href="">{{$value->sku}}  </a>
                      </p>  
                     </dd>
    <dt class="col-md-6 col-lg-6 col-sm-3 col-xs-3 text-truncate">Number Of Passengers({{$value->quantity}})</dt>
    <dd class="col-md-6 col-lg-6  col-sm-9 col-xs-9">
                        @for($k=0; $k<$value->quantity; $k++)
                       <i class="fa-solid fa-person-walking-luggage text-blue"></i>
                       @endfor
                       <p class="comment-description">{{$value->purchase_price}} 
                      <a href="" class="btn btn-primary btn-sm text-white">Book Now</a>
                      </p>  
                     </dd>

                     
                  </dl>
  
</div>
                   
                    
                  </div>
                </li>
             @endforeach
             @endif
             @if(sizeof($rides)==0)
             <p class="comment-description text-center">
                     <h4 class="text-center text-blue"> Rides Not Found</h4>
                      </p>  
             @endif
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
   
   
    
    @stop