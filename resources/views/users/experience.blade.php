@extends('shared.layouts.users')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>New Experience</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('employer.home')}}">Home</a></li>
            <li class="item"><a href="{{route('employer.job.request')}}">Dashboard</a></li>
            <li class="item">Add New Experience</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">
        <h3>New Experience</h3>

       @include("shared.components.alert")
        @if($errors->any())
            {!! implode('', $errors->all('<div>:message</div>')) !!}
        @endif
        @if(!empty($exp_id))
            <form method="post" action="{{ route('user.additional.profile.update.experience')}}"  enctype="multipart/form-data" style="color:#000000;">
                <input type="hidden" name="user_id" value="{{ $user_id }}">
                <input type="hidden" name="experience_id" value="{{ $exp_id->id }}">
        @else
            <form method="post" action="{{ route('user.additional.profile.update.save')}}"  enctype="multipart/form-data" style="color:#000000;">
        @endif
            {{ csrf_field() }}
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Employer</label>
                        <input value="{{ $exp_id->title ?? "" }}" type="text" class="form-control" placeholder="Employer Here" name="title">
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Role</label>
                        <input value="{{ $exp_id->purpose  ?? "" }}" type="text" class="form-control" placeholder="Role" name="role">
                    </div>
                </div>

                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Start Year</label>
                        <input  value="{{ $exp_id->start_year  ?? "" }}" type="text" class="form-control" placeholder="Start Year" name="start_year">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>End Year</label>
                        <input  value="{{ $exp_id->end_year  ?? "" }}" type="text" class="form-control" placeholder="End Year" name="end_year">
                    </div>
                </div>


                <div class="col-xl-6 col-lg-6 col-md-6">
                    <div class="form-group">
                        <label>Phone</label>
                        <input value="{{ $exp_id->phone  ?? "" }}" type="text" class="form-control" placeholder="Phone" name="phone">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6">
                    <div class="form-group">
                        <label>IG Handle</label>
                        <input  value="{{ $exp_id->ig_handle  ?? "" }}" type="text" class="form-control" placeholder="IG Handle" name="ig_handle">
                    </div>
                </div>
                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Description</label>
                        <textarea  cols="30" rows="6" placeholder="Short description..." class="form-control" name="service_description">{{ $exp_id->desc  ?? ""  }}</textarea>
                    </div>
                </div>
                <input type="hidden" name="type" value="experience">

                @if(\Illuminate\Support\Facades\Auth::user()->role == "Admin")
                    <div class="col-lg-12 col-md-12">
                        <div class="form-check my-4">
                            <input name="verified" class="form-check-input" type="checkbox" value="1" id="verified">
                            <label class="form-check-label" for="verified">
                                Verified
                            </label>
                        </div>
                    </div>
                @endif
                <div class="col-lg-12 col-md-12">
                    <button type="submit" class="default-btn">Submit <i class="flaticon-send"></i></button>
                </div>
            </div>
        </form>

        <div class="manage-jobs-box">
            <div class="manage-jobs-table table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Employer</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>IG Handle</th>
                        <th>Verified</th>
                        <th>Year</th>
                        <th>Action</th>
                    </tr>
                    </thead>

                    <tbody>

                    @foreach($experience as $row)
                        <tr>
                            <td>{{$row->title}}</td>
                            <td>{{$row->purpose}}</td>
                            <td>{{$row->phone}}</td>
                            <td>{{$row->ig_handle}}</td>
                            <td>
                                @if($row->verified == 1)
                                    Verified
                                @else
                                    Unverified
                                @endif
                            </td>
                            <td>{{$row->start_year}} - {{$row->end_year}}</td>

                            <td>
                                <ul class="option-list">
                                    <li class="pl-4"><a href="{{ route("admin.user.edit-experience", [ "user_id" => $user_id, "exp_id" => $row->id ]) }}" class="option-btn d-inline-block" style="padding-left: .5rem" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Experience" ><i class="ri-pencil-line"></i></a></li>

                                </ul>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- End Post a New Job Area -->


@endsection
