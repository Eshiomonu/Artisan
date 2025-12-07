@extends('home.layouts.content')
@section("title","Find the best jobs in your area")
@section('content')

    <style>
        .find-work-page-banner-area{
            background-image:url({{url('artisans/findworks.jpg')}});

        }

    </style>
    <div class="find-work-page-banner-area item-bg-three">
      <div class="container">
            <h3>Working made <br /> easy</h3>
      </div>
    </div>


    <!-- End Page Banner Area -->


    <div class="job-seeker-area pt-100 pb-75" style="background-color: #F5F5F5;">
        <div class="container">
            <div class="col-lg-12 col-md-12">
                <div class="mobile-app-content left-content">
                    <h4>HOW CAN WE HELP?</h4>

                    <ul class="mobile-app-btn-list">
                        <li><a href="{{route('index.register.artisan')}}" class="applestore-btn">Create Account <i class="ri-app-store-line"></i></a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div>

        <div class="container">
            <div class="d-flex justify-content-center">
                <div class="main-banner-content-with-search">
                    <form method="post" action="{{ route('search.now') }}" class="banner-search-form">
                        {{ csrf_field() }}
                        <div class="row justify-content-center">
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <label><i class="flaticon-edit"></i></label>
                                    <input class="form-control" type="text" placeholder="Keywords" name="keyword">
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <label><i class="flaticon-placeholder"></i></label>
                                    <select class="selectize-filter" name="city">
                                        <option value="">Select Location</option>
                                        @foreach($state_area as $row)
                                            <option value="{{$row->name}}">{{$row->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <label><i class="flaticon-list"></i></label>
                                    <select class="selectize-filter" name="job_category">
                                        <option value="">Select Category</option>
                                        @foreach($category as $row)
                                            <option value="{{$row->title}}">{{$row->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <button type="submit" class="search-btn">SEARCH <i class="ri-search-line"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- Start Job Seeker Area -->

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
                                <p>Fill our online form for free and automatically create a professional profile that employers love.</p>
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
                                <h3>Start Connecting with Opportunities</h3><br />
                                <p>Apply for jobs on our websites. We will call you on phone to screen you. If you wow us on phone, you will be invited to our office for an orientation so you can be better prepared for interview with the employer.</p>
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
                                <h3>Meet With Your Prospective Employer</h3><br />
                                <p>Now you are set to be sheduled for your interview with prospective employers.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
