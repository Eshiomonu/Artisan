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
</style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Job Placement</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item">Job Placements History</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <h3>Job Placements History</h3>
        <table class="table mt-4">
            <thead>
            <th>Candidate's Name</th>
            <th>Employer's Company Name</th>
            <th>Job Title</th>
            <th>Job Status</th>
            </thead>
            <tbody>
            @foreach($merging as $merg)
                <tr>
                    <td>{{ \App\Models\User::where("id", $merg->user_id)->value("full_name")  }}</td>
                    <td>{{ \App\Models\User::where("id", $merg->employer_id)->value("company_name")  }}</td>
                    <td>{{ \App\Models\EmployerJobs::where("id", $merg->job_id)->value("job_title")  }}</td>
                    <td>
                        <a href="{{ url("admin/secure/user/applicant/" .  $merg->job_id) }}">
                           
                            @if($merg->approved == 0)
                                <span class="badges violet">Pending</span>
                            @elseif($merg->approved == 1)
                                <span class="badges blue">Screened</span>
                            @elseif($merg->approved == 2)
                                <span class="badges red">Rejected</span>
                            @elseif($merg->approved == 4)
                                <span class="badges ash">Job Completed</span>
                            @else
                                <span class="badges green">Accepted</span>

                            @endif
                        </a>
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
