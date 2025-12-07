@extends('shared.layouts.users')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Edit Job</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('employer.home')}}">Home</a></li>
            <li class="item"><a href="{{route('employer.job.request')}}">Dashboard</a></li>
            <li class="item">Edit Job</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">
        @if($errors->any())
            {!! implode('', $errors->all('<div class="alert alert-danger">:message</div>')) !!}
        @endif


        <h3>Edit Your Job</h3>
        @if(session('error'))
            <div class="notification-alert alert alert-danger alert-dismissible fade show" role="alert">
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

        @foreach($jobs as $job)
        <form method="post" action="{{ route('employer.job.edit.save')}}"  enctype="multipart/form-data" style="color:#000000;">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Job Title</label>
                        <input type="text" class="form-control" placeholder="Job Title Here" name="job_title" value="{{$job->job_title}}">
                    </div>
                </div>

                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Job Description</label>
                        <textarea cols="30" rows="6" placeholder="Short description..." class="form-control" name="job_description">
                            {{$job->job_description}}
                        </textarea>
                    </div>
                </div>


                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Job Type</label>

                        <select class="selectize-filter selectized" tabindex="-1" style="display: none;" name="job_type">
                            <option value="Full-Time" {{ ($job->job_type == "Full-Time") ? "selected" : "" }}>Full-Time</option>
                            <option value="Part-Time" {{ ($job->job_type == "Part-Time") ? "selected" : "" }}>Part-Time</option>
                            <option value="Contract" {{ ($job->job_type == "Contract") ? "selected" : "" }}>Contract</option>
                            <option value="Temporary" {{ ($job->job_type == "Temporary") ? "selected" : "" }}>Temporary</option>
                        </select>

                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Select a Category </label>
                        <select name="categories" id="categories" class="selectize-filter" required>
                            <option value="">Select Category</option>
                            @foreach($category as $row)
                                <option value="{{$row->id}}" {{ ($row->id ==  $job->business_category_id) ? "selected" : ""}}>{{$row->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-sm-12 ">
                    <div class="form-group">
                        <label>Select required skills</label>
                        <select name="artisan_skills[]" multiple id="artisan_skills" class="form-select select2" required>
                            @if(!empty($foundSkills))
                                @foreach($foundSkills as $item)
                                    <option value="{{$item}}" selected>{{$item}}</option>
                                @endforeach
                                @foreach($artisanSkills as $skill)
                                    <option value="{{$skill->name}}">{{$skill->name}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Skill Level</label>

                        <select class="selectize-filter selectized" tabindex="-1" style="display: none;" name="itSkills">
                            <option value="Skilled" {{ $row->it_type == "Skilled" ? "selected" : "" }}>Skilled</option>
                            <option value="Semi skilled"  {{ $row->it_type == "Semi skilled" ? "selected" : "" }}>Semi skilled</option>
                            <option value="Internship/Graduate Training"  {{ $row->it_type == "Internship/Graduate Training" ? "selected" : "" }}>Internship/Graduate Training</option>
                            <option value="Unskilled"  {{ $row->it_type == "Unskilled" ? "selected" : "" }}>Unskilled</option>
                        </select>

                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Academic Qualification</label>
                        <input type="text" class="form-control" placeholder="Career Level" name="career_level" value="{{$job->level_of_education}}">
                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>How many people do you want to hire for this opening?</label>
                        <input type="text" class="form-control"  name="position" value="{{$job->position}}">

                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Gender</label>
                        <select class="form-control" name="gender">
                            <option value="{{$job->gender}}" selected>{{$job->gender}}</option>
                            <option value="No Preference"  {{ $row->it_type == "No Preference" ? "selected" : "" }}>No Preference</option>
                            <option value="Male"  {{ $row->it_type == "Male" ? "selected" : "" }}>Male</option>
                            <option value="Female"  {{ $row->it_type == "Female" ? "selected" : "" }}>Female</option>

                        </select>

                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>YOUR COMPANY'S NAME</label>
                        <input type="text" class="form-control" placeholder="Industry" name="company" value="{{$job->industry}}">
                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Compensation Type </label>

                        <select  class="form-control" id="select" name="compensation_type">
                            <option value="pay per job" {{ $job->compensation_type == "pay per job" ? "selected" : "" }}>Pay Per Job</option>
                            <option value="salary" {{ $job->compensation_type == "salary" ? "selected" : "" }}>Salary</option>
                            <option value="Negotiable" {{ $job->compensation_type == "Negotiable" ? "selected" : "" }}>Negotiable</option>

                        </select>

                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12" id="compensation">
                    <?php
                        $salary = explode("-", $job->basic_salary);
                        ?>
                    <div class="form-group">
                        <label>Proposed Minimum Salary </label>
                        <input type="text" value="{{ $salary[0] }}" class="form-control"  name="min_amount">

                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12" id="compensation2">
                    <div class="form-group">
                        <label>Proposed Maximum Salary </label>
                        <input type="text" value="{{ $salary[1] }}" class="form-control" name="max_amount">

                    </div>
                </div>


                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Application Deadline Date</label>
                        <input type="date" class="form-control" placeholder="Application Deadline Date" name="application_deadline" value="{{$job->application_deadline}}">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Country</label>
                        <select name="country" id="country" class="form-control" required>
                            @foreach ($countries as $country_row)
                                <option  value="{{ $country_row->id }}" {{ ($country_row->id == $job->country) ? "selected" : "" }}>{{ $country_row->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>State</label>
                        <select  name="states" id="states" class="form-control" required>
                            <option value="{{ $job->state }}" selected> {{ $job->state }}</option>
                        </select>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Area</label>
                        <input type="text" name="state_area" value="{{ $job->city }}" class="form-control" id="">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Accommodation Available</label>
                        <select  name="accommodation_available" id="accommodation_available" class="form-control" required>
                            <option value="Yes" {{($job->accommodation_available == "Yes") ? "selected" : ""}}>Yes</option>
                            <option value="No" {{($job->accommodation_available == "No") ? "selected" : ""}}>No</option>
                        </select>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Accommodation For</label>
                        <select  name="accommodation_for" id="accommodation_for" class="form-control" required>
                            <option>None</option>
                            <option value="Male" {{($job->accommodation_for == "Male") ? "selected" : ""}}>Male</option>
                            <option value="Female" {{($job->accommodation_for == "Female") ? "selected" : ""}}>Female</option>
                            <option value="Both" {{($job->accommodation_for == "Both") ? "selected" : ""}}>Both</option>
                        </select>
                    </div>
                </div>
            </div>
                <input type="hidden"  name="id" value="{{$job->id}}">
                <div class="col-lg-12 col-md-12">
                    <button type="submit" class="default-btn">Update Job <i class="flaticon-send"></i></button>
                </div>
            </div>
        </form>
        @endforeach
    </div>
    <!-- End Post a New Job Area -->


@endsection
