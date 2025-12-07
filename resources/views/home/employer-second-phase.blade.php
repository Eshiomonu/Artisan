@extends('home.layouts.content')
@section('content')
    <!-- Start Page Banner Area -->

    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>Hiring made fast and easy</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page Banner Area -->

    <!-- Start About Area -->
    <div class="about-area pt-100 center post-a-new-job-box">
        <div class="container col-lg-8">

            @if(session('error'))
                <div class="notification-alert-danger alert alert-danger alert-dismissible fade show" role="alert">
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
            <div class="post-a-new-job-box">


                <form method="post" action="{{ url('/employer/save')}}" enctype="multipart/form-data"
                      style="color:#000000;">
                    {{ csrf_field() }}
                    {{ method_field('POST') }}
                    <input type="hidden" name="email" value="{{ $email }}">
                    <input type="hidden" name="password" value="{{ $password }}">
                    <input type="hidden" name="phone" value="{{ $phone }}">
                    <input type="hidden" name="logo" value="{{ $logo }}">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="fullname" class="form-control"
                               placeholder="Enter Full Name" required>
                        @if ($errors->has('fullname'))
                            <div class="alert alert-info">
                                <strong>{{ $errors->first('fullname') }}</strong>
                            </div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Your Office Title (eg CEO)</label>
                        <input type="text" class="form-control" name="office_title" placeholder="Your Office Title (eg CEO)" required>

                    </div>
                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" class="form-control" name="company_name" placeholder="Your Company Name" required>

                    </div>


                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-4 ">
                                <label>Country</label>
                                <select name="country" id="country" class="form-control" required>
                                    @foreach ($countries as $row)
                                        <option  value="{{ $row->id }}">{{ $row->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-4 ">
                                <label>State</label>
                                <select name="states" id="states" class="form-control" required>

                                </select>
                            </div>

                            <div class="col-sm-4">
                                <label>City</label>
                                <input type="text" class="form-control" name="city" placeholder="" required>
                                </select>

                            </div>
                        </div>
                    </div>
                    <!-- Google Recaptcha -->

                    <div onload="disableSubmit()">
                        <input type="checkbox" name="terms" id="terms" onchange="activateButton(this)" required="true" style="width: 30px !important;">  I have read and agree to the <a href="{{route('index.terms')}}" target="_blank" style="color:#ffa836 ">terms &amp;
                            conditions</a>
                        <br><br>
                    </div>


                    <div class="row">
                        <div class="job-details-btn-box">
                            <button type="submit" class="default-btn">Submit <i class="flaticon-list-1"></i></button>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>
    <!-- End About Area -->
@endsection
