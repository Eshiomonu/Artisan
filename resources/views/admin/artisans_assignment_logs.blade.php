@extends('admin.content')
@section('content')
    <style>
        .badges, .badge-secondary{
            display: block !important;
            padding: .2rem 0rem .2rem 1rem;
            border-radius: .5rem;
            font-size: 14px;
            width: 100px;
        }
        .violet{
            background-color: #b712b7;
            color: white;
        }
        .orange{
            background-color: orange;
            color: black;
        }
        .blue{
            background-color: #4747ef;
            color: white;
        }
        .red{
            background-color: #f32f2f;
            color: white;
        }
        .green{

            background-color: green;
            color: white;
        }
        .blue-green{

            background-color: #73a89a;
            color: white;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Candidate's Log</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item">Job Placements History</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <h3>Candidate's Log</h3>
        <table class="table mt-4">
            <thead>
            <th>Candidate's Name</th>
            <th>Employer's Company Name</th>
            <th>Job Title</th>
            <th>Job Status</th>
            <th>Date</th>
            </thead>
            <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ $log->artisan->full_name }}</td>
                    <td>{{  $log->jobs->industry  }}</td>
                    <td>{{  $log->jobs->job_title }}</td>
                    <td>
                        <a href="{{ url("admin/secure/user/applicant/" .  $log->job_id) }}">

                            @if($log->approved == 0)
                                <span class="badges violet">Applied</span>
                            @elseif($log->approved == 1)
                                <span class="badges blue">Screened</span>
                            @elseif($log->approved == 2)
                                <span class="badges red">Rejected</span>
                            @elseif($log->approved == 4)
                                <span class="badges ash">Interviewed</span>
                            @elseif($log->approved == 5)
                                <span class="badges ash">Hired</span>
                            @elseif($log->approved == 6)
                                <span class="badges red">Disqualified</span>
                            @else
                                Nothing here
                            @endif
                        </a>
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($log->created_at)->format("d M, Y") }}
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
