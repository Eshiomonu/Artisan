@extends('home.layouts.content')
@section("title","Create a Free Profile and Let Opportunities Find You")
@section("description", "Let employers find you easily and take your career to new heights. Sign up now and get discovered")
@section("canonical", "https://www.artisanoga.com/register/artisan")
@section('keywords', "")
@section('content')

    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="col-12 offset-md-3 col-md-5 offset-lg-3 col-lg-5 mt-4">
        <div class="post-a-new-job-box">
            <form action="{{ route("registration.submit-verification-code") }}" method="post">

                @if(Session::has("responseCode"))
                    <div class="alert alert-danger my-2">{{Session::get("responseCode")}}</div>
                @endif
                @csrf
                <div class="form-group">
                    <label for="">Enter Verification Code</label>
                    <hr />
                    <div class="my-4">
                        To help verify your identity, we have sent an email with a verification code to {{ \Illuminate\Support\Facades\Session::get("emailToVerify") }}
                    </div>
                    <input type="text" class="form-control" name="code">
                    <input type="hidden" class="form-control" value="{{ \Illuminate\Support\Facades\Session::get("emailToVerify") }}" name="email">

                    <input type="submit" value="Verify" class="default-btn mt-3" style="padding-bottom: 2.5rem;">
                </div>
            </form>
        </div>
    </div>
@endsection
