@extends('home.layouts.content')
@section("title","Employer Login")
@section('content')
    <!-- Start Page Banner Area -->
    <style>
        h3{
            color: white;
        }
    </style>
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h3>Have an account already? Enter your details.</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Banner Area -->

    <!-- Start Profile Authentication Area -->
    <div class="profile-authentication-area ptb-100">
        <div class="container">
            <div class="profile-authentication-tabs">
                <br />
                <div class="authentication-tabs-list">
                    <h2>Login</h2>
                </div>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="login" role="tabpanel">
                        <div class="eeza-authentication-form">
                            <form action="{{ route('login.in.user') }}" method="post" class="login">
                                {{ csrf_field() }}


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


                                <div class="form-group">
                                    <input name="options" class="form-control" placeholder="Email or Phone" required="" type="text">
                                </div>

                                <div class="form-group">
                                    <input type="password" class="form-control" placeholder="Password" name="password">
                                    @if ($errors->has('password'))
                                        <div class="alert alert-info">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </div>
                                    @endif
                                </div>

                                <div class="row align-items-center">
                                    <div class="col-lg-6 col-md-6 col-sm-6 remember-me-wrap">
                                        <p>
                                            <input type="checkbox" id="test1">
                                            <label for="test1">Remember me</label>
                                        </p>
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-6 lost-your-password-wrap">
                                        <a href="{{route('account.forget.pass')}}" class="lost-your-password">Lost your password?</a><br />
                                        <a href="{{route('index.staffing.employer')}}"  class="lost-your-password"> <h6>Dont' have an account ? Signup now</h6></a>
                                        {{--                                    <a href="{{route('index.staffing')}}"  class="lost-your-password"> <h6>Dont' have an account ? Register now</h6></a>--}}
                                    </div>
                                </div>

                                <button type="submit" class="default-btn">Log In <i class="flaticon-send"></i></button>
                            </form>


                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
    <!-- Start Profile Authentication Area -->
@endsection
