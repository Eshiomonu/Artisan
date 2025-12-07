
@foreach($users as $row)
    <tr id="tr_{{$row->id}}">
        <td>
            <div class="form-check">
                <form action="" method="post">
                    <input class="form-check-input" value="{{ $row->identity }}" type="checkbox" id="flexCheckIndeterminate">
                </form>
            </div>
        </td>
        <td>
            <h5><a href="#">{{$row->full_name}}</a> </h5>
        </td>
        <td>
            @if($row->scheduled_for_interview == 1)
                <img class="status" style="height: 15px; width: 15px;" src="{{ asset('assets/images/check.png') }}" alt="Active">
            @else
                ❌
            @endif
        </td>
        <td>
            @if($row->employability == 1)
                <img class="status" style="height: 15px; width: 15px;" src="{{ asset('assets/images/check.png') }}" alt="Active">
            @else
                ❌
            @endif
        </td>
        <td>
            @if($row->soft_skill == 1)
                <img class="status" style="height: 15px; width: 15px;" src="{{ asset('assets/images/check.png') }}" alt="Active">
            @else
                ❌
            @endif
        </td>
        <td>

            @if($row->archive == 1)
                <img class="status" style="height: 15px; width: 15px;" src="{{ asset('assets/images/check.png') }}" alt="Active">
            @endif

        </td>
        <td>
             {{ !empty($row->agent_id) ? \App\Models\User::where("id", $row->agent_id)->value("full_name") : "Direct Reg." }}
        </td>
        <td>{{$row->whatsapp_number}}</td>
        <td>{{$row->city}}</td>
        <td>{{$row->email}}</td>
        <td>{{$row->date_of_birth}}</td>
        <td>{{ \App\Models\Category::where("id", $row->business_category)->value("name") }}</td>
        @if($row->status == 1)
            <td class="status">Active</td>
        @else
            <td class="danger">Inactive</td>
        @endif
        <td>
            @if($row->block)
                <a href="{{ url("/admin/secure/user/{$row->id}/blocked") }}" class="badge bg-danger">Blocked</a>
            @endif
        </td>
        <td>{{ $row->phone }}</td>
        <td>{{ $row->guarantor_name }}</td>
        <td>{{ $row->guarantor_phone }}</td>
        <td>{{ $row->guarantor_email }}</td>
        <td>{!! $row->guarantor_address !!}  </td>
        <td>
            @if($row->role === "Employer")
                <p>Not Applicable</p>
            @else
                <form role="form" method="post" action="{{ route('admin.user.mgt.update')}}" class="post">
                    {{ csrf_field() }}
                    <select name="availability"  class="form-control">
                        @if(!empty($row->availability))
                            <option value="{{$row->availability}}">{{$row->availability}} </option>
                        @else
                            <option >Select Availability </option>
                        @endif
                        <option value="ACTIVELY SEARCHING">ACTIVELY SEARCHING </option>
                        <option value="PASSIVELY SEARCHING">PASSIVELY SEARCHING</option>
                        <option value="HIRED">HIRED</option>
                        <option value="INACTIVE">INACTIVE</option>

                    </select>
                    <input name="id" type="hidden" value="{{$row->id}}">
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            @endif

        </td>
        <td >{{$row->created_at}}</td>
        <td>
            <ul class="option-list">
                <li>
                    <a href="#"
                       data-bs-toggle="modal"
                       data-bs-target="#archive{{$row->identity}}"
                       class="option-btn d-inline-block"
                       data-bs-placement="top"
                       title="Archive Artisan"
                       style="padding-left: 8px;">
                        <i class="ri-archive-fill"></i>
                    </a>
                </li>

                <!-- Modal -->
                <div class="modal fade" id="archive{{$row->identity}}" tabindex="-1" role="dialog" aria-labelledby="archive{{$row->identity}}" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to archive this candidate?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <a href="{{route("admin.archive-artisan", ["identity" => $row->identity])}}" type="submit" class="btn btn-primary">Yes</a>

                            </div>
                        </div>
                    </div>
                </div>
                <li>
                    <a href="#"
                       data-bs-toggle="modal"
                       data-bs-target="#scheduleForInterview{{$row->identity}}"
                       class="option-btn d-inline-block"
                       data-bs-placement="top"
                       title="Schedule For Employability Training"
                       style="padding-left: 8px;">
                        <i class="ri-calendar-todo-fill"></i>
                    </a>
                </li>

                <!-- Modal -->
                <div class="modal fade" id="scheduleForInterview{{$row->identity}}" tabindex="-1" role="dialog" aria-labelledby="scheduleForInterview{{$row->identity}}" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to schedule this candidate for an interview?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <a href="{{route("admin.schedule-for-training", ["identity" => $row->identity])}}" type="submit" class="btn btn-primary">Yes</a>

                            </div>
                        </div>
                    </div>
                </div>
                <li><a href="{{route("admin.upload-certificate", ["identity" => $row->identity])}}" class="option-btn d-inline-block" id="archiveTooltip" title="Upload Certificate" style="padding-left: 8px;" ><i class="ri-chat-upload-line"></i></a></li>
                <li><a href="{{route("admin.add-note", ["identity" => $row->identity])}}" target="_blank" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Add Note" style="padding-left: 8px;" ><i class="ri-printer-cloud-line"></i></a></li>
                <li><a href="{{route("admin.user.add-experience", ["user_id" => $row->id])}}" target="_blank" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Add Experience" style="padding-left: 8px;" ><i class="ri-creative-commons-nd-line"></i></a></li>
                <li><a href="{{url('/user/'.$row->identity)}}" target="_blank" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="View User" style="padding-left: 8px;" ><i class="ri-eye-line"></i></a></li>
                <li>

                    <form action="{{route('user.exe.activate')}}" method="post" class="login">
                        {{ csrf_field() }}
                        <input type="hidden" name="id" value="{{$row->phone}}"  />
                        <input type="hidden" name="id" value="{{$row->phone}}"  />
                        <input type="hidden" name="role" value="{{$row->role}}"  />
                        <button class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Approve Application" type="submit">
                            <i class="ri-check-line"></i>
                        </button>
                    </form>
                </li>
                <li><a href="{{ route("admin.application.assign-logs",["user_id" => $row->identity]) }}" target="_blank" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Job Placements" style="padding-left: 8px;" ><i class="ri-archive-drawer-line"></i></a></li>
                <li><a href="{{url("admin/secure/user/update/profile/" . $row->identity)}}" target="_blank" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit User" style="padding-left: 8px;" ><i class="ri-pencil-line"></i></a></li>

                @if(\Illuminate\Support\Facades\Auth::user()->role == "Admin")
                    <li>
                        <form action="{{route('user.exe.deactivate')}}" method="post" class="login">
                            {{ csrf_field() }}
                            <input type="hidden" name="id" value="{{$row->email}}"  />
                            <input type="hidden" name="status" value="1"  />
                            <button class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top"title="Deactivate Candidate"  type="submit">
                                <i class="ri-close-line"></i>
                            </button>
                        </form>
                    </li>

                    <li>
                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Block Candidate">
                            <button type="button" class="option-btn d-inline-block" data-bs-toggle="modal" data-bs-target="#exampleModal{{$row->id}}">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal{{$row->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Block Message</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{route('delete.exe')}}" method="post" class="login">
                                        <div class="modal-body">

                                            {{ csrf_field() }}
                                            <input type="hidden" name="user_id" value="{{$row->id}}"  />
                                            <input type="hidden" name="type" value="user_mgt"  />
                                            <input type="hidden" name="email" value="{{$row->email}}"  />
                                            <textarea name="message" class="form-control" id="" cols="30" rows="10" placeholder="Enter Message">
                                            </textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-danger">Block</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </li>

                    <li>
                        <form action="{{route('unblock.exe')}}" method="post" class="login" onclick="return confirm('Are you sure you want to unblock candidate?')" >
                            {{ csrf_field() }}
                            <input type="hidden" name="id" value="{{$row->id}}"  />
                            <input type="hidden" name="type" value="user_mgt"  />
                            <button class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Unblock Candidate" type="submit">
                                <i class="ri-shape-2-line"></i>
                            </button>
                        </form>
                    </li>
                    <li>
                    @if($row->featured == 0)
                        <li data-bs-toggle="tooltip"  data-bs-placement="top" title="Add to Featured Candidate" >
                    @else
                        <li data-bs-toggle="tooltip"  data-bs-placement="top" title="Remove from Featured Candidate" >
                            @endif
                            <a href="" type="button"  data-bs-toggle="modal" data-bs-target="#exampleModal{{$row->identity}}">
                                <i class="ri-drag-move-2-fill"></i>
                            </a>
                        </li>
                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal{{$row->identity}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('admin.featured-candidate.add', ["id" => $row->identity]) }}" method="post">
                                    {{ csrf_field() }}
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            @if($row->featured == 0)
                                                Are you sure you want to add this candidate to the Featured candidates?
                                            @else
                                                Are you sure you want to remove this candidate from the Featured candidates?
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
                @endif
            </ul>
        </td>
    </tr>

    <!-- Modal -->
    <div class="modal fade" id="deleteEmployer{{$row->identity}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.delete.employer', ["id" => $row->identity]) }}" method="post">
                {{ csrf_field() }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                            Are you sure you want to delete this Employer?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <button type="submit" class="btn btn-primary">Yes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


@endforeach
<tr>
    <td colspan="16">
        {!! $users->appends(request()->query())->links('admin.pagination.custom') !!}
    </td>
</tr>
<script>

</script>
