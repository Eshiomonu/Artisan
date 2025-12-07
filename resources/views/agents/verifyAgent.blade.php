@extends('home.layouts.content')
@section("title","Create a Free Account to Post Jobs and Manage Your Applicants.")
@section("description", "Find the right applicants for your jobs within 3 working days. Hire with ease for any position in your organization.")
@section("canonical", "https://artisanoga.com/staffing/solutions/employer")
@section('keywords', "")
@section('content')
    <!-- Start Page Banner Area -->

    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>Hiring made fast and easy</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page Banner Area -->

    <!-- Start About Area -->
    <div class="about-area pt-100 center post-a-new-job-box">
        <div class="container col-lg-8">
            @if(session('error'))
                <div class="notification-alert-danger alert alert-danger alert-dismissible fade show" role="alert">
                    {{session('error')}}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            @endif

            @if(session('response'))

                <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                    {{session('response')}}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            @endif
            <div class="post-a-new-job-box employer">
                <h3>Verify Your Email. A verification code has been sent to your email</h3>

                <form method="post" action="{{ route('agents.verify.save')}}">
                    {{ csrf_field() }}

                    <div class="form-group">
                        <label>Enter Verification Code</label>
                        <input type="text" name="code" class="form-control" placeholder="Code">
                        @if ($errors->has('code'))
                            <div class="alert alert-info">
                                <strong>{{ $errors->first('code') }}</strong>
                            </div>
                        @endif
                    </div>
                    <div class="">
                        <button  type="submit" class="default-btn" id="next1">Verify</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
