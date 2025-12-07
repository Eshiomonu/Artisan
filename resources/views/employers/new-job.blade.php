@extends('shared.layouts.users')
@section('content')
    <style>
        #accommodation_for{
            display: none;
        }
    </style>
        <!-- Breadcrumb Area -->
        <div class="breadcrumb-area">
            <h1>Post a New Job</h1>
            <ol class="breadcrumb">
                <li class="item"><a href="{{route('employer.home')}}">Home</a></li>
                <li class="item"><a href="{{route('employer.job.request')}}">Dashboard</a></li>
                <li class="item">Post a New Job</li>
            </ol>
        </div>
        <!-- End Breadcrumb Area -->

        <!-- Start Post a New Job Area -->
        <div class="post-a-new-job-box">
            @if($errors->any())
                <ul class="alert alert-danger m-4 p-4">
                        @foreach($errors->all() as $key => $value) <li> {{ $value }}</li>  @endforeach
                </ul>
            @endif


            <h3>Post Your Job</h3>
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

            <form method="post" action="{{ route('employer.job.save')}}"  enctype="multipart/form-data" style="color:#000000;">
                {{ csrf_field() }}
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Job Title</label>
                            <input type="text" class="form-control" placeholder="Job Title Here" name="job_title">
                        </div>
                    </div>
                    <div class="col-sm-12 ">
                        <div class="form-group">
                            <label>Select a Category </label>
                            <select name="categories" id="categories" class="selectize-filter" required>
                                <option>Select Category</option>
                                @foreach ($category as $row)
                                    <option  value="{{ $row->id }}">{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 ">
                        <div class="form-group">
                            <label>Select required skills</label>
                            <select name="artisan_skills[]" multiple id="artisan_skills" class="form-select select2" required>
                                @if(!empty($skills))
                                    @foreach(json_decode($skills) as $item)
                                        <option value="{{$item}}" selected>{{$item}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Job Description (Duties while working with company)</label>
                            <textarea cols="30" rows="6" placeholder="Short description..." class="form-control" name="job_description"></textarea>
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Commute Type</label>
                            <select  class="selectize-filter selectized" name="work_type">
                                <option value="">Select Work Type</option>
                                <option value="Remote">Remote</option>
                                <option value="Onsite">Onsite</option>
                                <option value="Hybrid">Hybrid</option>
                            </select>

                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Job Type</label>

                            <select class="selectize-filter selectized" tabindex="-1" style="display: none;" name="job_type">
                                <option value="Full-Time" selected="selected">Full-Time</option>
                                <option value="Part-Time" selected="selected">Part-Time</option>
                                <option value="Contract" selected="selected">Contract</option>
                                <option value="Temporary" selected="selected">Temporary</option>
                            </select>

                        </div>
                    </div>


                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Skill Level</label>

                            <select class="selectize-filter selectized" tabindex="-1" style="display: none;" name="itSkills">
                                <option value="Skilled" selected="selected">Skilled</option>
                                <option value="Semi skilled" selected="selected">Semi skilled</option>
                                <option value="Internship/Graduate Training" selected="selected">Internship/Graduate Training</option>
                                <option value="Unskilled" selected="selected">Unskilled</option>
                            </select>

                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Academic Qualification</label>
                            <input type="text" class="form-control" placeholder="Enter the required qualification" name="career_level">
                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>How many people do you want to hire for this opening?</label>
                            <input type="text" class="form-control" value="{{ \Illuminate\Support\Facades\Cookie::get('no_of_candidate') }}"  name="position">

                        </div>
                    </div>


                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Company Name</label>
                            <input type="text" class="form-control" placeholder="Enter Company Name" name="company">
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Compensation Type </label>

                            <select  class="form-control" id="compensation_type" name="compensation_type">
                                <option value="salary">Salary</option>
                                <option value="payperjob">Pay Per Job</option>
                                <option value="Negotiable">Negotiable</option>

                            </select>

                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12 col-md-12" id="compensation">
                        <div class="form-group">
                            <label>Currency </label>
                            <select name="currency" id="" class="form-select">
                                <option value="₦">₦</option>
                                <option value="$">$</option>
                                <option value="QAR">QAR</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-12 col-md-12" id="compensation">
                        <div class="form-group">
                            <label>Proposed Minimum Salary </label>
                            <input type="number" class="form-control"  name="min_amount">
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-12 col-md-12" id="compensation2">
                        <div class="form-group">
                            <label>Proposed Maximum Salary </label>
                            <input type="number" class="form-control" name="max_amount">

                        </div>
                    </div>


                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Application Deadline Date</label>
                            <input type="date" class="form-control" placeholder="Application Deadline Date" name="application_deadline">
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Country</label>
                            <select name="country" id="country" class="form-control" required>
                                @foreach ($countries as $row)
                                    <option {{ $row->id == 161 ? "selected" : "" }}  value="{{ $row->id }}">{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>State/Province</label>
                            <select name="states" id="states" class="form-control" required>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}"> {{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Area</label>
                            <input type="text" name="state_area" class="form-control" id="">
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Office Address</label>
                            <input type="text" name="office_address" class="form-control" id="">
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Is Accommodation Available?</label>
                            <select name="accommodation_available" id="accommodation_available" class="form-control">
                                <option value="No" selected>No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12"  id="accommodation_for" >
                        <div class="form-group">
                            <label>Who is accommodation for?</label>
                            <select name="accommodation_for"class="form-control">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Both">Both</option>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="payment_method" value="bank_transfer">

                    <div  class="my-3 w-0">
                        <input type="checkbox" name="job-policy" id="" >
                       By posting this job, you agree to our  <a href="{{ route("employers.job-service-policy") }}" target="_blank"> Recruitment Terms of Service.</a>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <button type="submit" class="default-btn">Post A Job <i class="flaticon-send"></i></button>
                    </div>
                </div>
            </form>
        </li>
        <!-- End Post a New Job Area -->


        <script>

            const compensation_type = document.getElementById('compensation_type')
            const accommodation_available = document.getElementById('accommodation_available')

            compensation_type.addEventListener('change', function() {
                console.log('You selected: ', this.value);
                if(this.value == "payperjob"){
                    document.getElementById('compensation').style.display = "none"
                    document.getElementById('compensation2').style.display = "none"
                }else{
                    document.getElementById('compensation').style.display = "block"
                    document.getElementById('compensation2').style.display = "block"
                }
            });


            accommodation_available.addEventListener('change', function() {
                console.log('You selected: ', this.value);
                if(this.value == "Yes"){
                    document.getElementById('accommodation_for').style.display = "block"
                }else{
                    document.getElementById('accommodation_for').style.display = "none"
                }
            });
        </script>
@endsection
