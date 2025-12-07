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
                <h3>Create an account and Start recruiting candidates.</h3>

                <form method="post" action="{{ route('index.staffing.employer.step-two')}}" enctype="multipart/form-data"
                      style="color:#000000;">
                    {{ csrf_field() }}

                    <div class="d-flex justify-center">
                        <img src="{{ asset("assets/images/user.png") }}"class="picture" alt="" id="blah">
                    </div>
                    <div class="d-flex justify-center ml-4">
                        <div>
                            <div class="upload-btn">
                                <label for="imgInp" class="btn file-box" >Upload Logo</label>
                                <input id="imgInp"  name="logo" class=" default-btn"  style="visibility:hidden;" type="file">
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <strong>{{ $errors->first('logo') }}</strong>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="E.g; someone@example.com">
                        @if ($errors->has('email'))
                            <div class="alert alert-info">
                                <strong>{{ $errors->first('email') }}</strong>
                            </div>
                        @endif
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

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="number" name="phone" class="form-control" placeholder="E.g; 90 000 000 000"
                                   required>
                            @if ($errors->has('phone'))
                                <div class="alert alert-info">
                                    <strong>{{ $errors->first('phone') }}</strong>
                                </div>
                            @endif
                        </div>
                    <br>
                        <div class="g-recaptcha mt-4 mb-3" data-sitekey={{config('services.recaptcha.key')}}></div>

                    <div class="job-details-btn-box">
                        <button type="submit" class="default-btn">Next >> <i class="flaticon-list-1"></i></button>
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
    <!-- End About Area -->
    <script>
        /*------------------- View and check size of Image before Upload --------------------------*/

        imgInp.onchange = evt => {
            const [file] = imgInp.files
            if (file) {
                blah.src = URL.createObjectURL(file)
            }
        }
    </script>
@endsection
