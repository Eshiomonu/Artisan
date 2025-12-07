@extends('shared.layouts.users')
@section('content')

    <style>
        .hidden-wrapper-xyz{
            opacity: 1;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Add Question</h1>
        <ol class="breadcrumb">
{{--            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>--}}
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Add Question</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->


    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">


{{--        @if(session('response'))--}}
            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
{{--                {{session('response')}}--}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
{{--        @endif--}}

        <form method="post" action="{{ route('profile.dp.save')}}"  enctype="multipart/form-data" style="color:#000000;">
            {{ csrf_field() }}
            <div class="row">
                <div class="hidden-wrapper-xyz" id="hidden-wrapper-xyz">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Job Category</label>
                            <select name="" id="" class="form-control">
                                <option selected>Select Job Category</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Job Title</label>
                            <input type="text" class="form-control" placeholder="Job Title Here" name="picture">
                            <input type="hidden" name="home" value="home">
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Question</label>
                            <textarea class="form-control" name="question" id="" cols="30" rows="10"></textarea>
                            <input type="hidden" name="home" value="home">
                        </div>
                    </div>
                </div>




                <div class="question-wrapper-xyz" id="question-wrapper-xyz">


                </div>

                    <div class="col-lg-12 col-md-12">
                        <div class="d-flex">
                            <button type="submit" class="default-btn me-3">Submit <i class="flaticon-send"></i></button>
                            <button type="button" name="addQuestion" class="add-question default-btn" id="addQuestionxzy">Add Question <i class="flaticon-send"></i></button>

                        </div>
                    </div>

            </div>
        </form>
    </div>


@endsection
