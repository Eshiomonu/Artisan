
@extends('shared.layouts.admin')
@section('content')
    <style>
        #spinner{
            display: none;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>
            Partners
        </h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item">Partners</li>
        </ol>
    </div>

    <!-- Start Dashboard Fun Fact Area -->

    <div class="manage-jobs-box">
        @if(Session::has('response'))
            <div class="alert alert-success">{{Session::get("response")}}</div>
        @endif
        <div class="manage-jobs-table table-responsive" style="margin: 0px">
            <div class="d-flex justify-content-between">
                <h2>Partners</h2>
                <div>
                    <div class="d-flex gap-2">
                        <div class="spinner-border" id="spinner" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <input type="text" id="agent_search_item" name="agent_search_item" placeholder="Name/Email">
                        <input type="text" id="startDatepicker" placeholder="Start Date">
                        <input type="text" id="endDatepicker" placeholder="End Date">
                        <button class="btn btn-primary" id="search">Search</button>

                    </div>
                </div>
            </div>
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>
                        #
                    </th>
                    <th>
                        Name
                    </th>
                    <th>
                        No. of Cand.
                    </th>
{{--                    <th>--}}
{{--                        Interviewed--}}
{{--                    </th>--}}
{{--                    <th>--}}
{{--                        Hired--}}
{{--                    </th>--}}
{{--                    <th>--}}
{{--                        Screened--}}
{{--                    </th>--}}
{{--                    <th>--}}
{{--                        Applied--}}
{{--                    </th>--}}
{{--                    <th>--}}
{{--                        Rejected--}}
{{--                    </th>--}}
                    <th>
                        Status
                    </th>
                    <th>
                        Type of Partnership
                    </th>
                    <th>
                        Bus. Name
                    </th>
                    <th>
                        Email
                    </th>
                    <th>
                        Phone
                    </th>
                    <th>
                        Profile Image
                    </th>
                    <th>
                        ID Card
                    </th>
                    <th>
                        Date of Reg.
                    </th>
                    <th>
                        Action
                    </th>
                </tr>
                </thead>
                <tbody id="agents">
                @foreach($agents as $key => $agent)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $agent->full_name }}</td>
                       <td>{{$agent->agent_candidates_count ?? 0}}</td>
                        <td>{{$agent->approved_5_count ?? 0}}</td>
                       <td>  {{ $agent->approved_job_seekers_jobs_count}}</td>
                       <td>  {{ $agent->screened_job_seekers_jobs_count}}</td>
                       <td>  {{ $agent->applied_job_seekers_jobs_count}}</td>
                       <td>  {{ $agent->rejected_job_seekers_jobs_count}}</td>

                       <td>
                           @if($agent->status == 1)
                               <img class="status" style="height: 15px; width: 15px;" src="{{ asset('assets/images/check.png') }}" alt="Active">
                           @else
                               <!-- You can add an alternative image or leave it empty -->
                           @endif

                       </td>
                       <td>
                           {{ $agent->agent_link->partnership ?? "" }}
                       </td>
                       <td>{{ $agent->company_name }}</td>
                       <td>{{ $agent->email }}</td>
                       <td>{{ $agent->phone }}</td>
                       <td>
                           <a href="{{ asset('storage/'.$agent->profile_image) }}" target="_blank">Profile Image</a>
                       </td>
                       <td>
                           @foreach($agent->agentIdentification as $item)
                               <a href="{{ asset('storage/'.$item->identification) }}" target="_blank">ID Card</a>
                           @endforeach
                       </td>
                       <td>{{ \Carbon\Carbon::parse($agent->created_at)->format("d M, Y")  }}</td>
                       <td>

                           <ul class="option-list">
                               <li>
                                   <a href="{{ route("admin.agent.candidate.view", ["identity" => $agent->identity])  }}" data-toggle="tooltip" data-bs-toggle="tooltip" data-bs-placement="top" title="View Candidates">
                                       <i class="ri-arrow-up-circle-fill"></i>
                                   </a>
                               </li>
                               <li>
                                   <a href="{{ route("admin.agent.jobs", ["identity" => $agent->identity])  }}" data-toggle="tooltip" data-bs-toggle="tooltip" data-bs-placement="top" title="View Jobs">
                                       <i class="ri-anticlockwise-line"></i>
                                   </a>
                               </li>
                               <li data-toggle="tooltip" data-bs-toggle="tooltip" data-bs-placement="top" title="Activate Agent">
                                   <a href="{{ route("admin.agent.accept", ["identity" => $agent->identity])  }}"  data-bs-toggle="modal" data-bs-target="#exampleModal{{ $agent->identity }}" >
                                       <i class="ri-ink-bottle-line"></i>
                                   </a>
                               </li>
                               <li  data-toggle="tooltip" data-bs-toggle="tooltip" data-bs-placement="top" title="Block Agent">
                                   <a href="{{ route("admin.agent.block", ["identity" => $agent->identity])  }}" data-bs-toggle="modal" data-bs-target="#exampleModal2{{ $agent->identity }}" >
                                       <i class="ri-login-box-line"></i>
                                   </a>
                               </li>
                               <li  data-toggle="tooltip" data-bs-toggle="tooltip" data-bs-placement="top" title="Unblock Agent">
                                   <a href="{{ route("admin.agent.unblock", ["identity" => $agent->identity])  }}" data-bs-toggle="modal" data-bs-target="#exampleModal3{{ $agent->identity }}" >
                                       <i class="ri-pencil-ruler-fill"></i>
                                   </a>
                               </li>
                           </ul>

                       </td>
                   </tr>

                   <!-- Modal -->
                   <div class="modal fade" id="exampleModal{{ $agent->identity }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                       <div class="modal-dialog">
                           <div class="modal-content">
                               <div class="modal-header">
                                   <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                               </div>
                               <div class="modal-body">
                                   Are you sure you want to Activate this Agent
                               </div>
                               <div class="modal-footer">
                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                   <a href="{{ route("admin.agent.accept", ["identity" => $agent->identity])  }}"  class="btn btn-primary" >
                                       Yes
                                   </a>
                               </div>
                           </div>
                       </div>
                   </div>

                   <!-- Modal -->
                   <div class="modal fade" id="exampleModal2{{ $agent->identity }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                       <div class="modal-dialog">
                           <div class="modal-content">
                               <div class="modal-header">
                                   <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                               </div>
                               <div class="modal-body">
                                   Are you sure you want to Block this Agent
                               </div>
                               <div class="modal-footer">
                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                   <a href="{{ route("admin.agent.block", ["identity" => $agent->identity])  }}"  class="btn btn-danger" >
                                       Yes
                                   </a>
                               </div>
                           </div>
                       </div>
                   </div>

                   <!-- Modal -->
                   <div class="modal fade" id="exampleModal3{{ $agent->identity }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                       <div class="modal-dialog">
                           <div class="modal-content">
                               <div class="modal-header">
                                   <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                               </div>
                               <div class="modal-body">
                                   Are you sure you want to unblock this Agent
                               </div>
                               <div class="modal-footer">
                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                   <a href="{{ route("admin.agent.unblock", ["identity" => $agent->identity])  }}"  class="btn btn-danger" >
                                       Yes
                                   </a>
                               </div>
                           </div>
                       </div>
                   </div>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- End Dashboard Fun Fact Area -->


@endsection
