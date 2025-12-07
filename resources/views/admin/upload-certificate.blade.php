@extends('admin.content')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Upload Certificate</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item"><a href="">Dashboard</a></li>
            <li class="item">Upload Certificate</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">
        <h3>Upload Certificate</h3>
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
        <form method="post" action="{{route('admin.candidate.certificate.save')}}" enctype="multipart/form-data"  role="form">
            {{ csrf_field() }}
            <input type="hidden" name="identity" value="{{ $identity }}">
            <div class="row">
                <div class="col-lg-12">
                    <div class="form-group">
                        <label>Certificate</label>
                        <input type="file" name="certificate" class="form-control " required="true">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control " required="true">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="Select Type">Select Type</label>
                        <select name="type" id="" class="form-select">
                            <option value="employability">Select Type</option>
                            <option value="employability">Employability Certificate</option>
                            <option value="soft_skill">Soft Skill Certificate</option>
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit" class="default-btn">Upload <i class="flaticon-send"></i></button>

        </form>
    </div>

@endsection
