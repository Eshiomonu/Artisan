@extends('admin.content')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Create Employer</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item"><a href="">Dashboard</a></li>
            <li class="item">Create Employer</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">
        <h3>Create Employer</h3>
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
        @if($errors->any())
            <ul class="bg-danger text-white">
                {!! implode('', $errors->all('<li>:message</li>')) !!}
            </ul>
        @endif
        <form method="post" action="{{route('admin.employer.mgt.save')}}" enctype="multipart/form-data"  role="form">
            {{ csrf_field() }}
            <h4>YOUR PERSONAL DETAILS</h4>
            <input type="hidden" name="Role" value="Artisan" class="form-control" required="false">

            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>FullName</label>
                        <input type="text" name="fullname" placeholder="Enter FirstName and Last Name" class="form-control" required="true">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="Enter Email Address: someone@example.com" class="form-control " required="true">
                    </div>
                </div>
                <div class="col-lg-6 form-margin">
                    <div class="form-group">
                        <label>Confirm Email Address</label>
                        <input type="text" name="email2" placeholder="Re-Enter Email Address: someone@example.com" required="false" class="form-control">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label>Password</label>

                        <input type="password" name="password" placeholder="Enter Password" class="form-control" required="true">
                    </div>
                </div>

                <div class="col-lg-4 form-margin">
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Retype Password" required="true" class="form-control">
                    </div>
                </div>

                <div class="col-lg-4 form-margin">
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" placeholder="Enter Phone Number" required="true" class="form-control">
                    </div>
                </div>
            </div>
            <div class="row">
{{--                <div class="col-lg-6 form-margin">--}}
{{--                    <div class="form-group">--}}
{{--                        <label>Date Of Birth</label>--}}
{{--                        <input type="text" name="DateOfBirth" required="true" class="form-control">--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="col-lg-6 form-margin">
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" id="" class="form-control">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-6 ">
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
            <button type="submit" class="default-btn">CREATE <i class="flaticon-send"></i></button>
        </form>
    </div>



@endsection
