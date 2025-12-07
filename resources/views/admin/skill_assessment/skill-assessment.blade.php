@extends('admin.content')
@section('content')

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Skill Assessments </h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item">Skill Assessments</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <div class="manage-jobs-table">

            @if(session('error'))
                <div class="notification-alert alert alert-danger alert-dismissible fade show" role="alert">
                    {{session('error')}}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            @endif

            @if(session('response'))
                <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                    {{session('response')}}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            @endif

            <div class="d-flex justify-content-between">
                <h3>Skill Assessments</h3>
                <a href="{{route('admin.user.add-skill')}}" class="default-btn">Add Skill Assessment <i class="ri-add-line"></i></a>
            </div>
            <div class="manage-jobs-table table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($skillAssessment as $key => $row)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $row->title }}</td>
                            <td>{{ ($row->skill_type == "SS") ? "Soft Skill" : "Technical Skill" }}</td>
                            <td>
                                <div class="option-list">
                                    <li>
                                        <a href="{{route('admin.user.edit-skill', $row->identity)}}" style="padding-left: .5rem" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top"title="Edit Skill Assessment"  type="submit">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                    </li>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- End Manage Jobs Area -->

@endsection
