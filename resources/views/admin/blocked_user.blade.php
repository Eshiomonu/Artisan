@extends('admin.content')
@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Blocked Candidate</h1>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        @include("shared.components.alert")
        <h3 class="mb-2">Name</h3>
        <div class="mb-4">
            {{ $candidate_info->full_name }}
        </div>
        <h3 class="mb-2">Reason</h3>
        <div>
            {!!  $candidate_info->blockedCandidate[0]->message !!}
        </div>
    </div>
@endsection
