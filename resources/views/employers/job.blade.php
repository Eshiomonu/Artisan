@extends('shared.layouts.users')
@section('content')
    <style>
        #title{
            width: 2px !important;
        }
        .option-list a{
            background-color:  #ffa836 !important;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Jobs</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Jobs</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        @if(session('response'))
            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                {{session('response')}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        @endif

        <div class="others-options d-flex align-items-center">
            <div class="option-item">
                <a href="{{ route("employer.job.request") }}" class="default-btn">Post A Job <i class="flaticon-plus"></i></a>
{{--                <a href="{{ url("employer.job.request") }}" class="default-btn" data-bs-toggle="modal" data-bs-target="#exampleModal1">Post A Job <i class="flaticon-plus"></i></a>--}}
                <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Kindly choose a package to continue with this job post
                            </div>
                            <div class="modal-footer">
{{--                                        <a href="{{route('employer.job.request')}}" class="btn btn-warning">Continue to job post</a>--}}
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <a href="{{ url("pricing") }}" class="btn btn-primary">Select Package</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br />
        <div class="manage-jobs-table table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th id="title">Job Title</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>

                @foreach($jobs as $row)
                    <tr>
                        <td><span>{{$row->job_title}}</span></td>
                        <td>@if($row->status == 1)
                                <span>Active</span>
                                @else
                            <span>InActive</span>
                                @endif

                        </td>
                        <td>
                            <ul class="option-list">
                                <li><a href="{{url('employer/jobs/request/'.$row->id)}}" class="btn btn-sm text-white" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Job" >Edit</a></li>
                                <li><a href="{{url('employer/jobs/applicants/'.$row->id)}}" target="_blank" class="btn btn-sm text-white"  data-bs-toggle="tooltip" data-bs-placement="top" title="Screened Applicants">View Candidates</a></li>
                                <li><a href="{{url('job/' .$row->url)}}" target="_blank" class="btn btn-sm text-white"  data-bs-toggle="tooltip" data-bs-placement="top" title="View Job">View Job</a></li>
                                <li>
                                    @if($row->invoice_id != 0)
                                        <a href="{{route('index.pricing', ["jobId" => $row->identity])}}" target="_blank" class="btn btn-sm text-white"  data-bs-toggle="tooltip" data-bs-placement="top" title="Pay Now">Pay Now</a></li>
                                    @endif

                            </ul>
                        </td>

                    </tr>
                @endforeach


                </tbody>
            </table>
        </div>
    </div>
    <!-- End Manage Jobs Area -->

@endsection
