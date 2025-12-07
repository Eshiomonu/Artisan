@extends('home.layouts.content')
@section("title","Submit a request")
@section('content')
    <style>
        select{
            width: 100%;
            height: 65px;
            border: 1px solid #BCBCBC;
            padding: 15px 25px;
            color: #a69f9f;
        }

        #accommodation{
            display: none;
        }
    </style>
    <!-- Start Page Banner Area -->
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>REQUEST FORM</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page Banner Area -->

    <div class="contact-area ptb-100">
        <div class="container">
            <div class="row bg-danger">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="list-unstyled">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="contact-form">
                        <h3>Send a Request</h3>
                        <form action="{{ route('index.request.forms') }}" enctype="multipart/form-data" method="post" class="form contact-us-form">
                            {{ csrf_field() }}
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Business Name</label>
                                        <input type="text" value="{{old("business_name")}}" name="business_name" class="form-control" placeholder="Business Name" required="" data-error="Please enter your name">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" value="{{old("email")}}" name="email" class="form-control" placeholder="Email" required="" data-error="Please enter your email">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Monthly Renumeration Budget</label>
                                        <input type="text" value="{{old("monthly_renumeration_budget")}}" name="monthly_renumeration_budget" class="form-control" placeholder="Monthly Renumeration Budget" required="" data-error="Please enter your subject">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <label>Renumeration Type</label>
                                    <div class="form-group">
                                        <select name="renumeration_type" id="">
                                            <option value="">Renumeration Type </option>
                                            <option value="salary">Salary</option>
                                            <option value="commission">Commission</option>
                                        </select>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Business Address</label>
                                        <input type="text" value="{{old("business_address")}}" name="business_address" class="form-control" placeholder="Business Address" required="" data-error="Please enter your address">

                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="text" value="{{old("phone_no")}}" name="phone_no" class="form-control" placeholder="Phone No" required="" data-error="Please enter your number">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>No of Staff</label>
                                        <input type="text" value="{{old("no_of_staff")}}" name="no_of_staff"  class="form-control" placeholder="Number of Staff" required="" data-error="Please enter your subject">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Years of Exprience</label>
                                        <input type="number" value="{{old("years_of_experience")}}" name="years_of_experience" class="form-control" placeholder="Years of Experience" required="" data-error="Please enter your number">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Working Days and Hours</label>
                                        <input type="text" value="{{old("working_days")}}" name="working_days" class="form-control" placeholder="Working Days and Hours" required="" data-error="Please enter your number">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Select State</label>
                                        <select name="state" id="states">
                                            <option value="">Select States</option>
                                            @foreach($states as $row)
                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Workspace</label>
                                        <select name="workspace" id="">
                                            <option value="workspace">Workspace </option>
                                            <option value="Shop">Shop</option>
                                            <option value="Apartment">Apartment</option>
                                            <option value="Fashion House">Fashion House</option>
                                        </select>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label>Is Accommodation Available</label>
                                            <select name="is_accommodation_available" id="is_accommodation_available" onchange="is_accommodation_availables()">
                                                <option value="">Is Accommodation Available </option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Accommodation</label>
                                        <select name="accommodation" id="accommodation">
                                            <option value="">Accommodation </option>
                                            <option value="Shop">Shop</option>
                                            <option value="Store">Store</option>
                                            <option value="Bedspace">Bedspace</option>
                                            <option value="Apartment">Apartment</option>
                                        </select>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <span class="msg-md">To ensure the safety and comfortability of our candidate. Kindly upload the picture of your workspace and accommodation (If any)</span><br />
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <span class="msg-md">Workpace Picture</span><br />
                                            <input type="file" class="file-box" name="workspace_picture">
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <span class="msg-md">Accommodation Picture</span><br />
                                            <input type="file" class="file-box" name="accommodation_picture">
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <textarea value="{{old("job_description")}}" name="job_description" placeholder="Job Description" class="form-control" required="" data-error="Write your message"></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>


                                <div class="col-lg-12 col-md-12">
                                    <button type="submit" class="default-btn disabled" style="pointer-events: all; cursor: pointer;">Send Request <i class="flaticon-send"></i></button>

                                    <div id="msgSubmit" class="h3 text-center hidden"></div>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <!-- End About Area -->
<script>
    function is_accommodation_availables(){
        let x = document.getElementById("is_accommodation_available").value;
        (x=="Yes") ?  document.getElementById("accommodation").style.display = "block" : document.getElementById("accommodation").style.display = "none"
    }

</script>
@endsection
