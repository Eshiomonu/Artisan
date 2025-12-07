
@extends('home.layouts.content')
@section('content')

<!-- Start Candidates Area -->
<div class="candidates-area">
    <div class="container">
        <div class="post-a-new-job-box"  style="margin-bottom: 0px;">

            <form
                style="color:#000000;">
                <div class="container" >
                    <div class="form-group d-flex row">
                        <div class="col-md-2 mb-4">
                            <select name="artisan_categories" id="artisan_categories" class="form-select">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"> {{ $category->name }}</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-md-2 mb-4">
                            <select name="artisan_skills" id="artisan_skills" class="form-select">
                                <option value="">Select Skill</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <input type="text" name="artisan_location_search" id="artisan_location_search" class="form-control"
                                   placeholder="Enter Location" required="true">
                        </div>
                        <div class="col-md-2 mb-4">
                            <div class="option-item">
                                <button class="default-btn" name="btn_search" type="button">Search<i class="ri-search-line"></i></button>
                            </div>
                        </div>
                        @if ($errors->has('search'))
                            <div class="alert alert-info">
                                <strong>{{ $errors->first('search') }}</strong>
                            </div>
                        @endif
                    </div>
            </form>
        </div>
        <div id="artisan_services">
        <div class="row">

            @foreach($artisan_services as $row)
                    <div class="col-lg-6 col-md-6">
                        <div class="featured-candidates-box">
                            <div class="row align-items-center">
                                <div class="col-lg-8 col-sm-6">
                                    <div class="candidates-box-content">
                                        @include('shared.util.candidate')
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-6">
                                    <div class="featured-candidates-hire">
                                        <ul class="job-other-info">
                                            <li>Top Rated</li>
                                            <li class="featured">Featured</li>
                                        </ul>
                                        {{--                                    <a href="#" class="default-btn">Hire Me <i class="flaticon-list-1"></i></a>--}}
                                        <a href="{{url('user/'.$row->identity)}}" class="default-btn">View Profile <i class="flaticon-list-1"></i></a>
                                        <a href="{{ route("home.request.candidate", ["identity" => $row->identity, "name" => $row->full_name, "phone" => $row->phone]) }}" class=" mt-2" style="height: 3rem; width: 9rem; background-color: black; color: white; padding: 10px 58px 16px 15px; border-radius: 10px">Hire Me</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            @endforeach
            {{$artisan_services->links()}}
        </div>
        </div>
    </div>
</div>
<!-- End Candidates Area -->

    <div class="container">
        <div class="text-center no-record">
            <div class="no-record-image">
                <img id="search-job"  src="{{ asset("assets/images/job.png") }}" alt="tailors">
            </div>
            <h1>
                No Record Found
            </h1>
        </div>
    </div>
@endsection
