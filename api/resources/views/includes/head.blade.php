


<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>EbookCar.in || Book Ride or Publish Rides</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        <link href="{{asset('')}}">
        
         <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

        <!-- Vendor CSS Files -->
        <link href="{{asset('assets/vendor/animate.css/animate.min.css')}}" rel="stylesheet">
        <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
        <link href="{{asset('assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <!-- Template Main CSS File -->
        <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">
        <link href="{{asset('assets/datepicker/css/bootstrap-datepicker.min.css')}}" rel="stylesheet">
        <script type="text/javascript" src="{{asset('assets/js/jquery-1.11.1.js')}}"></script>
        <script type="text/javascript" src="{{asset('assets/js/jquery.validate.js')}}"></script>
        <script type="text/javascript" src="{{asset('assets/datepicker/js/bootstrap-datepicker.min.js')}}"></script>
        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}*,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}a{color:inherit;text-decoration:inherit}svg,video{display:block;vertical-align:middle}video{max-width:100%;height:auto}.bg-white{--bg-opacity:1;background-color:#fff;background-color:rgba(255,255,255,var(--bg-opacity))}.bg-gray-100{--bg-opacity:1;background-color:#f7fafc;background-color:rgba(247,250,252,var(--bg-opacity))}.border-gray-200{--border-opacity:1;border-color:#edf2f7;border-color:rgba(237,242,247,var(--border-opacity))}.border-t{border-top-width:1px}.flex{display:flex}.grid{display:grid}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.font-semibold{font-weight:600}.h-5{height:1.25rem}.h-8{height:2rem}.h-16{height:4rem}.text-sm{font-size:.875rem}.text-lg{font-size:1.125rem}.leading-7{line-height:1.75rem}.mx-auto{margin-left:auto;margin-right:auto}.ml-1{margin-left:.25rem}.mt-2{margin-top:.5rem}.mr-2{margin-right:.5rem}.ml-2{margin-left:.5rem}.mt-4{margin-top:1rem}.ml-4{margin-left:1rem}.mt-8{margin-top:2rem}.ml-12{margin-left:3rem}.-mt-px{margin-top:-1px}.max-w-6xl{max-width:72rem}.min-h-screen{min-height:100vh}.overflow-hidden{overflow:hidden}.p-6{padding:1.5rem}.py-4{padding-top:1rem;padding-bottom:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.pt-8{padding-top:2rem}.fixed{position:fixed}.relative{position:relative}.top-0{top:0}.right-0{right:0}.shadow{box-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px 0 rgba(0,0,0,.06)}.text-center{text-align:center}.text-gray-200{--text-opacity:1;color:#edf2f7;color:rgba(237,242,247,var(--text-opacity))}.text-gray-300{--text-opacity:1;color:#e2e8f0;color:rgba(226,232,240,var(--text-opacity))}.text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.text-gray-500{--text-opacity:1;color:#a0aec0;color:rgba(160,174,192,var(--text-opacity))}.text-gray-600{--text-opacity:1;color:#718096;color:rgba(113,128,150,var(--text-opacity))}.text-gray-700{--text-opacity:1;color:#4a5568;color:rgba(74,85,104,var(--text-opacity))}.text-gray-900{--text-opacity:1;color:#1a202c;color:rgba(26,32,44,var(--text-opacity))}.underline{text-decoration:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.w-5{width:1.25rem}.w-8{width:2rem}.w-auto{width:auto}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}@media (min-width:640px){.sm\:rounded-lg{border-radius:.5rem}.sm\:block{display:block}.sm\:items-center{align-items:center}.sm\:justify-start{justify-content:flex-start}.sm\:justify-between{justify-content:space-between}.sm\:h-20{height:5rem}.sm\:ml-0{margin-left:0}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}.sm\:pt-0{padding-top:0}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width:768px){.md\:border-t-0{border-top-width:0}.md\:border-l{border-left-width:1px}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){.lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (prefers-color-scheme:dark){.dark\:bg-gray-800{--bg-opacity:1;background-color:#2d3748;background-color:rgba(45,55,72,var(--bg-opacity))}.dark\:bg-gray-900{--bg-opacity:1;background-color:#1a202c;background-color:rgba(26,32,44,var(--bg-opacity))}.dark\:border-gray-700{--border-opacity:1;border-color:#4a5568;border-color:rgba(74,85,104,var(--border-opacity))}.dark\:text-white{--text-opacity:1;color:#fff;color:rgba(255,255,255,var(--text-opacity))}.dark\:text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.dark\:text-gray-500{--tw-text-opacity:1;color:#6b7280;color:rgba(107,114,128,var(--tw-text-opacity))}}
        </style>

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
    <style>
.auto-search-wrapper ul li:not(:last-child) {
    border-top: none;
}
.auto-search-wrapper ul li {
    cursor: pointer;
    margin: 0;
    overflow: hidden;
    padding: 10px;
    position: relative;
}
.auto-selected {
    background-color: #576570;
}
.auto-search-wrapper input {
    border: 1px solid #576570;
    box-shadow: none;
    box-sizing: border-box;
    font-size: 1.25rem;
    padding: 0px 30px;
}
      </style>

        <style>
           body {
            font-family: math;
            }
        .navbar-default.navbar-trans .nav-link, .navbar-default.navbar-reduce .nav-link {
            font-size: 1rem;
            color: #007dfe;
            font-weight: 300;
        }
        .color-b {
    color: #0186ff;
}
a:hover {
    color:#0186ff;
    text-decoration: none;
}
.card-box-ico {
    padding: 1rem 3rem 1rem 2.5rem;
    border: 0px solid #0186ff;
}
.card-box-ico2 {
    padding: 1rem 3rem 1rem 2.5rem;
    border: 2px solid #e4e7e9;
    border-radius: 10px;
}
.error{
    color: #dc3535 !important;
}
.php-email-form .sent-message2 {
    
    color: #fff;
    background: #18d26e;
    text-align: center;
    padding: 15px;
    font-weight: 600;
}
.navbar-default .dropdown .dropdown-menu {
    border-top: 4px solid #0186ff;
    border-left: 0;
    display: block;
    position: absolute;
    box-shadow: 0 2px rgba(17, 16, 15, 0.1), 0 2px 10px rgba(20, 19, 18, 0.1);
}
@media (min-width: 768px)
.navbar-default .dropdown .dropdown-menu {
    border-top: 4px solid #0186ff;
    border-left: 0;
    display: block;
    position: absolute;
    box-shadow: 0 2px rgba(17, 16, 15, 0.1), 0 2px 10px rgba(20, 19, 18, 0.1);
}
.navbar-default.navbar-reduce .nav-link:before {
    background-color: #0186ff;
}
.navbar-default.navbar-trans .nav-link:before {
    background-color: #0186ff;
}
.section-footer .item-list-a i {
    font-size: 18px;
    padding-right: 4px;
    color: #0186ff;
}
.title-c {
    font-size: 1.5rem;
}
.card-box-ico span {
    font-size: 2rem;
    color: #000000;
}
.bg-blue{
    background: #007dfe;
}
.section-b{
    padding-bottom: 8em !important;
}
@media (max-width: 767px){
.section-t8 {
    padding-top: 8rem !important;
}
}

.box-comments .list-comments li {
    border: 2px solid #e3e0e0;
    padding-bottom: 3.5rem;
    border-radius: 5px;
    padding: 5px;
    margin: 5px;
}
.text-blue{
    color:#007dfe !important
}
.text-border{
    border-left: 2px solid #0d6efd;
}
footer {
    background: #007dfe;
    text-align: center;
    padding: 30px 0;
}
.navbar-default .dropdown .dropdown-menu .dropdown-item:hover {
    background-color: #ffffff;
    color: #007dfe !important;
    transition: all 500ms ease;
}


        </style>
       
    </head>