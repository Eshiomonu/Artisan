@extends('home.layouts.content')
@section("title","Create a Free Account to Post Jobs and Manage Your Applicants.")
@section("description", "Find the right applicants for your jobs within 3 working days. Hire with ease for any position in your organization.")
@section("canonical", "https://artisanoga.com/staffing/solutions/employer")
@section('keywords', "")
@section('content')
    <!-- Start Page Banner Area -->
    <style>
        #business_name{
            display: none;
        }
    </style>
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
    <div class="about-area pt-4 center multi-stage-form post-a-new-job-box">
        <div class="container col-lg-8">
            @if(session('error'))
                <div class="notification-alert-danger alert alert-danger alert-dismissible fade show" role="alert">
                    {{session('error')}}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            @endif
            @if($errors->any())
                {!! implode('', $errors->all('<div class="alert alert-danger">:message</div>')) !!}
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
                <h3>Create an account and Start recruiting candidates.</h3>

                <form method="post" action="{{ route('agents.sign-up.save')}}" enctype="multipart/form-data"
                      style="color:#000000;">
                    {{ csrf_field() }}

                    <div class="d-flex justify-center">
                        <img src="{{ asset("assets/images/user.png") }}" class="picture" alt="" id="blah">
                    </div>
                    <div class="d-flex justify-center ml-4">
                        <div>
                            <div id="passport-alert" class="alert alert-info hide-passport-alert">
                                File size greater than 2mb. Please reduce the size of image
                            </div>
                            <div>
                                <label for="imgInp" class="btn file-box" >Add Profile Picture</label>
                                <input id="imgInp"  name="passport" class=" default-btn"  style="visibility:hidden;" type="file">
                            </div>

                        </div>
                    </div>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Full Name">
                        @if ($errors->has('full_name'))
                            <div class="alert alert-info">
                                <strong>{{ $errors->first('full_name') }}</strong>
                            </div>
                        @endif
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Email">
                                @if ($errors->has('email'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="number" name="phone" class="form-control" placeholder="Phone">
                                @if ($errors->has('phone'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" placeholder="Enter Password" class="form-control" required="true">
                                @if ($errors->has('password'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-lg-6 form-margin">
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" name="password_confirmation" placeholder="Retype Password" required="true" class="form-control">
                                @if ($errors->has('password_confirmation'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 form-margin">
                            <div class="form-group">
                                <label>Type of Partnership</label>
                                <select name="partnership" id="partnership" class="form-select">
                                    <option value="Field Recruiter">Field Recruiter</option>
                                    <option value="RC Referral">RC Referral</option>
                                    <option value="Fashion Institute">Training Institute</option>
                                    <option value="Recruitment Agency">Recruitment Agency</option>
                                </select>
                                @if ($errors->has('business_name'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('partnership') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 form-margin" id="business_name">
                            <div class="form-group">
                                <label>Business Name</label>
                                <input type="text" name="business_name" placeholder="Business Name" class="form-control">
                                @if ($errors->has('business_name'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('business_name') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 form-margin">
                            <div class="form-group">
                                <label>Upload ID Card (National ID/Voter's Card/Driver's License)</label>
                                <input type="file" name="identification"  required="true" class="form-control">
                            </div>
                        </div>
                        <div class="job-details-btn-box">
                            <button type="submit" class="default-btn">Sign Up<i class="flaticon-list-1"></i></button>
                        </div>

                        <div>
                            <br />
                            <a href="{{route('login.log')}}" style="color: orange;">Already Registered ? Log In Now </a>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script src="{{asset('assets/js/uploadPicture.js')}}"></script>
    <script>
        document.getElementById("partnership").addEventListener("change", function() {
            var selectedValue = this.value;
            var displayDiv = document.getElementById("business_name");

            if (selectedValue === "Fashion Institute" || selectedValue === "Recruitment Agency") {
                displayDiv.style.display = "block";  // Show the div
            } else {
                displayDiv.style.display = "none";   // Hide the div
            }
        });
    </script>
@endsection
