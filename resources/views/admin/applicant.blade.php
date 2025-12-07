@extends('admin.content')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>All Applicant</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item"><a href="">Dashboard</a></li>
            <li class="item">All Applicant</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <div class="all-applicants-box">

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
{{--        <h2>Recent Applicants</h2>--}}

        <div class="post-a-new-job-box" style="margin-bottom: 0px;">
            @if(Session::has("response"))
                <div class="alert alert-success">{{ Session::get("response") }}</div>
            @endif
            <form method="get" action="{{ route('admin.user.business.applicant')}}" enctype="multipart/form-data"
                  style="color:#000000;">
                <div class="d-flex">
                    <div class="form-group flex-grow-1">

                        <input type="text" name="search" class="form-control"
                               placeholder="Type Email/Name/Phone" required="true">
                        @if ($errors->has('search'))
                            <div class="alert alert-info">
                                <strong>{{ $errors->first('search') }}</strong>
                            </div>
                        @endif
                    </div>
                    <div class="option-item">
                        <button class="default-btn">Search<i class="ri-search-line"></i></button>
                    </div>
                </div>
            </form>
        </div>

            <a href="{{ url("admin/secure/client/email?id=" .  $id) }}" class="default-btn">Done</a>
        <div class="row">
                <?php
                    $service = [];
                    $service = $job_applicant;
                ?>
                @include('shared.util.applicant')
        </div>
    </div>



@endsection
