
<!doctype html>
<html lang="zxx">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Links of CSS files -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/aos.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/meanmenu.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/remixicon.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/odometer.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/owl.theme.default.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/magnific-popup.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/fancybox.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/selectize.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/metismenu.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/simplebar.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/dropzone.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/navbar.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/footer.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/dashboard.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/responsive.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/home.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/CustomStyle.css')}}">
    <link rel="stylesheet" href="{{asset('assets/select2/dist/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/lightbox.min.css')}}">

    {{--    <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>--}}

    <meta name="csrf-token" content="{{ csrf_token() }}" />
@if(App::environment('production'))
   @include('home.seo')
   @yield('og')
   <title> @yield("title") </title>
   <meta name="description" content="@yield('description')">
   <meta name="keywords" content="@yield('keywords')">
   <link rel="canonical" href="@yield('canonical')" />
@else
   @yield("title")
@endif


</head>
<style>
    input {
        position: relative;
        width: 150px; height: 20px;
        color: white;
    }

    input:before {
        position: absolute;
        top: 3px; left: 3px;
        content: attr(data-date);
        display: inline-block;
        color: black;
    }

    input::-webkit-datetime-edit, input::-webkit-inner-spin-button, input::-webkit-clear-button {
        display: none;
    }

    input::-webkit-calendar-picker-indicator {
        position: absolute;
        top: 3px;
        right: 0;
        color: black;
        opacity: 1;
    }
    img.whatsapp{
        position: fixed;
        height: 100px;
        z-index: 100;
        bottom: 20%;
        right: 2%;

    }
    .last-item{
        vertical-align: bottom;
        margin-bottom: 2px;


    }
    .whatsapp-container{
        margin-top: .4rem;
        display: flex;
        align-items: center;

    }
    .whatsapp-container span{
        margin-left: 0.5rem;
    }

    .fraud{
        color: #b8b6b6;
        background-color: #212121;
        font-size: .9rem;
    }
</style>
<!-- Start Topbar Area -->
<div class="px-5 py-2 text-center fraud">
    <marquee behavior="" direction="">
        Please Beware of Scammers! ArtisanOga does not request payment from candidates for processing job applications. If you receive any suspicious links, text messages, or calls implying otherwise, please do not respond to such requests.
    </marquee>
</div>
<div class="topbar-area">
    <div class="container-fluid">
        <div class="row align-items-center">
            <a href="https://wa.me/message/ISPW2FLEFLOIB1" target="_blank" class="last-item">
                <div class="whatsapp-container">
                    <img class="whatsapp" src="{{asset("assets/images/chat.png")}}">
                </div>
            </a>
            <div class="d-flex justify-content-center justify-content-lg-end ">
                <div class="me-lg-4">
                    <ul class="topbar-action">
                        @if(isset(Auth::user()->id))
                            <li>
                                <a href="{{route('gateway.redirect')}}" ><i class="flaticon-user"></i> Dashboard</a>
                            </li>
                            <li >
                                <a href="{{route('account.logout')}}"><i class="flaticon-padlock"></i>Logout </a>
                            </li>
                        @else
                            <li>
                                <a href="{{route('login.log')}}"><i class="flaticon-padlock"></i> Log In</a>

                            </li>
                            <li>
                                <button type="button" id="displayButton" style="background-color: transparent;border-style: none;color: black"> <i class="flaticon-user"></i> Register</button>
                                {{--                            <a href="{{route('index.register.artisan')}}"><i class="flaticon-user"></i> Register</a>--}}
                            </li>
                        @endif

                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Topbar Area -->

<!-- Start Navbar Area -->
<div class="navbar-area">
    <div class="main-responsive-nav">
        <div class="container">
            <div class="main-responsive-menu">
                <div class="logo">
                    <a href="{{url('/')}}">
                        <img src="{{asset('artisanOga.png')}}" alt="logo" width="200">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="main-navbar">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="{{url('/')}}">
                    <img src="{{asset('artisanOga.png')}}" alt="logo" width="200">
                </a>

                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav m-auto">
                        <li class="nav-item">
                            <a href="{{url('/')}}" class="nav-link">
                                Home

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('index.about')}}" class="nav-link">
                                About Us
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('index.job.list')}}" class="nav-link ">Browse Jobs

                            </a>
                        </li>
                        <li class="nav-item">

                            <a href="{{route('index.services.list')}}" class="nav-link "> Browse Talent

                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('index.contact.us')}}" class="nav-link ">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('index.partnership')}}" class="nav-link ">Partnership</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- End Navbar Area -->
</html>
<!-- End Header Area -->

<div id="dialogModal" class="modal">

    <!-- Modal content -->
    <div class="modal-content">
        <span class="close">&times;</span>
        <div class="container">
            <div class="col-lg-12 col-md-12">
                <div class="mobile-app-content left-content">
                    <ul class="mobile-app-btn-list">
{{--                        <li><a href="{{route('index.staffing.employer')}}" class="playstote-btn">Register as an Employer <i class="ri-google-play-line"></i></a>--}}
                        <li><a href="{{route('index.staffing.employer')}}" class="playstote-btn">Register as an Employer <i class="ri-google-play-line"></i></a>
                        </li>
                        <li><a href="{{route('index.register.artisan')}}" class="applestore-btn">Register as a Job Seeker <i class="ri-app-store-line"></i></a></li>
                    </ul>
                </div>
            </div>
    </div>

</div>
</div>
<body>
