@extends('home.layouts.content')
@section("title","Create a Free Profile and Let Opportunities Find You")
@section("description", "Let employers find you easily and take your career to new heights. Sign up now and get discovered")
@section("canonical", "https://www.artisanoga.com/register/artisan")
@section('keywords', "")
@section('content')
    <style>
        #passport-alert, #hide-passport-msg{
            display: none;
        }
        input[type=file]{
            height: 30px;
        }
        span{
            color: red;
            font-size: 12px;
            margin-bottom: 10px;
        }
    </style>
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2 style="font-size: 40px;">Create your free profile and let the jobs find you</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start About Area -->
    <div class="about-area pt-4 center multi-stage-form post-a-new-job-box">
        <div class="container ">
            <div>
                @include("shared.components.alert")
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div>{{$error}}</div>
                    @endforeach
                @endif
            </div>
            <div id="progress" class="d-flex justify-content-between">
                <div class="step-1" id="step-1">
                    <div id="bar-1"></div>
                </div>
                <div class="step-2" id="step-2">
                    <div id="bar-2"></div>
                </div>
                <div class="step-3" id="step-3">
                    <div id="bar-3"></div>
                </div>
                <div class="step-4" id="step-4">
                    <div id="bar-4"></div>
                </div>
                <div class="step-5" id="step-5">
                    <div id="bar-5"></div>
                </div>
                <div class="step-6" id="step-6">
                    <div id="bar-6"></div>
                </div>
                <div class="step-7" id="step-7">
                    <div id="bar-7"></div>
                </div>

            </div>
            <form  enctype="multipart/form-data" novalidate method="post" action="{{ route("index.register.artisan.one") }}" role="form" onsubmit="return validate_guarantor();">
                {{ csrf_field() }}
                <section id="form-item-1">
                    @if(session('error'))
                        <div class="notification-alert-danger alert alert-danger alert-dismissible fade show" role="alert">
                            {{session('error')}}
                            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                    @endif
                    <div class="d-flex justify-center">
                        <img src="{{ asset("assets/images/user.png") }}" class="picture" alt="" id="blah">
                    </div>
                    <div class="d-flex justify-center ml-4">
                        <div>
                            <div id="hide-passport-msg" class="alert alert-info">
                                Profile Picture Required
                            </div>
                            <div id="passport-alert" class="alert alert-info hide-passport-alert">
                                This image is too large (over 2MB). Please resize it or choose another one.
                            </div>
                            <div>
                                <label for="imgInp" class="btn file-box" style="background: #ffa836 !important; color: white; padding-bottom: 4px;">Add Profile Picture</label>
                                <input id="imgInp"  name="passport" class=" default-btn"  style="visibility:hidden;" type="file">
                            </div>

                        </div>
                    </div>
                    <h4>Personal Data</h4>
                    <input type="hidden" name="Role" value="Artisan" class="form-control" required="false">

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="first_name" id="first_name" value="{{old("first_name")}}" placeholder="Enter FirstName" class="form-control" required="true">
                                <span id="first_name_error"></span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" id="last_name"  name="last_name" value="{{old("last_name")}}" placeholder="Enter Last Name" class="form-control" required="true">
                                <span id="last_name_error"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" id="email" value="{{old("email")}}" name="email" placeholder="Enter Email Address: someone@example.com" class="form-control" >
                                @if ($errors->has('email'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </div>
                                @endif
                                <span id="email_error"></span>

                                <div id="email-alert" class="alert alert-info hide-email-alert">
                                    Email already taken <a href="{{route('login.log')}}" style="color: orange;">Log In</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Create Password</label>
                                <input type="password"  name="password" id="password" placeholder="Enter Password" class="form-control" required="true">
                                @if ($errors->has('password'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </div>
                                @endif
                                <span id="password_error"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 form-margin">
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" id="confirm_password" name="password_confirmation" placeholder="Retype Password" required="true" class="form-control">
                                @if ($errors->has('password_confirmation'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                                    </div>
                                @endif
                                <span id="confirm_password_error"></span>

                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-lg-6 form-margin">
                            <div class="form-group">
                                <label>Phone</label>
                                <input id="phone" type="tel" value="{{old("phone")}}" name="phone" placeholder="Enter Phone Number" required="true" class="form-control">
                                @if ($errors->has('phone'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </div>
                                @endif
                                <span id="phone_error"></span>

                                <div id="phone-alert" class="alert alert-info hide-phone-alert">
                                    Phone already taken <a href="{{route('login.log')}}" style="color: orange;">Log In</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 form-margin">
                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender"  class="form-select form-control" id="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                                <span id="gender_error"></span>
                                @if ($errors->has('phone'))
                                    <div class="alert alert-info">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </div>
                                @endif
                                <span id="phone_error"></span>

                                <div id="phone-alert" class="alert alert-info hide-phone-alert">
                                    Phone already taken <a href="{{route('login.log')}}" style="color: orange;">Log In</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 form-margin">
                        <div class="form-group">
                            <label>Whatsapp Phone</label>
                            <input type="text" name="whatsapp" placeholder="Enter Whatsapp Number" class="form-control">
                            <span id="whatsapp"></span>
                            @if ($errors->has('whatsapp'))
                                <div class="alert alert-info">
                                    <strong>{{ $errors->first('whatsapp') }}</strong>
                                </div>
                            @endif
                            <span id="phone_error"></span>

                            <div id="phone-alert" class="alert alert-info hide-phone-alert">
                                Phone already taken <a href="{{route('login.log')}}" style="color: orange;">Log In</a>
                            </div>
                        </div>
                    </div>
{{--                        <div class="col-lg-12 form-margin">--}}
{{--                            <div class="form-group">--}}
{{--                                <label>Referral Code</label>--}}
{{--                            <input  type="text" readonly name="referral" value="{{ $user_id }}" class="form-control">--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    <div class="d-flex justify-content-end">
                        <button type="button" class="default-btn" id="next1">Next >></button>
                    </div>
                    <a href="{{route('login.log')}}" style="color: orange;">Already Registered ? Log In Now </a>
                </section>
                <section id="form-item-2">
                    <h4>Personal Data</h4>
                    <div class="col-lg-12 form-margin">
                        <div class="form-group">
                            <label>Date Of Birth</label>
                            <input type="date" name="DateOfBirth" placeholder="dd-mm-yyyy" required="true" class="form-control">
                            <span id="date_of_birth_error"></span>

                        </div>
                    </div>
                    <div class="col-lg-12 form-margin">
                        <div class="form-group">
                            <label>Select Job Type</label>
                            <select name="job_type" id="job_type" class="form-control">
                                <option value="">Select Job Type</option>
                                <option value="contract">Contract</option>
                                <option value="full_time">Full Time</option>
                            </select>
                            <span id="job_type_error"></span>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 form-margin">
                            <div class="form-group">
                                <label>Street Address</label>
                                <input type="text" id="street_address" value="{{old("StreetAddress")}}" name="StreetAddress" placeholder="Street Address" required="true" class="form-control">
                                <span id="street_address_error"></span>

                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Country</label>
                                <select name="country" id="country" class="form-control" required>
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $row)
                                        <option  value="{{ $row->id }}">{{ $row->name }}</option>
                                    @endforeach
                                </select>
                                <span id="country_error"></span>

                            </div>
                        </div>
                        <div class="col-sm-4 ">
                            <div class="form-group">
                                <label>State of Residence</label>
                                <select name="states" id="states" class="form-control" required>
                                </select>
                                <span id="states_error"></span>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <div class="col-12">
                                <label>City</label>
                                <input id="city" type="text" class="form-control" name="city" placeholder="Eg. Oshodi, Ajah, Wuse" required>
                                </select>
                                <span id="city_error"></span>

                            </div>
                        </div>
                    </div>
                    <div class="btn-content">
                        <div class="d-flex justify-content-end">
                            <button type="button" class="default-btn" id="back1">Back</button>
                            <button type="button" class="default-btn" id="next2">Next >></button>
                        </div>
                    </div>
                    <a href="{{route('login.log')}}" style="color: orange;">Already Registered ? Log In Now </a>
                </section>
                <section id="form-item-3">
                    <h4>Educational Qualification</h4>
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Select Highest Educational Qualification</label>
                                <select name="education_qualification" id="education_qualification" class="form-control">
                                    <option value="">Select Educational Qualification</option>
                                    <option value="No Education">No Education</option>
                                    <option value="primary">Primary School</option>
                                    <option value="secondary">Secondary/High School</option>
                                    <option value="technical">Technical School</option>
                                    <option value="College_of_Education">College of Education</option>
                                    <option value="polytechnic">Polytechnic</option>
                                    <option value="university">University</option>
                                </select>
                                <span id="education_qualification_error"></span>

                            </div>
                        </div>
                    </div>
                    <div id="education">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>School Name</label>
                                    <input type="text" school_name class="form-control" placeholder="School Name" name="school_name">
                                </div>
                            </div>
                            <div id="course" class="col-md-6">
                                <div class="form-group">
                                    <label>Course</label>
                                    <input type="text" id="course_name" class="form-control" placeholder="Course" name="course_name">
                                </div>
                            </div>
                            <div id="year" class="col-md-6">
                                <div class="form-group">
                                    <label>Graduation Year</label>
                                    <input type="text" id="school_year" class="form-control" placeholder="Year" name="year">
                                </div>
                            </div>
                            <div class="col-xl-12 col-md-6">
                                <div class="form-group">
                                    <label>Certificate Obtained (Eg: FSLC, HND, BSc, Diploma, etc)</label>
                                    <input class="form-control" id="school_description" name="service_description" placeholder="Certificate Obtained (Eg: HND, BSc, Diploma, etc)" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="btn-content">
                        <div class="d-flex justify-content-end">
                            <button type="button" class="default-btn" id="back2">Back</button>
                            <button type="button" class="default-btn" id="next3">Next >></button>
                        </div>
                    </div>
                    <a href="{{route('login.log')}}" style="color: orange;">Already Registered ? Log In Now </a>
                </section>
                <section id="form-item-4">
                    <div id="employment">
                        <h4>Work Experience</h4>
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group" id="employment-history">
                                    <label>Select Work Experience</label>
                                    <select name="employment_history" id="employment_history" class="form-control">
                                        <option value="">Select Employment History</option>
                                        <option value="No Employment History">No Work Experience</option>
                                        <option value="Employment History">Work Experience</option>
                                    </select>
                                    <span id="employment_history_error"></span>

                                </div>
                            </div>
                        </div>
                        <div class="employment-history-box" id="employment-history-box">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Company Name</label>
                                        <input type="text" id="employment_company_name" class="form-control" placeholder="Company Name" name="company_name">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xl-6 col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label>Role</label>
                                        <input type="text" id="employment_role" class="form-control" placeholder="Role" name="role">
                                    </div>
                                </div>

                                <div class="col-xl-3 col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label>Start Year</label>
                                        <input type="text" id="employment_start_year" class="form-control" placeholder="Start Year" name="start_year">
                                    </div>
                                </div>

                                <div class="col-xl-3 col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label>End Year</label>
                                        <input type="text" id="employment_end_year" class="form-control" placeholder="End Year" name="end_year">
                                    </div>
                                </div>

                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea cols="30" rows="6" id="employment_description" placeholder="Short description..." class="form-control" name="service_description"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h6>You can add more experiences when you sign in</h6>
                    <div class="btn-content">
                        <div class="d-flex justify-content-end">
                            <button type="button" class="default-btn" id="back3">Back</button>
                            <button type="button" class="default-btn" id="next4">Next >></button>
                        </div>
                    </div>
                    <a href="{{route('login.log')}}" style="color: orange;">Already Registered ? Log In Now </a>
                </section>
                <section id="form-item-5">
                    <div class="row">
                        <div class="col-sm-12 ">
                            <div class="form-group">
                                <label>Select Job Category </label>
                                <select name="categories" id="categories" class="form-control" required>
                                    <option value="">Select Job Category</option>
                                    @foreach ($categories as $row)
                                        <option  value="{{ $row->id }}">{{ $row->name }}</option>
                                    @endforeach
                                </select>
                                <span id="categories_error"></span>

                            </div>
                        </div>
                        <div class="col-sm-12 ">
                            <div class="form-group">
                                <label>Select a skill (you can select more than one)</label>

                                <select name="artisan_skills[]" multiple id="artisan_skills" class="form-select select2" required>
                                    <option value="">Select Skills</option>
                                </select>
                                <span id="artisan_skills_error"></span>

                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Years of Experience</label>
                                <input type="number" name="years_of_experience" id="experience" class="form-control">
                                <span id="experience_error"></span>

                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Describe what you can do </label>
                                <textarea name="ServiceDescription" class="form-control" placeholder="I can do..." id="description" cols="30" rows="10"></textarea>
                                <span id="description_error"></span>

                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">Upload CV (Optional)</label>
                                    <input  name="resumes" class="form-control" type="file" id="resume">
                                </div>
                            </div>
                        </div>
                        <div class="btn-content">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="default-btn" id="back4">Back</button>
                                <button type="button" class="default-btn" id="next5">Next >></button>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="form-item-6">
                    <h4>Upload Picture(s) of your Work</h4>
                    <div class="col-sm-12 ">
                        <div class="form-group">
                            <label>Images</label>
                            <input type="file" multiple class="form-control" id="workPhotos" name="workPhotos[]" required>
                            <div id="work_photos_error"></div>
                        </div>
                    </div>
                    <h6>You can add more experiences when you sign in</h6>
                    <div class="btn-content">
                        <div class="d-flex justify-content-end">
                            <button type="button" class="default-btn" id="back5">Back</button>
                            <button type="button" class="default-btn" id="next6">Next >></button>

                        </div>
                    </div>
                </section>
                <section id="form-item-7">
                    <h4>Emergency Contact</h4>
                    <h6>Provide details of someone we can call in case of emergency </h6>
                    <div class="col-sm-12 ">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" id="guarantor_name" class="form-control" placeholder="Name" name="guarantor_name" required>
                            <span id="guarantor_name_error"></span>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" id="guarantor_phone" class="form-control" placeholder="Phone" name="guarantor_phone" required>
                            <span id="guarantor_phone_error"></span>

                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Email (Optional)</label>
                            <input type="text" id="guarantor_email" class="form-control" placeholder="Email" name="guarantor_email">
                            <span id="guarantor_email_error"></span>

                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Address </label>
                            <input type="text" name="guarantor_address"  class="form-control" placeholder="Address" id="guarantor_address"/>
                            <span id="guarantor_address_error"></span>

                        </div>
                    </div>
                    <input type="checkbox" required id="agreement" name="agreement" style="width: auto; height: auto;"> <i>By Clicking CONTINUE you agree to our <a href="{{route('index.terms')}}">Terms &amp; Condititions</a></i><br>
                    <br />
                    <div class="btn-content">
                        <div class="d-flex justify-content-end">
                            <button type="button" class="default-btn" id="back6">Back</button>
                            <button type="submit" class="default-btn" id="submit-btn">Submit</button>
                        </div>
                    </div>
                    <a href="{{route('login.log')}}" style="color: orange;">Already Registered ? Log In Now </a>
                </section>
            </form>

        </div>
    </div>

    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script src="{{asset('assets/js/Clear-Input.js')}}"></script>
    <script src="{{asset('assets/js/Validate-Form.js')}}"></script>
    <script src="{{asset('assets/js/registration.js')}}"></script>
    <script src="{{asset('assets/js/uploadPicture.js')}}"></script>
@endsection

