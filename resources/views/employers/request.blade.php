@extends('shared.layouts.users')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>All Applicants</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">All Assigned Applicants</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Applicants Area -->
    <div class="all-applicants-box">
        <h2>All Assigned Applicants  {{ isset($id) ? "for " . \App\Models\EmployerJobs::where("id", $id)->value("job_title") : ""  }}</h2>

        <div class="row">
            @include("shared.components.alert")
            @include('shared.util.applicant')

        </div>
    </div>
    <!-- Start Applicants Area -->

@endsection
