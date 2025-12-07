
@extends('shared.layouts.users')
@section('content')
    <style>
        a{
            width: 100%;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>welcome, {{Auth::user()->firstname}}</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('user.home')}}">Home</a></li>
            <li class="item">Dashboard</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Notification Alert Area -->
    {{--    <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">--}}
    {{--        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.--}}
    {{--        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">--}}
    {{--            <span aria-hidden="true">&times;</span>--}}
    {{--        </button>--}}
    {{--    </div>--}}
    <!-- End Notification Alert Area -->

    <!-- Start Dashboard Fun Fact Area -->
    <div class="dashboard-fun-fact-area">
        <div class="row">

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="stats-fun-fact-box">
                    <div class="icon-box">
                        <i class="ri-file-list-line"></i>
                    </div>
                    <span class="sub-title">Availability</span>
                    <h3 style="font-size: 14px !important;">{{Auth::user()->availability}}</h3>
                    <a href="{{route('user.profile')}}"> Edit</a>
                    <br />
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <a href="{{route("user.job")}}">
                    <div class="stats-fun-fact-box">
                        <div class="icon-box">
                            <i class="ri-briefcase-line"></i>
                        </div>
                        <span class="sub-title"> My Jobs</span>
                       <h3>{{$jobs}}</h3>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <a href="{{route("index.job.list")}}">
                    <div class="stats-fun-fact-box">
                        <div class="icon-box">
                            <i class="ri-briefcase-line"></i>
                        </div>
                        <span class="sub-title"> Search for Jobs</span>
                       <h3>All Jobs</h3>
                    </div>
                </a>
            </div>

{{--            <div class="col-lg-3 col-md-6 col-sm-6">--}}
{{--                <div class="stats-fun-fact-box">--}}
{{--                    <div class="icon-box">--}}
{{--                        <i class="ri-file-list-line"></i>--}}
{{--                    </div>--}}
{{--                    <span class="sub-title">Services</span>--}}
{{--                    <h3>{{$service}}</h3>--}}
{{--                </div>--}}
{{--            </div>--}}

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="stats-fun-fact-box">
                    <div class="icon-box">
                        <i class="ri-chat-2-line"></i>
                    </div>
                    <span class="sub-title">Messages</span>
                    <h3>{{$messages}}</h3>
                </div>
            </div>

        </div>
    </div>


    <!-- End Dashboard Fun Fact Area -->

@endsection
