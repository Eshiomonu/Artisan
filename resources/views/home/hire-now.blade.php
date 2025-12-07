
@extends('home.layouts.content')
@section("title","Instant Hiring")
@section("description", "Need assistance or have inquiries? Contact ArtisanOga for prompt support. Fill out our contact form to request a call back.")
@section("canonical", "https://artisanoga.com/contact-us")
@section('keywords', "")
@section('content')
    <div class="contact-area ptb-100">

        <div class="container">
            <div class="col-12 offset-md-2 col-md-8 offset-lg-2 col-lg-8">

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

                    <form  style="color:#000000;">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Job Title</label>
                                    <input id="job_title" type="text" class="form-control" placeholder="Job Title Here" name="job_title">
                                </div>
                            </div>
                            <div class="col-sm-12 ">
                                <div class="form-group">
                                    <label>Select a Category </label>
                                    <select name="categories" id="categories" class="form-select" required>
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
                                    <textarea id="job_description" cols="30" rows="6" placeholder="Short description..." class="form-control" name="job_description"></textarea>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Commute Type</label>
                                    <select id="commute_type" class="form-select" name="work_type">
                                        <option value="Remote">Remote</option>
                                        <option value="Onsite">Onsite</option>
                                        <option value="Hybrid">Hybrid</option>
                                    </select>

                                </div>
                            </div>


                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Job Type</label>

                                    <select id="job_type" class="form-select" name="job_type">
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

                                    <select id="skill_level" class="selectize-filter selectized" tabindex="-1" style="display: none;" name="itSkills">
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
                                    <input id="academic_qualification" type="text" class="form-control" placeholder="Enter the required qualification" name="career_level">
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>How many people do you want to hire?</label>
                                    <input id="no_of_hiree" type="text" class="form-control" value="{{ \Illuminate\Support\Facades\Cookie::get('no_of_candidate') }}"  name="position">

                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Years of Experience</label>
                                    <input id="experience" type="text" class="form-control">

                                </div>
                            </div>


                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Company</label>
                                    <input id="company_name" type="text" class="form-control" placeholder="Enter Company Name" name="company">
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

                            {{--                            <div class="col-xl-12 col-lg-12 col-md-12" id="compensation">--}}
                            {{--                                <div class="form-group">--}}
                            {{--                                    <label>Currency </label>--}}
                            {{--                                    <select name="currency" id="" class="form-select">--}}
                            {{--                                        <option value="₦">₦</option>--}}
                            {{--                                        <option value="$">$</option>--}}
                            {{--                                        <option value="QAR">QAR</option>--}}
                            {{--                                    </select>--}}
                            {{--                                </div>--}}
                            {{--                            </div>--}}


                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Currency </label>
                                    <select name="currency" id="currency" class="form-select">
                                        <option>Select Currency</option>
                                        <option value="₦">₦</option>
                                        <option value="$">$</option>
                                        <option value="QAR">QAR</option>
                                    </select>
                                </div>
                            </div>
                            <div  id="compensation">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <label>Proposed Minimum Salary </label>
                                            <input id="min_salary" type="number" class="form-control"  name="min_amount">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <label>Proposed Maximum Salary </label>
                                            <input id="max_salary" type="number" class="form-control" name="max_amount">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Application Deadline Date</label>
                                    <input id="datepicker" type="text" class="form-control" placeholder="Application Deadline Date" name="application_deadline">
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Country</label>
                                    <select  name="country" id="country" class="form-control" required>
                                        @foreach ($countries as $row)
                                            <option  value="{{ $row->id }}" {{ $row->id == 161 ? "selected" : "" }}>{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>State/Province</label>
                                    <select name="states" id="state" class="form-control" required>
                                        @foreach($states as $state)
                                            <option value="{{$state->id}}"> {{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Area</label>
                                    <input type="text" name="state_area" class="form-control" id="area">
                                </div>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Office Address</label>
                                    <input type="text" name="office_address" class="form-control" id="address">
                                </div>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Is Accommodation Available?</label>
                                    <select name="accommodation_available" id="accommodation_available" class="form-control">
                                        <option value="No">No</option>
                                        <option value="Yes" selected>Yes</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Who is accommodation for?</label>
                                    <select name="accommodation_for" class="form-control" id="accommodation_for">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Both">Both</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" id="full_name" class="form-control">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" name="phone" class="form-control" id="phone">
                                </div>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" class="form-control" id="email">
                                </div>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12 my-3">
                                <div class="form-check">
                                    <input class="form-check-input" name="job-policy" type="checkbox" value="" id="flexCheckDefault" data-testid="accept-terms-checkbox">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        By posting this job, you agree to our  <a href="{{ route("employers.job-service-policy") }}" target="_blank"> Recruitment Terms of Service.</a>
                                    </label>
                                </div>

                            </div>
                            <div class="col-lg-12 col-md-12">
                                <button type="button" id="submit" class="default-btn">Post A Job <i class="flaticon-send"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog">
            <div class="modal-content" style="width: 100%">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                    <button type="button" class="btn-close" onclick="closeExampleModal()"></button>
                </div>
                <div class="modal-body">
                    Your Job post is saved temporary. Please login or Register to complete your job posting
                </div>
                <div class="modal-footer">
                    <a href="{{ url("account/login") }}" class="btn btn-default">Login</a>
                    <a href="{{ url("staffing/solutions/employer") }}" class="btn default-btn">Register <i class="flaticon-list-1"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content"  style="width: 100% !important;">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <span id="msg"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>

                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <script>
        $(document).on("click", "#submit", function() {
            let selectedSkills = $("#artisan_skills").val();
            let currency = $("#currency").val();
            const job_title = $("#job_title").val();
            const categories = $("#categories").val();
            const skills  = $("#skills").val();
            const job_description  = $("#job_description").val();
            const commute_type  = $("#commute_type").val();
            const job_type  = $("#job_type").val();
            const skill_level  = $("#skill_level").val();
            const academic_qualification  = $("#academic_qualification").val();
            const no_of_hiree  = $("#no_of_hiree").val();
            const min_salary  = $("#min_salary").val();
            const max_salary  = $("#max_salary").val();
            const deadline = $("#datepicker").val();
            const country = $("#country").val();
            const state = $("#state").val();
            const area = $("#area").val();
            const address = $("#address").val();
            const accommodation_available = $("#accommodation_available").val();
            const accommodation_for = $("#accommodation_for").val();

            const full_name = $("#full_name").val();
            const phone = $("#phone").val();
            const email = $("#email").val();
            const company_name = $("#company_name").val();
            const experience = $("#experience").val();
            const compensation_type = document.getElementById('compensation_type')
            const compensation = compensation_type.value
            const url = '{{ url('hire-now') }}';
            console.log("Job title", job_description)
            const skillsSelected = JSON.stringify(selectedSkills)
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                }
            });
            $.ajax({
                url: url,
                type: "POST",
                dataType: "json",
                data: {
                    email,
                    currency,
                    job_title,
                    experience,
                    skillsSelected,
                    categories,
                    skills,
                    job_description,
                    commute_type,
                    job_type,
                    skill_level,
                    academic_qualification,
                    no_of_hiree,
                    company_name,
                    compensation,
                    min_salary,
                    max_salary,
                    deadline,
                    country,
                    state,
                    area,
                    address,
                    accommodation_available,
                    accommodation_for,
                    full_name,
                    phone,
                },
                success:function(data) {
                    console.log("data is ", data)
                    var myModal = new bootstrap.Modal(document.getElementById('exampleModal'), {
                        keyboard: false,
                    })
                    myModal.show()
                },
                error: function (error, textStatus, errorThrown) {
                    console.log("Error is ", error.responseJSON.message);
                    console.log("Walking in error now");
                    const errorMsg = $("#msg");
                    errorMsg.html("Ensure all fields are filled..")
                    var errorModal = new bootstrap.Modal(document.getElementById('errorModal'), {
                        keyboard: false,
                    })
                    errorModal.show()

                }
            });
        });
        function closeExampleModal() {
            var myModalEl = document.getElementById('exampleModal');
            var modal = bootstrap.Modal.getInstance(myModalEl);
            if (modal) {
                modal.hide();
            }
        }
        function closeModal() {
            var errorModal = bootstrap.Modal.getInstance(document.getElementById('errorModal'));
            if (errorModal) {
                errorModal.hide();
            }
        }


        const accommodation_available = document.getElementById('accommodation_available')

        compensation_type.addEventListener('change', function() {
            console.log('You selected: ', this.value);
            if(this.value === "payperjob" || this.value === "Negotiable"){
                document.getElementById('compensation').style.display = "none"
            }else{
                document.getElementById('compensation').style.display = "block"


            }
        });
        accommodation_available.addEventListener('change', function() {
            console.log('You selected: ', this.value);
            if(this.value === "Yes"){
                document.getElementById('accommodation_for').style.display = "block"
            }else{
                document.getElementById('accommodation_for').style.display = "none"
            }
        });
    </script>
@endsection
