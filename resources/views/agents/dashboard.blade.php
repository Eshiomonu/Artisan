@extends('shared.layouts.users')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Dashboard</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('employer.home')}}">Home</a></li>
            <li class="item"><a href="{{route('employer.job.request')}}">Dashboard</a></li>
        </ol>
    </div>

    <style>
        /* Basic styling for the body */
        .stats-fun-fact-box{
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        /* Styling for the panel */
        .panel {
            width: 100%;
            max-width: 100%;
            background-color: white;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        /* Panel header styling */
        .panel-header {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        /* Panel content styling */
        .panel-content {
            font-size: 16px;
            color: #555;
        }

        /* Panel footer styling */
        .panel-footer {
            text-align: right;
            margin-top: 20px;
            font-size: 14px;
            color: #888;
        }
        .link{
            margin-right: 20px;
        }
        .ri-file-copy-line{
            cursor: pointer;
        }
    </style>

    <div class="agent">
        <div class="d-flex mb-3">
            <div class="mr-3 link">
                <div>
                    <span>Your Registration Link: </span>
                    <a href="http://{{ $hostname }}/register/artisan/?code={{$code}}" target="_blank" id="content">http://{{ $hostname }}/register/artisan/?code={{$code}}</a>
                </div>
                <div>Referral Code: {{$code}}</div>
            </div>
            <div class="ml-3">
                <i class="ri-file-copy-line" id="copyButton"></i>
            </div>
        </div>
        <!-- End Breadcrumb Area -->
        <div class="row">
{{--            <div class="col-lg-3 col-md-6 col-sm-6">--}}
{{--                <div class="stats-fun-fact-box">--}}
{{--                    <div class="icon-box">--}}
{{--                        <i class="ri-briefcase-line"></i>--}}
{{--                    </div>--}}
{{--                    <span class="sub-title">Posted Jobs</span>--}}
{{--                    <h3>{{ $jobPosted }}</h3>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="col-lg-3 col-md-6 col-sm-6">--}}
{{--                <div class="stats-fun-fact-box"  style="background-color: #36bdff;">--}}
{{--                    <div class="icon-box">--}}
{{--                        <i class="ri-briefcase-line"></i>--}}
{{--                    </div>--}}
{{--                    <span class="sub-title">Today's Jobs</span>--}}
{{--                    <h3>{{ $todayTobPosted }}</h3>--}}
{{--                </div>--}}
{{--            </div>--}}
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="stats-fun-fact-box"  style="background-color: #43a063;">
                    <div class="icon-box">
                        <i class="ri-briefcase-line"></i>
                    </div>
                    <span class="sub-title">All Candidate(s)</span>
                    <h3>{{ $candidateRegistered }}</h3>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="stats-fun-fact-box"  style="background-color: #a06b43;">
                    <div class="icon-box">
                        <i class="ri-briefcase-line"></i>
                    </div>
                    <span class="sub-title">Registered Today</span>
                    <h3>{{ $todayCandidateRegistered }}</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="panel panel-default mt-4">
                    <div class="panel-body">
                        <h4 class="mb-4">Recent Candidates</h4>
                        <div class="table">
                            <table class="table table-hovered">
                                <thead>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Date Registered</th>
                                </thead>
                                <tbody>
                                    @foreach($recentCandidateRegistered as $recentCandidate)
                                        <tr>
                                            <td>{{ $recentCandidate->users->full_name ?? "" }}</td>
                                            <td>{{ $recentCandidate->users->email ?? "" }}</td>
                                            <td>
                                                @if(optional($recentCandidate->users)->status == 1 )
                                                    Active
                                                @else
                                                    Not Active
                                                @endif
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($recentCandidate->users->created_at ?? "")->format("d M, Y") }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Get the button and content div
        const copyButton = document.getElementById('copyButton');
        const contentDiv = document.getElementById('content');

        // Add click event listener to the button
        copyButton.addEventListener('click', () => {
            // Create a range and selection to copy the content
            const range = document.createRange();
            range.selectNode(contentDiv);

            // Remove any existing selections
            window.getSelection().removeAllRanges();

            // Add the new range to the selection
            window.getSelection().addRange(range);

            // Try to execute the copy command
            try {
                document.execCommand('copy');
                alert('Content copied to clipboard!');
            } catch (err) {
                console.error('Failed to copy:', err);
            }

            // Clear the selection after copying
            window.getSelection().removeAllRanges();
        });
    </script>
@endsection
