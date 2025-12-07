@extends('shared.layouts.users')
@section('content')

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Jobs</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{ url("user/dashboard") }}">Home</a></li>
            <li class="item"><a href="{{url("user/dashboard")}}">Dashboard</a></li>
            <li class="item">Jobs</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <h3>Jobs</h3>

        <div class="manage-jobs-table table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Status</th>
                    <th>Action</th>


                </tr>
                </thead>

                <tbody>

                @foreach($jobs as $key =>$row)
                    <tr>
                        <td>
                            <h5>{{$key+1}}</h5>

                        </td><td>
                            <h5>{{$row->job_title}}</h5>

                        </td>

                        <td><p>{{$row->industry}}</p></td>

                        <td>
                            <p>
                                @if($row->approved == 0)
                                    Pending
                                @elseif($row->approved == 1)
                                    Interviewing
                                @elseif($row->approved == 2)
                                    Rejected
                                @elseif($row->approved == 4)
                                    Job Completed
                                @else
                                    Employed
                                @endif
                            </p>
                        </td>
                        <td>
                            <?php
                                $message = "Hi $row->name, My name is ". \Illuminate\Support\Facades\Auth::user()->full_name .". I applied for a $row->job_title role in $row->industry posted on ". \Carbon\Carbon::parse($row->created_at)->format("d M, Y").".  If the job is still available, I would like to know if I can be considered. Thank you.";
                            ?>
                            <a href="{{url('job/'.$row->job_url)}}" class="btn btn-sm text-white"  style="background-color: #ffa836 !important;"  target="_blank">View Job</a>
                            <a href="{{ \App\Models\Recruiters::where("id", $row->recruiter_id)->value("url") . "?text=" . $message   }}" class="btn btn-sm text-white"  style="background-color: #ffa836 !important;"  target="_blank">Chat With Us</a>
{{--                            <a href="{{ url("/employer/profile/" . $row->identity) }}"   style="background-color: #ffa836 !important;" class="btn btn-sm text-white" target="_blank">View Employer</a>--}}
                        </td>
                    </tr>
                @endforeach


                </tbody>
            </table>
        </div>
    </div>
    <!-- End Manage Jobs Area -->

@endsection
