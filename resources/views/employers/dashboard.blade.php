
@extends('shared.layouts.users')
@section('content')
    <style>
        a{
            display: block;
        }
    </style>
    @include("shared.components.package")
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>welcome, {{Auth::user()->firstname}}</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('user.home')}}">Home</a></li>
            <li class="item">Dashboard</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Dashboard Fun Fact Area -->
    <div class="dashboard-fun-fact-area">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <a href="{{route("employer.job")}}">
                    <div class="stats-fun-fact-box">
                        <div class="icon-box">
                            <i class="ri-briefcase-line"></i>
                        </div>
                        <span class="sub-title"> My Job Posts</span>
                        <h3>{{\App\Models\EmployerJobs::where("user_id", \Illuminate\Support\Facades\Auth::user()->id)->count()}}</h3>
                    </div>
                </a>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-6">
                <a href="{{route("employer.requests")}}">
                    <div class="stats-fun-fact-box">
                        <div class="icon-box">
                            <i class="ri-file-list-line"></i>
                        </div>
                        <span class="sub-title">My Screened Candidates</span>
                        <h3>{{\App\Models\JobMerging::where("employer_id", \Illuminate\Support\Facades\Auth::user()->id)->where("approved", 1)->count()}}</h3>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <a href="{{route("employer.message")}}">
                    <div class="stats-fun-fact-box">
                        <div class="icon-box">
                            <i class="ri-chat-2-line"></i>
                        </div>
                        <span class="sub-title">Messages</span>
                        <h3>{{$messages}}</h3>
                    </div>
                </a>
            </div>

        </div>
    </div>
    <!-- End Dashboard Fun Fact Area -->

@endsection
