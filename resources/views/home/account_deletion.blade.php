@extends('home.layouts.content')
@section("title","Contact Us for a Call Back - Inquiries, Support, or Assistance")
@section("description", "Need assistance or have inquiries? Contact ArtisanOga for prompt support. Fill out our contact form to request a call back.")
@section("canonical", "https://artisanoga.com/contact-us")
@section('keywords', "")
@section('content')
    <!-- Start Page Banner Area -->
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h3 style="font-size: 3rem; color: white">REQUEST FOR ACCOUNT DELETION</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page Banner Area -->

    <div class="contact-area ptb-100">
        <div class="container responsive-box" >
            <div class="contact-form">
                @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                @endif
                @if(Session::has("response"))
                    <div class="alert alert-success">{{ Session::get("response") }}</div>
                @endif
                <form action="{{ route("account.request.delete") }}" method="post">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label for="first_name" class="mb-2">First Name</label>
                                <input type="text" name="first_name" id="first_name" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label for="last_name" class="mb-2">Last Name</label>
                                <input type="text" name="last_name" id="last_name" class="form-control">
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label for="email" class="mb-2">Email</label>
                                <input type="text" name="email" id="email" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label for="phone" class="mb-2">Phone Number</label>
                                <input type="text" name="phone" id="phone" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label for="last_name" class="mb-2">Why do you want to delete your account?</label>
                                <div>
                                    <textarea name="description" id="description" cols="30" rows="10" class="w-100"></textarea>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <button type="submit" class="w-100">
                                <button class="default-btn w-100" type="submit">Submit</button>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <style>
        .responsive-box {
            width: 100%;
        }

        @media (min-width: 768px) {
            .responsive-box {
                width: 50rem;
            }
        }
    </style>

@endsection
