@extends('home.layouts.content')
@section("title", "Artisans and blue-collar workers recruitment platform")
@section("description", "Hire artisans and blue collar professionals such as tailors, chefs, plumbers, painters, electricians, marketers, waiters, etc in Nigeria")
@section("canonical", "")
@section('keywords', "Blue-collar jobs, tailoring jobs, hotel jobs, carpentry jobs, accountant jobs, maintenance jobs, hire tailors, hire factory workers, hot Nigerian jobs, recruitment agency, spa therapy jobs, hire nurses, hire house painters, hire electricians, nanny jobs, hire construction workers, artisan jobs")
@section('content')
    <style>
        .hero-btn a{
            padding: 1rem 3rem !important;
            margin-right: 1rem;
            font-size: 1.5rem;
            margin-top: 0rem;
        }

        .hero-btn a.find-work{
            border: 10px solid white;

        }

        .industry{
            color: transparent;
            text-shadow: 0 0 5px rgba(0,0,0,0.5);
            -webkit-user-select: none; /* Safari */
            -ms-user-select: none; /* IE 10 and IE 11 */
            user-select: none; /* Standard syntax */
        }

        /* Extra small devices (phones, 600px and down) */
        @media only screen and (max-width: 600px) {

            .main-banner-content-with-search h2 {
                font-size: 2rem !important;

            }
            .hero-btn a{
                padding: .5rem 1.5rem !important;
                font-size: 1.5rem;

            }
        }

        .main-banner-area-with-bg-image .dropdown{
            margin-top: 2rem;
            margin-right: 1rem;
        }
        .main-banner-area-with-bg-image .dropdown button{
            padding: 1.6rem 3rem;
            font-size: 1.5rem;
        }

        a.dropdown-item{
            margin-top: .5rem !important;
        }

        .hero-btn a.employer{
            padding: 1.65rem 3rem !important;
        }

        .testimonial h2:after{
            background: none repeat scroll 0 0 #000000;
            bottom: -10px;
            content: "";
            display: block;
            height: 7px;
            position: relative;
            width: 100px;
            left: 20rem;
        }
        .testimonial h2{
            color: #e98400;;
            margin-bottom: 5rem;
            font-size: 4rem;

        }
        .testimonial .curl-border{
            position: relative;
            border-radius: .5rem;
            padding-top: 6rem;
            margin: 0rem 1rem 0rem 1rem;
            max-width: 100%;
        }

        .testimonial .curl-border img{
            border-radius: 50%;
            width: 140px;
            background-color: white;
            border: .5rem solid #e98400;
            position: absolute;
            top: -5rem;
            left: 40%;
        }
        .testimonial .section-title{
            margin-bottom: 0rem !important;
            margin-top: 5rem !important;
        }

        .curl-border{
            height: 22rem;
        }

        .even{
            background-color: #e98400;
            color: white;
        }
        .odd{
            border: 5px solid #e98400;
        }
        .odd .text-color{
            color: #e98400;
        }
        .no-js .owl-carousel, .owl-carousel.owl-loaded{
            max-width: 100%;
        }

        .heros{
            padding: 8rem 0rem 0rem 0rem;
            background: #F2F2F2;
        }
        .heros .head{
            font-size: 3rem;
            word-spacing: .5rem;
            font-weight: bolder;
        }
        .heros .bottom{
            font-size: 2rem;
            font-weight: normal;
        }
        .gold{
            color: #ffa836;
        }

        :root {
            --offset: 6px;
        }

        .animation, .carousel-animation {
            position: relative;
            overflow: hidden;
            width: 20rem;
            height: 70px;
        }

        .heros  .text-animation{
            display: block;
            box-sizing: border-box;
            position: absolute;
            top: 70px;
            -webkit-background-clip: text;
            background-clip: text;

            background-repeat: no-repeat;
            overflow: hidden;
        }

        .heros  .text-animation[data-show] {
            transform: translateY(-100%);
            transition: .5s transform ease-in-out;
        }

        .heros  .text-animation[data-up] {
            transform: translateY(-200%);
            transition: .5s transform ease-in-out;
        }

        .heros .text-animation:nth-child(1) {
            background-image: linear-gradient(45deg, #0ecffe 50%, #07a6f1);
        }

        .heros .text-animation:nth-child(2) {
            background-image: linear-gradient(45deg, #18e198 50%, #0ec15d);
        }

        .heros .text-animation:nth-child(3) {
            background-image: linear-gradient(45deg, #8a7cfb 50%, #633e9c);
        }

        .heros .text-animation:nth-child(4) {
            background-image: linear-gradient(45deg, #fa7671 50%, #f45f7f);
        }
        /* Small devices (portrait tablets and large phones, 600px and up) */
        @media only screen and (max-width: 600px) {
            .mb-xs-0{
                margin-bottom: 0rem !important;
            }
            .animation{
                margin-top: .2rem;
                width: 14rem;
                height: 27px;
            }
            .heros{
                padding-top: 1rem;

            }
            .heros  .text-animation {
                top: 40px;
            }
            .testimonial h2:after{
                background: none repeat scroll 0 0 #000000;
                bottom: -10px;
                content: "";
                display: block;
                height: 7px;
                position: relative;
                width: 100px;
                left: 7rem;
            }
            .testimonial h2{
                font-size: 2.5rem;

            }
            .testimonial .curl-border img{

                left: 30%;
            }
            .curl-border{
                height: auto;
            }
            .main-banner-area-with-bg-image .dropdown button{
                padding: 1rem !important;
                font-size: 1.5rem;
            }
            .hero-btn a.employer{
                padding: 1.2rem 1.5rem !important;
            }

            .heros .head{
                font-size: 1.8rem;
                word-spacing: .1rem;
                font-weight: bolder;
            }
            .heros .bottom{
                font-size: 20px;
                font-weight: normal;
            }
        }

        /* Medium devices (landscape tablets, 768px and up) */
        @media only screen and (min-width: 768px) {

        }

        /* Large devices (laptops/desktops, 992px and up) */
        @media only screen and (min-width: 992px) {

        }

        /* Extra large devices (large laptops and desktops, 1200px and up) */
        @media only screen and (min-width: 1200px) {

        }


        .carousel-container {
            position: relative;
            max-width: 600px;
            margin: auto;
            overflow: hidden;

            width: 100%;
            aspect-ratio: 1;
        }


        .carousel-slide {
            object-fit: cover;

            width: 100%;
            height: 100%;
            transition: opacity .5s ease-out;
            opacity: 0;

            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
        }

    </style>
    <div class="heros">

        <div class="container">
            <div class="row flex-column-reverse flex-md-row">
                <div class="col-md-7 mt-4 pb-5">
                    <div class="d-flex justify-content-center ">
                        <div class="head">Hire </div>
                        <div class="animation">
                            <span class="mx-2 text-animation mr-2 head gold" data-show>Tailors </span>
                            <span class="mx-2 text-animation mr-2 head gold">Nurses </span>
                            <span class="mx-2 text-animation mr-2 head gold">Hair Stylist </span>
                            <span class="mx-2 text-animation mr-2 head gold">Receptionist </span>
                            <span class="mx-2 text-animation mr-2 head gold">Chefs </span>
                            <span class="mx-2 text-animation mr-2 head gold">Construction Workers </span>
                        </div>

                        <div class="head"> </div>
                    </div>

                    <div class="d-flex justify-content-center mb-4 mb-xs-0">
                        <div class="head text-center"> Near You For Your Business</div>
                    </div>

                    <div class="bottom mb-3 mb-lg-5">
                        <div class="text-center">
                            Access the best and largest pool of skilled workers in Nigeria
                        </div>
                    </div>
                    <div class="buttons d-flex justify-content-center">
                        <a href="{{route('employer.hire')}}" class="btn default-btn text-center mx-4" style="padding-left: 3rem; padding-right: 3rem !important;">Post a Job</a>
                        <a href="{{route('login.log')}}" class="btn default-btn text-center mx-4" style="padding-left: 3rem; padding-right: 3rem !important;">Find A Job</a>
                    </div>

                </div>
                <div class="col-md-5">
                    <div class="carousel-container">
                        <img class="carousel-slide" src="{{ asset("artisans/tailors.png") }}" alt="tailors">
                        <img class="carousel-slide" src="{{ asset("artisans/nurses.png") }}" alt="nurses">
                        <img class="carousel-slide" src="{{ asset("artisans/hairstylist.png") }}" alt="barbers">
                        <img class="carousel-slide" src="{{ asset("artisans/receptionist.png") }}" alt="receptionist">
                        <img class="carousel-slide" src="{{ asset("artisans/chefs.png") }}" alt="receptionist">
                        <img class="carousel-slide" src="{{ asset("artisans/construction.png") }}" alt="receptionist">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Main Banner Area -->
    <div class="section" style="background: #fbfbfb; padding-bottom: 50px">
        <br />
        <div class="heading">
            Jobs by Category
        </div>
        <br />

        <div class="jobs-container">
            <?php  $x = 1;?>
            @foreach($index_cat as $row)
                <a href="{{url('category/job/'.$row['link'])}}"> <div class="job-cat list-cat">
                        <div class="job-cat-img-container">
                            <img alt="Delivery man icon" src="{{asset('assets/category/'.$row['icon'])}}">
                        </div>
                        <div>
                            <div class="job-cat-footer">
                                <p class="job-cat-title">{{$row['name']}}</p>
                            </div>
                        </div>
                    </div>
                </a>

            @endforeach
        </div>
    </div>

    @if(count($hired_artisans) > 0)
        <!-- Start Candidates List Area -->
        <div class="job-list-area pb-10">
            <div class="container">
                <div class="section-title">
                    <h1>Recently Hired Candidates</h1>
                </div>
                <div class="row">
                    @foreach($hired_artisans as $row)
                        <div class="col-lg-6 col-md-6">
                            <div class="featured-candidates-box">
                                <div class="row align-items-center">
                                    <div class="col-lg-8 col-sm-6">
                                        <div class="candidates-box-content">
                                            @include('shared.util.candidate')
                                            <i class="ri-time-line"></i>
{{--                                            @if($row->hired_date)--}}
{{--                                                <i class="ri-time-line"></i> {{ \Carbon\Carbon::parse($row->hired_date)->format('d M, y') }}--}}
{{--                                            @endif--}}

                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="featured-candidates-hire">
                                            <ul class="job-other-info">
                                                <li>Top Rated</li>
                                                <li class="featured">Featured</li>
                                            </ul>
                                            {{--                                    <a href="#" class="default-btn">Hire Me <i class="flaticon-list-1"></i></a>--}}
                                            <a href="{{url('user/'.$row->identity)}}" class="default-btn">View Profile <i class="flaticon-list-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Start Job List Area -->
    <div class="job-list-area pb-100 pt-100">
        <div class="container">
            <div class="section-title">
                <h1>Featured Jobs</h1>
            </div>

            <div class="row">

                @foreach($employers_job as $row)
                    @include('shared.util.jobs')
                @endforeach
            </div>

            <div class="browse-jobs-btn">
                <a href="{{route('index.job.list')}}" class="default-btn">Browse All Jobs <i class="flaticon-list-1"></i></a>
            </div>
        </div>
    </div>


    <!-- Start Candidates List Area -->
    <div class="job-list-area pb-10">
        <div class="container">
            <div class="section-title">
                <h1>Featured Candidates</h1>
            </div>
            <div class="row">

                @foreach($artisan_services as $row)
                    <div class="col-lg-6 col-md-6">
                        <div class="featured-candidates-box">
                            <div class="row align-items-center">
                                <div class="col-lg-8 col-sm-6">
                                    <div class="candidates-box-content">
                                        @include('shared.util.candidate')
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-6">
                                    <div class="featured-candidates-hire">
                                        <ul class="job-other-info">
                                            <li>Top Rated</li>
                                            <li class="featured">Featured</li>
                                        </ul>
                                        {{--                                    <a href="#" class="default-btn">Hire Me <i class="flaticon-list-1"></i></a>--}}
                                        <a href="{{url('user/'.$row->identity)}}" class="default-btn">View Profile <i class="flaticon-list-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="browse-jobs-btn">
                <a href="{{route('index.services.list')}}" class="default-btn">Browse All Candidates <i class="flaticon-list-1"></i></a>
            </div>
        </div>
    </div>



    <div class="testimonial mt-4">
        <div class="section-title mb-4">
            <h2>Testimonials</h2>
        </div>
        <section class="review-slides owl-carousel owl-theme owl-loaded">
            <div class="single-job-seeker-card curl-border odd">
                <div>
                    I’ve been using ArtisanOga since 2021! It's been an amazing experience .
                    Even when issues arise , they step in swiftly to solve it. That's why I love ArtisanOga!
                    My current tailors and Lead Tutor at the fashion academy is from them. I’m grateful.
                </div>
                <div>
                    <div class="mt-4 text-center">
                        68byalake RTW COMPANY
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border odd">
                <div>
                    Got my expectation at the first interview, all the shortlisted candidate were polite and responsive. Your company is very fast and effective. Thanks for smooth service.
                </div>
                <div>
                    <div class="mt-4 text-center">
                        Kandice Apparel Fashion Academy, Abuja
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border even">
                <div>
                    Thank you so much. I really like your platform. I've been assigned 3 tailors and I was able to hire one great tailor. I really appreciate every one of your staff. You guys are doing very well. Your customer service is top notch. thank you very much.
                </div>
                <div>
                    <div class="mt-4 text-center">
                        Oyinda Oduns
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border odd">
                <div>
                    Your service has been very professional and prompt. To think that I got a tailor just a few days after I made my request is satisfying. Keep up the good works and ensure to keep maintaining your standards. Thanks a lot.
                </div>
                <div>
                    <div class="mt-4 text-center text-color">
                        Olan Nigeria, Surulere
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border even">
                <div>
                    Our experience with ArtisanOga is very positive. The staffs we got through their platform are perfect and reliable.  I would recommend ArtisanOga to every growth minded company.

                </div>
                <div>
                    <div class="mt-4 text-center text-color">
                        Jaola Workshop, Ajah
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border odd">
                <div>
                    Do you know how rare it is to apply for a job and get it almost immediately?
                    Keep up the good work ma
                </div>
                <div>
                    <div class="mt-4 text-center text-color">
                        Oyeyemi Wemimo
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border even">
                <div>
                    Before I came across ArtisanOga, everybody else I've tried never worked, but with an open mind, I gave them a try, and I must say that the service has been great.
                    My candid score for ArtisanOga is 8.5 out of 10 because I can never rate anyone more than that.
                </div>
                <div>
                    <div class="mt-4 text-center text-color">
                        DEDE The Brand, Lagos
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border odd" style="max-width: 100% !important;padding-bottom: 125px !important;">
                <div>
                    ArtisanOga more than met my expectations.
                    The candidate I hired is very professional and resumes work on time.
                    Thank you for the top-notch services

                </div>
                <div>
                    <div class="mt-4 text-center">
                        Tag Fashion Studio, Lagos
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border even" style="max-width: 100% !important;padding-bottom: 125px !important;">
                <div>
                    I'm pleased to have encountered your platform. Finding qualified tailors for my business through your platform was a breeze. Thank you
                </div>
                <div>
                    <div class="mt-4 text-center">
                        Enara Patricks
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border odd" style="max-width: 100% !important;padding-bottom: 125px !important;">
                <div>
                    My experience with ArtisanOga has been wonderful. Their customer service is exceptional!
                </div>
                <div>
                    <div class="mt-4 text-center">
                        Laura Threads
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border even" style="max-width: 100% !important;padding-bottom: 125px !important;">
                <div>
                    Victoria has been the best even more than what I bargained. I’m very lucky having someone like her as a staff thank you so much for this gift
                </div>
                <div>
                    <div class="mt-4 text-center">
                        Nxtxutz & Styles
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border odd" style="max-width: 100% !important;padding-bottom: 125px !important;">
                <div>
                    The candidate I got does her work perfectly well. I've been so scared of getting tailors because I felt they may not be able to give me what I want, but you guys did it, I'm really happy.
                </div>
                <div>
                    <div class="mt-4 text-center">
                        VEECUR
                    </div>
                </div>
            </div>
            <div class="single-job-seeker-card curl-border even">
                <div>
                    I eventually employed Theresa Eze as a Tailor in my organization, and she has been performing exceptionally well. Thank you, ArtisanOga, for connecting us with such a talented candidate.
                </div>
                <div>
                    <div class="mt-4 text-center">
                        Faulat Halal Enterprises
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="job-seeker-area pt-100 pb-75">
        <div class="container">
            <div class="section-title">
                <h2>How it works for Job Seekers</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 125px !important;">
                        <div>
                            <div class="d-flex justify-content-center">
                                <img src="{{asset("assets/images/find-work/create.png")}}" alt="">
                            </div>
                            <div>
                                <span>Step 1</span>
                                <h3>Create Your Profile</h3><br />
                                <p>Register for free and create a professional profile that employers and customers love. Your account will be reviewed and approved by the admin.</p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 100px !important;">
                        <div>
                            <div class="d-flex justify-content-center">

                                <img src="{{asset("assets/images/find-work/connection.png")}}" alt="">
                            </div>
                            <div>
                                <span>Step 2</span>
                                <h3>Search and Apply for Jobs</h3><br />
                                <p>Login to your account and start applying for jobs. We will screen you online to make sure you're the right fit before connecting you to the employer for your interview.</p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6">
                    <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 40px !important;">
                        <div>
                            <div class="d-flex justify-content-center">
                                <img src="{{asset("assets/images/find-work/meeting.png")}}" alt="">

                            </div>
                            <div>
                                <span>Step 3</span>
                                <h3>Meet the Employer</h3><br />
                                <p>Attend interview with your prospective employer and check the Assessment section in your account to receive feedback from the employer. You can also chat directly with the employer on the platform.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Start Employersr Area -->
    <div class="job-seeker-area pt-100 pb-75">
        <div class="container">
            <div class="section-title">
                <h2>How it works for Employers</h2>

            </div>

            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div>
                        <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 125px !important;">
                            <div class="d-flex justify-content-center">
                                <img src="{{asset("assets/images/find-workers/new-window.png")}}" alt="">

                            </div>
                            <div>
                                <span>Step 1</span>
                                <h3>Create your free employer dashboard</h3><br />
                                <p>All you need is your email address to create your dashboard and start posting your jobs.</p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-lg-4 col-md-6">
                    <div>
                        <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 100px !important;">
                            <div class="d-flex justify-content-center">
                                <img src="{{asset("assets/images/find-workers/paper-plane.png")}}" alt="">
                            </div>
                            <div>
                                <span>Step 2</span>
                                <h3>Post Your Job</h3><br><br><br>
                                <p>Post jobs from your dashboard. Our team will review your job post, approve it and you're ready to go.</p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6">
                    <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 40px !important;">
                        <div>
                            <div class="d-flex justify-content-center">
                                <img src="{{asset("assets/images/find-workers/search.png")}}" alt="">

                            </div>
                            <div>
                                <span>Step 3</span>
                                <h3>Receive screened candidates</h3><br>
                                <p>Our experienced recruiters will screen applicants and shortlist top 3 candidates for your interview. Schedule interviews with them and select the best candidate. Remember to submit your feedback in the Assesment section of the candidates' profiles to better their chances in their next job hunts.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start Play Video Area -->
    <div class="play-video-area pb-100">
        <div class="container">
            <div class="play-video-inner-box-image">
                <img src="{{asset('Hiring-Blue-Collar-Workers_thumb2x.png')}}" alt="image">

                <div class="video-content">
                    <div class="play-btn">
                        <a href="https://www.youtube.com/watch?v=TqSV9mxXC7E" class="video-btn popup-youtube">
                            <i class="flaticon-play-button-arrowhead"></i>
                        </a>
                    </div>
                    <h3>Watch Video to Learn How to Use ArtisanOga in 2 Minutes</h3>

                    <div class="layer-shape">
                        <img src="{{asset('assets/images/play-video/layer.png')}}" alt="image">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Play Video Area -->


    <!-- Start Job Seeker Area -->
    {{--<div class="job-seeker-area pt-100 pb-75">--}}
    {{--    <div class="container">--}}
    {{--        <div class="section-title">--}}
    {{--            <h2>How It Works for Job-Seekers</h2>--}}
    {{--            <p>ArtisanOga is a perfect place for all the Blue Collar candidates and more, to get a job for FREE according to their profile and preferred location.</p>--}}
    {{--        </div>--}}

    {{--        <div class="row justify-content-center">--}}
    {{--            <div class="col-lg-4 col-md-6">--}}
    {{--                <div class="single-job-seeker-card">--}}
    {{--                    <div class="seeker-image">--}}
    {{--                        <img src="{{asset('assets/images/job-seeker/seeker-1.png')}}" alt="image">--}}
    {{--                    </div>--}}
    {{--                    <h3>Create Account</h3>--}}

    {{--                    <div class="step">Step 1</div>--}}
    {{--                </div>--}}

    {{--                <div class="seeker-arrow-icon">--}}
    {{--                    <img src="{{asset('assets/images/job-seeker/layer-1.png')}}" alt="image">--}}
    {{--                </div>--}}
    {{--            </div>--}}

    {{--            <div class="col-lg-4 col-md-6">--}}
    {{--                <div class="single-job-seeker-card">--}}
    {{--                    <div class="seeker-image">--}}
    {{--                        <img src="{{asset('assets/images/job-seeker/seeker-2.png')}}" alt="image">--}}
    {{--                    </div>--}}
    {{--                    <h3>Submit Resume</h3>--}}

    {{--                    <div class="step">Step 2</div>--}}
    {{--                </div>--}}

    {{--                <div class="seeker-arrow-icon">--}}
    {{--                    <img src="{{asset('assets/images/job-seeker/layer-2.png')}}" alt="image">--}}
    {{--                </div>--}}
    {{--            </div>--}}

    {{--            <div class="col-lg-4 col-md-6">--}}
    {{--                <div class="single-job-seeker-card">--}}
    {{--                    <div class="seeker-image">--}}
    {{--                        <img src="{{asset('assets/images/job-seeker/seeker-3.png')}}" alt="image">--}}
    {{--                    </div>--}}
    {{--                    <h3>Apply for Jobs</h3>--}}

    {{--                    <div class="step">Step 3</div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    {{--</div>--}}
    <!-- End Job Seeker Area -->



    <!-- Start About Area -->
    <div class="about-area ptb-100">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="about-imag" data-aos="fade-right" data-aos-delay="50" data-aos-duration="500">
                        <img src="{{asset('homepage_banner7.jpg')}}" alt="image">
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="about-content" data-aos="fade-left" data-aos-delay="70" data-aos-duration="700">
                        <h3>What is ArtisanOga?</h3>
                        <p>ArtisanOga is an online recruitment platform for skilled workers in Nigeria. ArtisanOga welcomes all skilled workers, from tailors to plumbers and IT professionals. We help skilled workers monetize their skills by facilitating access to decent jobs that improve their livelihood.</p>
                        <p>We aim to connect 25 million skilled workers in Africa, particularly women and young people, to decent jobs by 2030.</p>

                        <div class="row">
                            <div class="col-lg-6 col-sm-6 col-md-6 col-6">
                                <div class="about-fun-fact">
                                    <h4>

                                        <span class="odometer" data-count="{{ \App\Models\User::where("role", "Employer")->count() }}">000</span>
                                        <span class="sign-icon">+</span>
                                    </h4>
                                    <p>Clients Served</p>
                                </div>
                            </div>

                            <div class="col-lg-6 col-sm-6 col-md-6 col-6">
                                <div class="about-fun-fact">
                                    <h4>
                                        <span class="odometer" data-count="{{ \App\Models\EmployerJobs::count() }}">00</span>
                                        <span class="sign-icon">+</span>
                                    </h4>
                                    <p>Active Jobs</p>
                                </div>
                            </div>
                        </div>

                        <div class="about-btn">
                            <a href="https://artisanoga.com/about" class="default-btn">More About Us <i class="flaticon-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- End Job List Area -->


    <!-- Start Featured Candidates Area -->
    {{--<div class="featured-candidates-area pb-100">--}}
    {{--    <div class="container">--}}
    {{--        <div class="row align-items-center">--}}
    {{--            <div class="col-lg-6 col-md-12">--}}
    {{--                <div class="featured-candidates-image">--}}
    {{--                    <div class="row align-items-center">--}}
    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-right" data-aos-delay="50" data-aos-duration="500">--}}
    {{--                                <img src="{{asset('assets/images/featured-candidates/candidates-1.jpg')}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}

    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-down" data-aos-delay="70" data-aos-duration="700">--}}
    {{--                                <img src="{{asset('assets/images/featured-candidates/candidates-2.jpg')}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}

    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-left" data-aos-delay="90" data-aos-duration="900">--}}
    {{--                                <img src="{{asset('assets/images/featured-candidates/candidates-3.jpg')}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}

    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-right" data-aos-delay="70" data-aos-duration="700">--}}
    {{--                                <img src="{{asset('assets/images/featured-candidates/candidates-4.jpg')}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}

    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-up" data-aos-delay="80" data-aos-duration="800">--}}
    {{--                                <img src="{{asset('assets/images/featured-candidates/candidates-5.jpg')}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}

    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-left" data-aos-delay="90" data-aos-duration="900">--}}
    {{--                                <img src="{{asset('assets/images/featured-candidates/candidates-6.jpg')}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}

    {{--            <div class="col-lg-6 col-md-12">--}}
    {{--                <div class="featured-candidates-item">--}}
    {{--                    <div class="featured-candidates-content">--}}
    {{--                        <h3>Featured Candidates</h3>--}}
    {{--                        <p></p>--}}
    {{--                    </div>--}}


    {{--                    @foreach($artisan_services as $row)--}}

    {{--                    <div class="featured-candidates-box">--}}
    {{--                        <div class="row align-items-center">--}}
    {{--                            <div class="col-lg-8 col-sm-6">--}}
    {{--                                <div class="candidates-box-content">--}}
    {{--                                @include('shared.util.candidate')--}}
    {{--                                </div>--}}
    {{--                            </div>--}}

    {{--                            <div class="col-lg-4 col-sm-6">--}}
    {{--                                <div class="featured-candidates-hire">--}}
    {{--                                    <ul class="job-other-info">--}}
    {{--                                        <li>Top Rated</li>--}}
    {{--                                        <li class="featured">Featured</li>--}}
    {{--                                    </ul>--}}
    {{--                                    <a href="#" class="default-btn">Hire Me <i class="flaticon-list-1"></i></a>--}}
    {{--                                    <a href="{{url('user/'.$row->identity)}}" class="default-btn">READ MORE <i class="flaticon-list-1"></i></a>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                    @endforeach--}}

    {{--                    <div class="featured-candidates-btn">--}}
    {{--                        <a href="{{route('index.services.list')}}">View All Candidates <i class="flaticon-right-arrow"></i></a>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}

    {{--    <div class="featured-candidates-shape">--}}
    {{--        <img src="{{asset('assets/images/featured-candidates/shape-1.png')}}" alt="image">--}}
    {{--    </div>--}}
    {{--</div>--}}
    <!-- End Featured Candidates Area -->

    <!-- Start Mobile App Area -->
    {{--<div class="mobile-app-area">--}}
    {{--    <div class="container-fluid">--}}
    {{--        <div class="row align-items-center">--}}
    {{--            <div class="col-lg-6 col-md-12">--}}
    {{--                <div class="mobile-app-image left-image">--}}
    {{--                    <div class="row justify-content-center">--}}
    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-right" data-aos-delay="50" data-aos-duration="500">--}}
    {{--                                <img src="{{asset("assets/images/mobile-app/app-1.png")}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}

    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-down" data-aos-delay="70" data-aos-duration="700">--}}
    {{--                                <img src="{{asset('assets/images/mobile-app/app-2.png')}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}

    {{--                        <div class="col-lg-4 col-sm-4 col-md-4 col-4">--}}
    {{--                            <div class="image" data-aos="fade-left" data-aos-delay="90" data-aos-duration="900">--}}
    {{--                                <img src="{{asset('assets/images/mobile-app/app-3.png')}}" alt="image">--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}

    {{--            <div class="col-lg-6 col-md-12">--}}
    {{--                <div class="mobile-app-content left-content">--}}
    {{--                    <h3>Download Our Mobile Apps To Stay Up To Date</h3>--}}
    {{--                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>--}}

    {{--                    <ul class="mobile-app-btn-list">--}}
    {{--                        <li><a href="#" class="playstote-btn">Download From Playstore <i class="ri-google-play-line"></i></a></li>--}}
    {{--                        <li><a href="#" class="applestore-btn">Download From Applestore <i class="ri-app-store-line"></i></a></li>--}}
    {{--                    </ul>--}}

    {{--                    <div class="layer-shape">--}}
    {{--                        <img src="{{asset('assets/images/mobile-app/layer.png')}}" alt="image">--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}

    {{--    <div class="mobile-app-shape-2">--}}
    {{--        <img src="{{asset('assets/images/mobile-app/shape.png')}}" alt="image">--}}
    {{--    </div>--}}
    {{--</div>--}}
    <!-- End Mobile App Area -->


    <script>

        window.addEventListener("DOMContentLoaded", function(e) {

            // Original JavaScript code by Chirp Internet: www.chirpinternet.eu
            // Please acknowledge use of this code by including this header.

            var platform = document.getElementById("platform");
            var fadeComplete = function(e) { platform.appendChild(arr[0]); };
            var arr = platform.getElementsByTagName("a");
            for(var i=0; i < arr.length; i++) {
                arr[i].addEventListener("animationend", fadeComplete, false);
            }

        }, false);


        setInterval(function () {
            const show = document.querySelector('.text-animation[data-show]')
            const next = show.nextElementSibling || document.querySelector('.text-animation:first-child')
            const up = document.querySelector('.text-animation[data-up]')
            if (up) {
                up.removeAttribute('data-up')
            }

            show.removeAttribute('data-show')
            show.setAttribute('data-up', '')

            next.setAttribute('data-show', '')
        }, 2000)

        // JavaScript for the fade carousel
        const slides = document.querySelectorAll('.carousel-slide');
        let currentSlide = 0;

        // Show the first slide initially
        slides[currentSlide].style.opacity = '1';

        function nextSlide() {
            slides[currentSlide].style.opacity = '0';
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].style.opacity = '1';
        }

        // Automatically switch slides every 3 seconds
        setInterval(nextSlide, 2000);
    </script>
    <!-- End About Area -->
@endsection
