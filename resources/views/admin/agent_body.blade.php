
@foreach($agents as $key => $agent)
    <tr>
        <td>{{ $key + 1 }}</td>
        <td>{{ $agent->full_name }}</td>
        <td>{{$agent->agent_candidates_in_range_count ?? 0}}</td>
{{--        <td>{{$agent->interviewed_job_seekers_in_range_count ?? 0}}</td>--}}
{{--        <td>{{$agent->approved_job_seekers_in_range_count  ?? 0}}</td>--}}
{{--        <td>{{$agent->screened_job_seekers_in_range_count  ?? 0}}</td>--}}
{{--        <td>{{$agent->applied_job_seekers_in_range_count  ?? 0}}</td>--}}
{{--        <td>{{$agent->rejected_job_seekers_in_range_count  ?? 0}}</td>--}}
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
