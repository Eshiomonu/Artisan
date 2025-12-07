@extends('admin.content')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Edit Skill Assessment</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item"><a href="">Dashboard</a></li>
            <li class="item">Edit Skill Assessment</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">
        <h3>Edit Skill Assessment</h3>



        <form method="post" action="{{route('admin.user.update-skill', $skillAssessment->identity)}}" enctype="multipart/form-data"  role="form">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" value="{{ $skillAssessment->title }}" name="title" placeholder="Enter Title" class="form-control" required="true">
                    </div>
                </div>
            </div>

            <button type="submit" class="default-btn">Update <i class="flaticon-send"></i></button>

        </form>
    </div>




@endsection
