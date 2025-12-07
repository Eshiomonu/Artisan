@extends('admin.content')
@section('content')

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Survey Report</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item">Survey Report</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <h3>Survey Report</h3>

        <div class="manage-jobs-table table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Employer</th>
                    <th>Satisfied With Delivery</th>
                    <th>Not Satisfied Message</th>
                    <th>Accuracy With Delivery</th>
                    <th>Status Of Delivery</th>
                    <th>Satisfied With Candidate</th>
                    <th>Resume And Skills</th>
                    <th>Satisfied With Customer</th>
                    <th>Recommend Services</th>
                </tr>
                @foreach($surveys as $survey)
                    <tr>
                        <th>{{$survey->survey->full_name}}</th>
                        <th>{{$survey->satisfied_with_delivery}}</th>
                        <th>{{$survey->not_satisfied_message}}</th>
                        <th>{{$survey->accuracy_with_delivery}}</th>
                        <th>{{$survey->status_of_delivery}}</th>
                        <th>{{$survey->satisfied_with_candidate}}</th>
                        <th>{{$survey->resume_and_skills}}</th>
                        <th>{{$survey->satisfied_with_customer}}</th>
                        <th>{{$survey->recommend_services}}</th>
                    </tr>
                @endforeach
                </thead>

                <tbody>
                </tbody>
            </table>
        </div>
    </div>
@endsection
