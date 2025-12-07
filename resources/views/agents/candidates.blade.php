@extends('shared.layouts.users')
@section("title", "Jobs")
@section('content')
    <style>
        #title{
            width: 2px !important;
        }
        .option-list a{
            background-color:  #ffa836 !important;
        }
        a.btn{
           background:  #ffa836 !important;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Candidates</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Candidates</li>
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

        <div class="manage-jobs-table table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Date of Reg.</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                    @foreach($candidates as $candidate)
                        <tr>
                            <td>{{ $candidate->users->full_name }}</td>
                            <td>{{ $candidate->users->gender }}</td>
                            <td>{{ $candidate->users->status == 1 ? "Active" : "Not Active" }}</td>
                            <td>{{ \Carbon\Carbon::parse($candidate->users->created_at)->format("d M, Y") }}</td>
                            <td>
                                <a href="{{ route("agent.candidate.view", ["identity" => $candidate->users->identity])  }}" class="btn btn-sm text-white">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- End Manage Jobs Area -->

@endsection
