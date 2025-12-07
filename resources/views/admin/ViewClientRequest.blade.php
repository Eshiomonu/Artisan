@extends('admin.content')
@section('content')
    <style>
        .row{
            margin-bottom: 1.5rem;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Client Request</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item"><a href="">Dashboard</a></li>
            <li class="item">Client Request</li>
        </ol>
    </div>

    <div class="container">
        <div class="manage-jobs-box">
            <div class="row">
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Business Name', 'content' => $client_request->business_name])
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Email', 'content' => $client_request->email])
            </div>
            <div class="row">
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Monthly Renumeration Budget', 'content' => $client_request->monthly_renumeration_budget])
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Renumeration Type', 'content' => $client_request->renumeration_type])
            </div>
            <div class="row">
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Is Accommodation Available', 'content' => $client_request->is_accommodation_available])
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Phone Number', 'content' => $client_request->phone_no])
            </div>
            <div class="row">
                @include('shared.components.display_block', ['col' => 6, 'title' => 'No. of Staff', 'content' => $client_request->no_of_staff])
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Years of Experience', 'content' => $client_request->years_of_experience])
            </div>
            <div class="row">
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Working Days', 'content' => $client_request->working_days])
                @include('shared.components.display_block', ['col' => 6, 'title' => 'State', 'content' => \App\Models\NaijaStates::where("id", $client_request->states)->value("name") ])
            </div>
            <div class="row">
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Business Address', 'content' => $client_request->business_address])
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Accommodation', 'content' => $client_request->accommodation])
            </div>
            <div class="row">
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Status', 'content' => $client_request->status == 0 ? "Pending" : "Completed"])
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Workspace', 'content' => $client_request->workspace])

            </div>
            <div class="row">
                @include('shared.components.display_block', ['col' => 6, 'title' => 'Description', 'content' => $client_request->job_description])
            </div>
            @include('shared.components.display_picture', ['col' => 12, 'picture_title' => 'Workspace Image', 'image_path' => $client_request->workspace_picture])
            @include('shared.components.display_picture', ['col' => 12, 'picture_title' => 'Accommodation Image', 'image_path' => $client_request->accommodation_picture])
        </div>
    </div>
@endsection
