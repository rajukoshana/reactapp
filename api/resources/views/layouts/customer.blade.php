<html>
    <head>
    @include('includes.c_head')
    </head>
    <body class="with-welcome-text">
    <div class="container-scroller">
            @include('includes.c_header')
          <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-sm-12">
            @yield("content")
            </div>
          </div>
        </div>
       
      </div>
        
        </div>
      
           
        <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
  <script src="{{asset('assets/vendor/php-email-form/validate.js')}}"></script>

  <!-- Template Main JS File -->
  <script src="{{asset('assets/js/main.js')}}"></script>
  <script src="{{asset('assets/mapassets/script.js')}}"></script>
    
  <script>
        $('#sandbox-container input').datepicker({
    todayBtn: "linked",
    clearBtn: true,
    daysOfWeekHighlighted: "0,6",
    beforeShowDay: function(date){
          if (date.getMonth() == (new Date()).getMonth())
            switch (date.getDate()){
              case 4:
                return {
                  tooltip: 'Example tooltip',
                  classes: 'active'
                };
              case 8:
                return false;
              case 12:
                return "green";
          }
        },
    beforeShowMonth: function(date){
          if (date.getMonth() == 8) {
            return false;
          }
        },
    beforeShowYear: function(date){
          if (date.getFullYear() == 2007) {
            return false;
          }
        },
    toggleActive: true
});
        </script>
    </body>
    
</html>