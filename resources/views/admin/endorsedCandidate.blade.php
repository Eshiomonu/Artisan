@extends('admin.content')
@section('content')

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Endorsed Candidates</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <div class="d-flex justify-content-between">
            <h3>Endorsed Candidates</h3>
        </div>
        <table class="table mt-4">
            <thead>
            <th>Full Name</th>
            <th>Skills</th>
            <th>Endorsement</th>
            <th>Action</th>
            </thead>
            <tbody>
                @foreach($skillAssessmentAverage as $average)
                    <tr>
                        <td>{{ $average->user->full_name }}</td>
                        <td>{{ $average->artisansAssignedSkills->skills }}</td>
                        <td>{{ $average->average }}</td>
                        <td><a href="{{ url("user/" . $average->user->identity) }}" target="_blank"><i class="ri-eye-line"></i></a> </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
