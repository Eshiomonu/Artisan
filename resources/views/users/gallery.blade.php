@extends('shared.layouts.users')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Work Picture</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('employer.home')}}">Home</a></li>
            <li class="item"><a href="{{route('employer.job.request')}}">Dashboard</a></li>
            <li class="item">Add Work Picture</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">

        <!-- Display errors for file uploads -->
        @if($errors->any())
            {!! implode('', $errors->all('<div class="alert alert-danger mx-3 mt-4"><div>:message</div></div>')) !!}
        @endif
        @if(session('response'))
            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                {{session('response')}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        @endif
        @if(Session::has("response"))
            <div class="alert alert-success mx-4 mt-4">
                {{ Session::get("response") }}
            </div>
        @endif
        @if(Session::has("error"))
            <div class="alert alert-danger mx-4 mt-4">
                {{ Session::get("error") }}
            </div>
        @endif

        <form method="post" action="{{ route('user.profile.gallery.save')}}"  enctype="multipart/form-data" style="color:#000000;">
            {{ csrf_field() }}
            <div class="row">


                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Work Picture </label>
                        <input type="file" class="form-control" placeholder="Service Title Here"  multiple name="workPhotos[]">
                        <input type="hidden" name="home" value="home">
                        <div>
                            You can select multiple files
                        </div>
                    </div>
                </div>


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
                    <th>Image</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>

                @foreach($workPhotos as $workPhoto)
                    <tr>
                        <td>
                            <img src="{{ asset("storage/". $workPhoto->photos) }}" class="img-responsive rounded" style="width: 50px;">
                        </td>

                        <td>
                            <ul class="option-list">

                                    <li><button class="option-btn d-inline-block" data-bs-toggle="modal" data-bs-target="#staticBackdrop{{ $workPhoto->identity }}" data-bs-placement="top" title="Delete Application" type="submit"><i class="ri-delete-bin-line"></i></button></li>
                                    <!-- Button trigger modal -->
                                    <!-- Modal -->
                                <form action="{{ route("workPhoto.delete") }}" method="post">
                                    @csrf
                                    <input type="hidden" name="identity" value="{{ $workPhoto->identity }}"  id="">

                                    <div class="modal fade" id="staticBackdrop{{ $workPhoto->identity }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete this item?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit"  class="btn btn-danger">Delete</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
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
