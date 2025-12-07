
<!doctype html>
<html lang="zxx">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100&display=swap" rel="stylesheet">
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
    <link rel="stylesheet" href="{{asset('assets/css/CustomStyle.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/datatable.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/select2/dist/css/select2.min.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="{{asset('_images/artisanfavicon-122x122.png')}}">
    <script src="https://cdn.tiny.cloud/1/b7413pjdw8v8qj1mbf9u5x1wqbpna8b5kxh099d2mr2bwcgj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- Bootstrap Datepicker CSS & JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <style>
        img.whatsapp{
            position: fixed;
            height: 100px;
            z-index: 100;
            bottom: 20%;
            right: 2%;
        }
    </style>
</head>
<body>
<a href="https://wa.me/message/ISPW2FLEFLOIB1" target="_blank" class="last-item">
    <div class="whatsapp-container">
        <img class="whatsapp" src="{{asset("assets/images/chat.png")}}">
    </div>
</a>
<!-- Start Preloader Area -->
<div class="preloader-area">
    <div class="spinner">
        <div class="inner">
            <div class="disc"></div>
            <div class="disc"></div>
            <div class="disc"></div>
        </div>
    </div>
</div>
<!-- End Preloader Area -->

<!-- Start Sidemenu Area -->
<div class="sidemenu-area">
    <div class="sidemenu-header">
        <a href="{{url('/')}}" class="navbar-brand d-flex align-items-center">
            <img src="{{asset('artisanOga.png')}}" alt="image">
        </a>

        <div class="responsive-burger-menu d-block d-lg-none">
            <span class="top-bar"></span>
            <span class="middle-bar"></span>
            <span class="bottom-bar"></span>
        </div>
    </div>
    <?php   // \Illuminate\Support\Facades\Request::segment(1) ?>
    @if(\Illuminate\Support\Facades\Auth::user()->role ==="Admin" || \Illuminate\Support\Facades\Auth::user()->role ==="IT" || \Illuminate\Support\Facades\Auth::user()->role ==="Recruiter")
        @include('shared.sidebars.admin')
    @elseif(\Illuminate\Support\Facades\Auth::user()->role ==="Employer")
        @include('shared.sidebars.employers')
    @elseif(\Illuminate\Support\Facades\Auth::user()->role === "Agent")
        @include('shared.sidebars.agents')
    @else
        @include('shared.sidebars.users')
    @endif
</div>
<!-- End Sidemenu Area -->

<!-- Start Main Dashboard Content Wrapper Area -->
<div class="main-dashboard-content d-flex flex-column">

    <!-- Start Navbar Area -->
    <div class="navbar-area">
        <div class="main-responsive-nav">
            <div class="main-responsive-menu">
                <div class="responsive-burger-menu d-lg-none d-block">
                    <span class="top-bar"></span>
                    <span class="middle-bar"></span>
                    <span class="bottom-bar"></span>
                </div>
            </div>
        </div>

        <div class="main-navbar">

            <nav class="navbar navbar-expand-md navbar-light">
                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto">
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
                            <a href="{{route('index.job.list')}}" class="nav-link">Browse Jobs

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('index.services.list')}}" class="nav-link ">Browse Talent

                            </a>
                        </li>

{{--                        <li class="nav-item">--}}
{{--                            <a href="{{url('/blog')}}" class="nav-link ">Blog--}}

{{--                            </a>--}}
{{--                        </li>--}}

                        <!--   <li class="nav-item">
                               <a href="https://tailor.guide/special-offer-xyz" class="nav-link" target="_blank">TailorGuide

                               </a>
                           </li>-->

                        <li class="nav-item">
                            <a href="{{route('index.contact.us')}}" class="nav-link ">Contact</a>
                        </li>
                    </ul>

                    <div class="others-options d-flex align-items-center">

                        <div class="option-item">
                            <div class="dropdown profile-nav-item">
                                <a href="#" class="dropdown-bs-toggle" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    @if(!empty(Auth::user()->profile_image))
                                        <div class="menu-profile">
                                            <img src="{{asset('storage/'. Auth::user()->profile_image)}}" class="rounded-circle" alt="image">
                                            <span class="name">My Account</span>
                                        </div>
                                    @else
                                        <div class="menu-profile">
                                            <img src="{{asset('icon_02.jpeg')}}" class="rounded-circle" alt="image">

                                            <span class="name">My Account</span>
                                        </div>
                                    @endif
                                </a>

                                <div class="dropdown-menu">
                                    <div class="dropdown-header d-flex flex-column align-items-center">

                                        <div class="info text-center">
                                            <span class="name">{{Auth::user()->firstname.' '.Auth::user()->lastname}}</span>
                                            <p class="mb-3 email">{{Auth::user()->email}}</p>
                                        </div>
                                    </div>

                                    <div class="dropdown-body">
                                        <ul class="profile-nav p-0 pt-3">
                                            <li class="nav-item active">
                                                <a href="{{route('user.profile')}}" class="nav-link">
                                                    <span class="icon"><i class="ri-home-line"></i></span>
                                                    <span class="menu-title">Profile</span>
                                                </a>
                                            </li>


                                        </ul>
                                    </div>
                                    <div class="dropdown-body">
                                        <ul class="profile-nav p-0 pt-3">
                                            <li class="nav-item active">
                                                <a href="{{route('admin.change.password')}}" class="nav-link">
                                                    <i class="ri-lock-unlock-fill"></i> </span>
                                                    <span class="menu-title"> Change Password</span>
                                                </a>
                                            </li>


                                        </ul>
                                    </div>

                                    <div class="dropdown-footer">
                                        <ul class="profile-nav">
                                            <li class="nav-item">
                                                <a href="{{route('account.logout')}}" class="nav-link"><i class="ri-logout-box-r-line"></i> <span>Logout</span></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- End Navbar Area -->
