
@extends('home.layouts.content')
@section("title","Find Your Dream Job: Explore ArtisanOga's Extensive Job Listings Now")
@section("description", "Discover job opportunities for skilled professionals on ArtisanOga's Job Listing page. Explore the latest job vacancies and secure your next today.")
@section("canonical", "https://www.artisanoga.com/jobs")
@section('keywords', "")
@section('content')

<style>
    #job_categories, #job_skills{
        margin-right: 1rem;
        height: 60px;
    }
    .job-list-area{
        margin-top: 3rem;
        margin-bottom: 3rem;
    }
    #search-job{
        width: 20rem;
        margin-bottom: 1rem;
    }
    .no-record{
        margin-top: 5rem;
        margin-bottom: 5rem;
        display: none;
    }
    .no-record-image {
        margin: 0 auto;
        width: 25%;
    }
</style>

<!-- Start Page Banner Area -->
{{--<div class="page-banner-area item-bg-three">--}}
{{--    <div class="d-table">--}}
{{--        <div class="d-table-cell">--}}
{{--            <div class="container">--}}
{{--                <div class="page-banner-content">--}}
{{--                    <h2>Find New and Relevant Jobs.</h2>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}
<!-- End Page Banner Area -->

<!-- Start Job List Area -->
<div class="post-a-new-job-box" style="margin-bottom: 0px;">
    @include('shared.components.alert')
    <form
          style="color:#000000;">
        <div class="container">
            <div class="form-group d-flex row">
                <div class="col-md-2 mb-4">
                    <select name="job_categories" id="job_categories" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"> {{ $category->name }}</option>
                        @endforeach
                    </select>

                </div>
                <div class="col-md-2 mb-4">
                    <select name="job_skills" id="job_skills" class="form-select">
                        <option value="">Select Skill</option>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <input type="text" name="location" id="location" class="form-control"
                           placeholder="Enter Location" required="true">
                </div>
                <div class="col-md-2 mb-4">
                    <div class="option-item">
                        <button class="default-btn" name="search" type="button">Search<i class="ri-search-line"></i></button>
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
<div class="container">
    <div class="text-center no-record">
        <div class="no-record-image">
            <img id="search-job"  src="{{ asset("assets/images/job.png") }}" alt="tailors">
        </div>
        <h1>
            No Record Found
        </h1>
    </div>
    <div id="jobs-view">
        @include("shared.components.job_search")
    </div>
</div>
<!-- End Job List Area -->

@endsection
