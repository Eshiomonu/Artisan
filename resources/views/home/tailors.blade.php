
@extends('home.layouts.content')
@section('content')
    <!-- Start Page Banner Area -->
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>Tailors Hiring Services</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Banner Area -->




    <!-- Start About Area -->
    <div class="about-area pt-100">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="about-image" data-aos="fade-right" data-aos-delay="50" data-aos-duration="500">
                        <img src="{{asset('artisans/6.png')}}" alt="image">
                    </div>
                </div>

                <div class="job-seeker-area pt-100 pb-75">
        <div class="container">
            <div class="section-title">
                <h2>How we make it easy to hire reliable tailors and fashion designers</h2>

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
                                <h3>Request Online.</h3><br />
                                <p>Create a free employer account on our website. Fill out the details of the candidates you need and submit your request.</p>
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
                                <h3>Job Matching</h3><br />
                                <p>We query our vetted candidates and match you with at least 3 whose skills match what you are searching for.</p>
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
                                <h3>Select Your Best Candidates</h3><br />
                                <p>You review the profiles of the candidates, select and interview your top candidates.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End About Area -->


   


@endsection
