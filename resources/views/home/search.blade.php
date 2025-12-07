
@extends('home.layouts.content')
@section("title","Search for jobs")
@section('content')
    <!-- Start Page Banner Area -->
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>Search</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Banner Area -->

    <!-- Start Job List Area -->
    <div class="job-list-area ptb-100">
        <div class="container">

            <div class="job-list-search-box">
                <h3>Find Your Dream Job</h3>
                <p>{{$results->count()}} found</p>

                <form method="post" action="{{ route('search.now') }}" class="job-list-search-form">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                                <label><i class="flaticon-edit"></i></label>
                                <input class="form-control" type="text" placeholder="Keywords" name="keyword">
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                                <label><i class="flaticon-placeholder"></i></label>
                                <select class="selectize-filter" name="city">
                                    <option value="">Select Location</option>
                                    @foreach($state_area as $row)
                                        <option value="{{$row->name}}">{{$row->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                                <label><i class="flaticon-list"></i></label>
                                <select class="selectize-filter" name="job_category">
                                    <option value="">Select Category</option>
                                    @foreach($category as $row)
                                        <option value="{{$row->title}}">{{$row->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="search-btn">
                            <button type="submit"><i class="ri-search-line"></i></button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="row">

                @foreach($results as $row)
                    @include('shared.util.job_search')
                @endforeach


            </div>
        </div>
    </div>
    <!-- End Job List Area -->

@endsection
