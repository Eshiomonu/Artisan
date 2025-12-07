@extends('home.layouts.content')
@section("title","Complete your profile")
@section('content')

    <div class="container col-lg-8 mt-4">
        <div class="about-area center post-a-new-job-box mt-2">
            <form action="{{ route("request.save") }}" class="ml-0 important">
                @csrf
                @if($errors->any())
                    {{ implode('', $errors->all('<div>:message</div>')) }}
                @endif
                @if(Session::has("response"))
                    <div class="alert alert-success">{{ Session::get("response") }}</div>
                @endif
                <h2 class="ml-4">Candidate Request Form</h2>
                <hr class="my-4" />
                <div class="mb-4">
                    <div class="form-group">
                        <label for="">Candidate's Name</label>
                        <input type="text" name="candidate_name" readonly value="{{ $name }}" class="form-control">
                    </div>
                        <input type="hidden" name="candidate_phone" value="{{ $phone }}" class="form-control">
                        <input type="hidden" name="identity" value="{{ $identity }}" class="form-control">
                    <div class="form-group">
                        <label for="">Full Name</label>
                        <input type="text" placeholder="Enter your Full Name" name="full_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="text" placeholder="Enter your Email"  name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Phone</label>
                        <input type="text" placeholder="Enter your Phone Number" name="phone" class="form-control">
                    </div>
                    <div>
                        <button class="btn default-btn">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
