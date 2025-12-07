@extends('home.layouts.content')
@section("title","Staffing solutions")
@section('content')
    <style>

        #banner{
            position: relative;
        }
        #banner .banners-btn{
            position: absolute;
            bottom: 0;
            margin-bottom: 3rem;
            margin-left: 10rem;
        }
        #work-abroad-foot img{
            width: 7rem;
        }
        @media only screen and (max-width: 768px) {

            #banner .banners-btn{
                margin-left: 0rem !important;
            }
        }
    </style>
    <div class="passage" style="background-color: #F5F5F5;">
        <div id="banner" class="d-none d-lg-block ">
            <img src="{{ url("assets/images/passage/passage-bg.png") }}" alt="" class="mb-5">
            <div class="d-flex gap-2 banners-btn flex-sm-row flex-column">
                <a target="_blank" href="{{ url("https://app.passage.com?ref=artisanoga") }}" style="width: 100%" class="default-btn">Get Started</a>
            </div>
        </div>

        <div class="text-center pt-3 d-block d-md-none">
            Got a Skill? <br />
            Access life-changing opportunities in <br />
            Canada with funding for your relocation. <br />
            <div class=" my-4">
{{--            <div class="d-flex gap-2 banners-btn my-4 justify-content-center show">--}}
                <a target="_blank" href="{{ url("https://app.passage.com?ref=artisanoga") }}" style="width: 100%" class="default-btn">Get Started</a>
            </div>
        </div>
        <div class="container">
            <div class="col-12 offset-md-2 col-md-8 offset-lg-2 col-lg-8">
               <h4>Relocate to Canada</h4>
                <div class="mt-4">
                    We have partnered with <a href="{{ url("https://app.passage.com?ref=artisanoga") }}" style="font-weight: bold">Passage</a> , a Canadian company that matches top international talent with labour shortages in Canada and helps fund their journey. This ensures graduates secure well-paid, relevant jobs and benefits.
                </div>

                <div class="mt-4">
                    Opportunities are available for people with Trades Skills, Healthcare and STEM (Science, Technology, Engineering, and Mathematics) such as Coding/Programming, Data Analysis, Robotics, etc.
                </div>

                <div class="mt-4" id="work-abroad-foot">
                    <div class="row">
                        <div class="col-md-4 my-0">
                            <div class="d-flex justify-content-center mt-3 mb-2">
                                <img src="{{ url("assets/images/passage/dollar_hand.jpg") }}" alt="">
                            </div>
                            <div class="text-center">
                                Access loan for tuition and living expenses
                            </div>
                        </div>
                        <div class="col-md-4 my-0">
                            <div class="d-flex justify-content-center mt-3 mb-2">
                                <img src="{{ url("assets/images/passage/hand.jpg") }}" alt="">
                            </div>
                            <div class="text-center">
                                Easy repayment plans
                            </div>
                        </div>
                        <div class="col-md-4 my-0">
                            <div class="d-flex justify-content-center mt-3 mb-2">
                                <img src="{{ url("assets/images/passage/collateral.jpg") }}" alt="">
                            </div>
                            <div class="text-center">
                                No collaterals required
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        <a href="{{ url("https://app.passage.com?ref=victor-jibrin") }}" class="default-btn">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
