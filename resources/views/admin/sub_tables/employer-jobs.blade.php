
@foreach($jobs as $row)
    <tr>
        <td>
            {{$row->firstname}}

        </td>
        <td>
            {{$row->industry}}

        </td>
        <td>{{$row->email}}</td>
        <td>{{$row->office_address}}</td>
        <td>

            @if(isset($row->name))
                {{ $row->name ?? null }}
            @else
                {{$row->recruiters->name}}
            @endif
        </td>
        <td>
            @if($row->closed == 0)
                <img class="status" src="{{ asset("assets/images/close.png") }}" alt="">
            @else
                <img class="status" src="{{ asset("assets/images/check.png") }}" alt="">
            @endif
        </td>
        <td>
            @if($row->status == 1)
                <img class="status" src="{{ asset("assets/images/check.png") }}" alt="">
            @else
                <img class="status" src="{{ asset("assets/images/close.png") }}" alt="">
            @endif
        </td>
        <td>{{$row->job_title}}</td>
        <td>
            <a href="{{url('job/'.$row->url)}}" target="_blank"><i class="ri-eye-line"></i></a>
            <a href="{{ route("admin.user.business.applicants", $row->id) }}"><i class="ri-eye-2-line"></i></a>
            <a href="{{ route("admin.user.assigned.applicants", $row->id) }}"><i class="ri-ticket-line"></i></a>
        </td>
        <td>
            <ul class="option-list">
                <li>
                    <form action="{{route('employer.job.assign-recruiter')}}" method="post" class="login">
                        {{ csrf_field() }}
                        <input type="hidden" name="id" value="{{$row->id}}"  />
                        <button class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Assign a Recruiter" type="submit">
                            <i class="ri-shape-line"></i>
                        </button>
                    </form>
                </li>
{{--                <li>--}}
{{--                    <a href="{{ route("admin.job.edit", ["identity" => $row->identity]) }}"><i class="ri-pencil-line"></i></a>--}}
{{--                </li>--}}
                @if(\Illuminate\Support\Facades\Auth::user()->role == "Admin" || \Illuminate\Support\Facades\Auth::user()->role == "Recruiter")

                <li>
                    <form action="{{route('employer.job.deactivate')}}" method="post" class="login">
                        {{ csrf_field() }}
                        <input type="hidden" name="id" value="{{$row->id}}"  />
                        <input type="hidden" name="status" value="0"  />

                        @if($row->closed == 0)
                            <button class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Close Job"  type="submit">
                        @else
                            <button class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Activate Job"  type="submit">
                        @endif
                            <i class="ri-close-circle-line"></i>
                        </button>
                    </form>
                </li>

                    @if($row->featured == 0)
                        <li data-bs-toggle="tooltip" data-bs-placement="top" title="Remove from Featured Jobs" >
                    @else
                        <li data-bs-toggle="tooltip" data-bs-placement="top" title="Add to Featured Jobs" >

                    @endif
                    <a href="" type="button"  data-bs-toggle="modal" data-bs-target="#exampleModal{{$row->identity}}">
                        <i class="ri-drag-move-2-fill"></i>
                    </a>
                </li>
                @endif


                <li> <form action="{{route('employer.job.index.updated')}}" method="post" class="login">
                        {{ csrf_field() }}
                        <input type="hidden" name="id" value="{{$row->id}}"  />
                        <input type="hidden" name="status" value="1"  />
                        <button class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Approve Application" type="submit">
                            <i class="ri-check-line"></i>
                        </button>
                    </form>
                </li>
            </ul>
        </td>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal{{$row->identity}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.featured-job.move', ["id" => $row->identity]) }}" method="post">
                    {{ csrf_field() }}
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if($row->featured == 0)
                                Are you sure you want to add this job to the Featured Jobs?
                            @else
                                Are you sure you want to remove this job from the Featured Jobs?
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                            <button type="submit" class="btn btn-primary">Yes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </tr>
@endforeach
