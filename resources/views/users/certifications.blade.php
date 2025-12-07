@extends('shared.layouts.users')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Certifications</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('employer.home')}}">Home</a></li>
            <li class="item"><a href="{{route('employer.job.request')}}">Dashboard</a></li>
            <li class="item">Add New Award</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">
        @if(session('response'))
            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                {{session('response')}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        @endif

        <div class="manage-jobs-box">
            <div class="manage-jobs-table table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Certifications</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($award as $row)
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/'. $row->certificate) }}" alt="Certificate Image" width="100"></td>
                                <td>
                                    <ul class="option-list">
{{--                                        <li><button class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Certificate" type="button"><i class="ri-delete-bin-line"></i></button></li>--}}
                                        <li><a href="{{ asset('storage/'. $row->certificate) }}" target="_blank" class="option-btn d-inline-block" style="padding-left: .5rem;" data-bs-toggle="tooltip" data-bs-placement="top" title="Download Certificate" type="button"><i class="ri-file-download-line"></i></li>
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
