@extends('shared.layouts.admin')
@section("title", "Candidate Reviews")
@section('content')
    <style>
        table.table{
            width: 150%;
        }
        .review-box button{
            margin: 0px;

        }
        .table td, .table th{
            padding-left: 2rem;
            padding-right: 2rem;
        }
        .widen-review-column{
            width: 60% !important;
        }
        .widen-date-column{
            width: 15% !important;
        }
    </style>

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Candidate Reviews</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{'/'}}">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Candidate Reviews</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <div class="my-profile-bo">
        @if(Session::has("message"))
            <div class="alert alert-success mt-4">{{ Session::get("message") }}</div>
        @endif
        <h3>Candidates' Reviews</h3>
        <div class="review-box table-responsive">

            <table class="table">
                <thead>
                <th>#</th>
                <th>Candidates' Name</th>
                <th>Employers' Name</th>
                <th>Interviewed</th>
                <th class="widen-review-column">Review</th>
                <th>State</th>
                <th class="widen-date-column">Date</th>
                <th>Action</th>
                </thead>
                <tbody>
                @foreach($customer_rating as $key => $row)
                    <tr>
                        <td>{{ $key }}</td>
                        <td><a href="{{ url("user/". $row->user_id) }}" target="_blank"> {{ \App\Models\User::where("identity", $row->user_id)->value("full_name")  }}</a> </td>
                        <td>{{ $row->fullname }}</td>
                        <td>
                            @if(!empty($row->interviewed))
                                @if($row->interviewed == 1)
                                    Yes
                                @elseif($row->interviewed == 0)
                                    No
                                @endif
                            @endif
                        </td>
                        <td class="widen-review-column">{{ $row->review }}</td>
                        <td>
                            @if($row->approved == 1)
                                Active
                            @else
                                Inactive
                            @endif
                        </td>
                        <td class="widen-date-column">{{ \Carbon\Carbon::parse($row->created_at)->format("d M, Y") }}</td>
                        <td>
                            <div class="d-flex">
                                <form method="post"  action="{{ route("admin.candidate.reviews.accept-review") }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $row->user_id }}">
                                    <input type="hidden" name="approved" value="1">
                                    <input type="hidden" name="email" value="{{ $row->email }}">
                                    <button type="submit" class="btn btn-sm btn-success">Activate</button>
                                </form>
                                <form  method="post" action="{{ route("admin.candidate.reviews.decline-review") }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $row->user_id }}">
                                    <input type="hidden" name="approved" value="0">
                                    <input type="hidden" name="email" value="{{ $row->email }}">
                                    <button type="submit" class="btn btn-sm btn-danger">Deactivate</button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>
@endsection
