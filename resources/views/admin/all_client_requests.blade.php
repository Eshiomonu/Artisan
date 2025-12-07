@extends('shared.layouts.users')
@section('content')

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Client Requests</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item"><a href="#l">Client Requests</a></li>

        </ol>
    </div>
    <!-- End Breadcrumb Area -->


    @if(session('msg'))
        <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
            {{session('msg')}}
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div>
    @endif

    <div class="manage-jobs-table table-responsive table">
        <table class="table table-bordered table-striped" id="table">
            <thead>
            <tr>
                <td>#</td>
                <td>Candidate's Name</td>
                <td>Candidate's Phone</td>
                <td>Client's Name</td>
                <td>Client's Phone</td>
                <td>Client's Email</td>
                <td>Date</td>
            </tr>
            </thead>
            <tbody>
                @foreach($client_requests as $key => $client_request)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><a href="{{ url("user/". \App\Models\User::where("id", $client_request->candiate_id)->value("identity")) }}">{{ \App\Models\User::where("id", $client_request->candiate_id)->value("full_name")}}</a> </td>
                        <td>{{$client_request->candidate_phone}}</td>
                        <td>{{$client_request->client_name}}</td>
                        <td>{{$client_request->client_email}}</td>
                        <td>{{$client_request->client_phone}}</td>
                        <td>{{ \Carbon\Carbon::parse($client_request->created_at)->format("d M, Y") }}</td>
                    </tr>

                @endforeach
            </tbody>
        </table>
    </div>
@endsection
