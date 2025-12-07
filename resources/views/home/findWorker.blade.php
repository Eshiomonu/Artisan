@extends('home.layouts.content')
@section("title","find workers")
@section('content')
    <style>
        .find-work-page-banner-area{
            background: linear-gradient( rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.85) ), url({{url('artisans/recruitment.jpg')}});
            background-position:center top;
        }

    </style>
    <!--
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>Blue Collar Staffing Solutions </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
-->

    <!-- End Page Banner Area -->


    <div class="find-work-page-banner-area"  style="background-color: #F5F5F5;">
        <div class="container">
            <h3 class="text-white">Hire the Right Candidates For Your Business Nationwide!</h3>
        </div>
    </div>


    <!-- End Page Banner Area -->


    <div class="job-seeker-area pt-100 pb-75" style="background-color: #F5F5F5;">
        <div class="container">
            <div class="col-lg-12 col-md-12">
                <div class="mobile-app-content left-content">
                <h4>You're one step closer to getting candidates</h4>
                    <ul class="mobile-app-btn-list">
                        <li><a href="{{route('index.staffing.employer')}}" class="playstote-btn">Get Started<i class="ri-google-play-line"></i></a>
                        </li><br />
                   <!--      <li>Or do you need a job? <a href="{{route('index.register.artisan')}}" class=""> <spa class="me-1"> Click here</spa></a></li>-->
                    </ul>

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
                                <h3>Create your free employer dashboard.</h3><br />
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
                                <h3>Post Your Job</h3><br />
                                <p>From your dashboard, fill the job post form by adding a job title, job description, requirements, and proposed salary/wages. Our team will review your job post, approve it and you're ready to go.</p>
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
                                <h3>Start Receiving screened candidates for your interview.</h3><br />
                                <p>Within 3 workinf days, our experienced recruiters will screen candidates in our pool and assign up to 3 top candidates for each position to your dashboard. Invite candidates for your interview and hire the best.</p>
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
            <div class="job-seeker-area pt-100 pb-75" style="background-color: #FFFFF;">
        <div class="container">
            <div class="col-lg-12 col-md-12">
                <div class="mobile-app-content left-content">
                
                    <ul class="mobile-app-btn-list">
                        <li><a href="{{route('index.staffing.employer')}}" class="playstote-btn">Get Started<i class="ri-google-play-line"></i></a>
                        </li><br />
                        <li>Or do you need a job? <a href="{{route('index.register.artisan')}}" class=""> <spa class="me-1"><u> Click here<u/></spa></a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
    </div>
    
    <!-- End Employers Area -->


    <!-- Start Job Seeker Area -->

{{--    <div class="job-seeker-area pt-100 pb-75">--}}
{{--        <div class="container">--}}
{{--            <div class="section-title">--}}
{{--                <h2>How it works for Job Seekers</h2>--}}

{{--            </div>--}}

{{--            <div class="row justify-content-center">--}}

{{--                <div class="col-lg-4 col-md-6">--}}
{{--                    <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 125px !important;">--}}
{{--                        <span>Step 1</span>--}}
{{--                        <h3>Create Your Profile</h3><br />--}}
{{--                        <p>Fill our online form for free and automatically create a professional profile that employers love.</p>--}}
{{--                    </div>--}}

{{--                </div>--}}

{{--                <div class="col-lg-4 col-md-6">--}}
{{--                    <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 100px !important;">--}}
{{--                        <span>Step 2</span>--}}
{{--                        <h3>Start Connecting with Opportunities</h3><br />--}}
{{--                        <p>Apply for jobs on our websites. We will call you on phone to screen you. If you wow us on phone, you will be invited to our office for an orientation so you can be better prepared for interview with the employer.</p>--}}
{{--                    </div>--}}
{{--                </div>--}}


{{--                <div class="col-lg-4 col-md-6">--}}
{{--                    <div class="single-job-seeker-card" style="max-width: 100% !important;padding-bottom: 40px !important;">--}}
{{--                        <span>Step 3</span>--}}
{{--                        <h3>Meet With Your Prospective Employer</h3><br />--}}
{{--                        <p>Now you are set to be sheduled for your interview with prospective employers.</p>--}}

{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <!--
<div class="job-seeker-area pt-100 pb-75">
    <div class="container">
        <div class="section-title">
            <h2>How it works for Job Seekers</h2>

        </div>

        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="single-job-seeker-card">
                    <div class="seeker-image">
                        <img src="{{asset('assets/images/job-seeker/seeker-1.png')}}" alt="image" style="width: 40%">
                    </div>
                    <h3>Fill our online form for free and automatically create a CV that employers love.</h3>

                    <div class="step">Step 1</div>
                </div>

                <div class="seeker-arrow-icon">
                    <img src="{{asset('assets/images/job-seeker/layer-1.png')}}" alt="image">
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="single-job-seeker-card">
                    <div class="seeker-image">
                        <img src="{{asset('assets/images/job-seeker/seeker-2.png')}}" alt="image"style="width: 40%">
                    </div>
                    <h3>We will call you on phone for first interview. If you wow us on phone, you will be invited to our office for the second interview.</h3>

                    <div class="step">Step 2</div>
                </div>

                <div class="seeker-arrow-icon">
                    <img src="{{asset('assets/images/job-seeker/layer-2.png')}}" alt="image">
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="single-job-seeker-card">
                    <div class="seeker-image">
                        <img src="{{asset('assets/images/job-seeker/seeker-3.png')}}" alt="image" style="width: 40%">
                    </div>
                    <h3>We will shedule you for your final interview with prospective employers.</h3>

                    <div class="step">Step 3</div>
                </div>
            </div>
        </div>
    </div>
</div>
 -->

    <!-- End Job Seeker Area -->

{{--    <div class="section-title">--}}
{{--        <h2>WHY CHOOSE US?</h2>--}}
{{--        <!-- <p>We extend to our clients a free replacement guarantee on all candidates who are successfully hired through our platform should a hired candidate leaves his/her employment for any reason in the first 3 months. ArtisanOga will conduct a new search to replace the candidate at no extra cost.</p> -->--}}

{{--        <ul style="text-align:left;">--}}
{{--            <li>Fastest and most efficient way to fill vacancies in your organisation.</li>--}}
{{--            <li>Thorough pre-screening of candidates to ensure you hire only the best.</li>--}}
{{--            <li>Free replacement of any hired candidate who leaves your organization within 3 - 12 months.</li>--}}
{{--            <li>Up to 40% discounts for bulk requests.</li>--}}
{{--            <li>Free employment letter writing.</li>--}}
{{--        </ul>--}}

{{--    </div>--}}


{{--    <div class="section-title">--}}
{{--        <h2>AWARDS</h2>--}}
{{--        <p class="mbr-text mbr-fonts-style display-7">--}}
{{--            ArtisanOga is a winner of the prestigious MEA Markets Awards as the Best Blue-collar Recruitment Platform in Nigeria. <br>--}}
{{--            <a class="readmore" href="https://www.mea-markets.com/winners/artisan-oga-ltd/">--}}
{{--                Read more--}}
{{--            </a></p>--}}

{{--    </div>--}}
@endsection
