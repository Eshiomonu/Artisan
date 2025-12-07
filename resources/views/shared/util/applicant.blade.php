<style>
    ul li a i{
        margin-left: .5rem;
    }
    #accept-wait, #reject-wait, #acceptReview, #rejectReview{
        display: none;
    }
</style>

<div>
    @if ($errors->any())
        <div class="alert alert-danger">

            @foreach ($errors->all() as $error)
                <div>{{$error}}</div>
            @endforeach
        </div>
    @endif


    @if(count($service) > 0)
        <div class="row">
            @foreach($service as $row)
                @if($row->full_name != "")
                    <div class="col-lg-6 col-md-12">
                        <div class="single-applicants-card">
                            <div class="image">
                                @if(!empty($row->profile_image))
                                    <img src="{{asset('storage/'.$row->profile_image)}}" alt="image" />
                                @else
                                    <a href="#"><img src="{{asset('icon_02.jpeg')}}" alt="image"></a>
                                @endif
                            </div>
                            <div class="content" style="flex-wrap: wrap">
                                @if(empty($row->identity))
                                    <h3>
                                        <a href="#">{{$row->full_name}}</a>
                                    </h3>
                                @else
                                    <h3>
                                        <a href="{{url('user/'.$row->identity)}}" target="_blank">{{$row->full_name}}</a>
                                    </h3>
                                    <h6>
                                        {{ ucfirst($row->availability) }}
                                    </h6>
                                    <span>Status:</span>
                                    <span style="font-weight: 600; color: black">
                                       @if($row->approved == 0)
                                            Applied
                                        @elseif($row->approved == 1)
                                            Screened
                                        @elseif($row->approved == 2)
                                            Rejected
                                        @elseif($row->approved == 4)
                                            Interviewed
                                        @elseif($row->approved == 5)
                                            Accepted
                                        @elseif($row->approved == 6)
                                            @if(\Illuminate\Support\Facades\Auth::user()->role == "Admin")
                                                Disqualified
                                            @endif
                                        @else
                                            No Show
                                        @endif
                                    </span>
                                    <div style="font-size: 14px">

                                        {{ \App\Models\EmployerJobs::where("id", $row->job_id)->value("job_title")}}
                                    </div>
                                    <div style="font-size: 14px">
                                        @if($row->approved == 0)
                                            Application Date:  {{ Carbon\Carbon::parse($row->assigned_date)->format("d M, Y")}}
                                        @elseif($row->approved == 1)
                                            Assigned Date:  {{ Carbon\Carbon::parse($row->assigned_date)->format("d M, Y")}}
                                        @elseif($row->approved == 2)
                                            Rejection Date:  {{ Carbon\Carbon::parse($row->updated_at)->format("d M, Y")}}
                                        @elseif($row->approved == 6)
                                            Disqualification Date:  {{ Carbon\Carbon::parse($row->updated_at)->format("d M, Y")}}
                                        @else
                                            Acceptance Date:  {{ Carbon\Carbon::parse($row->updated_at)->format("d M, Y")}}
                                        @endif
                                    </div>
                                    @endif
                                    @if(\Illuminate\Support\Facades\Auth::user()->role == "Admin" || \Illuminate\Support\Facades\Auth::user()->role == "Recruiter") @endif
                                    @if(\App\Models\AgentCandidates::where("candidate_id", $row->id)->exists())
                                        <div style="font-size: 14px">
                                            Registered By:
                                                {{ \App\Models\User::where("id", $row->agent_id)->value("full_name") }}
                                        </div>
                                    @endif
                                <ul class="job-info">
                                    <li><i class="ri-phone-fill"></i> {{$row->phone}}</li>
                                    <li><i class="ri-time-line"></i> {{$row->work_experience}} years</li>
                                </ul>


                                <div class="applicants-footer">
                                    <ul class="option-list">

                                        @if(isset($row->user_id))
                                            <?php $sam = \App\Models\User::where("id", \Illuminate\Support\Facades\Auth::user()->id)->value("role") != 1 ? $row->identity : $row->applicant_identity; ?>
                                            <li><a target="_blank" href="{{ url("/user/". $sam )}}" class="btn btn-sm text-white" style="background-color: #ffa836 !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="View Profile" type="button">View</a></li>
                                        @endif
                                        @if(\App\Models\User::where("id", \Illuminate\Support\Facades\Auth::user()->id)->value("is_admin") == 1 || \App\Models\User::where("id", \Illuminate\Support\Facades\Auth::user()->id)->value("is_admin") == 4)
                                            @if(isset($row->user_id))
                                                <li><a href="{{ route("admin.application.approve",["job_id" => $row->job_id, "user_id" => $row->user_id, "employer_id" => $row->employer_id]) }}" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Assign Candidate" type="button"><i class="ri-todo-fill"></i></a></li>
                                                <li><a href="{{ url('job/'. \App\Models\EmployerJobs::where("id", $row->job_id)->value("url")) }}" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="View Job" type="button"><i class="ri-arrow-go-forward-fill"></i></a></li>
                                                <li><a href="{{ url("admin/secure/application/reject?job_id=$row->job_id&user_id=$row->user_id&employer_id=$row->employer_id&job_merging_id=$row->id") }}" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Disqualify Candidate" type="button"><i class="ri-close-line"></i></a></li>
                                                <li><a href="{{  route("admin.application.assign-logs",["user_id" => $row->identity]) }}" target="_blank"  class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Job Placement" type="button"><i class="ri-building-3-line"></i></a></li>
                                            @endif
                                        @endif
                                        @if(\App\Models\User::where("id", \Illuminate\Support\Facades\Auth::user()->id)->value("is_admin") == 2)
                                            @if(isset($row->user_id))
                    {{--                            <li><a href="{{ route("admin.candidate.reject",["job_id" => $row->job_id, "user_id" => $row->user_id]) }}" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Reject Candidate" type="button"><i class="ri-close-fill"></i></a></li>--}}
                    {{--                            <li><a href="{{ route("employer.candidate.approve",["job_id" => $row->job_id, "user_id" => $row->user_id]) }}" class="option-btn d-inline-block" data-bs-toggle="tooltip" data-bs-target="#staticBackdrop" data-bs-placement="top" title="Accept Applicant" type="button"><i class="ri-check-line"></i></a></li>--}}
                                                <li>
                                                    <button data-bs-toggle="modal" data-bs-target="#question{{ $row->job_merging_identity }}" class="btn btn-sm text-white" style="background-color: #ffa836 !important;" type="button">Reject</button>
                                                </li>
                                                <li>
                                                    <button data-bs-toggle="modal" data-bs-target="#AcceptModal{{ $row->job_merging_identity }}"  class="btn btn-sm text-white" style="background-color: #ffa836 !important;" data-bs-placement="top" type="button">Accept</button>
                                                </li>
                                            @endif
                                        @endif
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="AcceptModal{{ $row->job_merging_identity }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <div>
                                        <h5 class="modal-title" id="exampleModalLabel">On a scale of 0 (lowest) to 10 (highest), how would you rate this candidate in each of the following areas?</h5>

                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                                </div>
                                <form action="{{ route("employer.candidate.approved") }}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        @csrf
                                        <div class="modal-body">
                                            <input type="hidden" name="id" id="identity{{ $row->identity}}" value="{{ $row->identity }}" />
                                            <input type="hidden" name="job_merging_identity" id="job_merging_identity" value="{{ $row->job_merging_identity }}" />
                                            <div class="form-check">
                                                <div id="accept-wait">Please wait...</div>
                                                <div class="mb-3">Select Technical Skill to rate this candidate</div>
                                                <input class="form-check-input" value="{{ $row->identity }}" type="radio" name="acceptTechnical"  id="accept{{$row->identity}}">
                                                <label class="form-check-label" for="flexRadioDefault1">
                                                    Technical Skills
                                                </label>
                                                <div id="acceptSkills{{ $row->identity }}"></div>
                                                <div id="acceptReview" >
                                                    <h5 class="mx-3 mt-4">Review</h5>
                                                    <input type="text" required name="remark" placeholder="Share your experience with this candidate" class="form-control mt-1">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button  type="submit" id="btn-accept" class="btn btn-success">Accept</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="question{{ $row->job_merging_identity }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route("employer.candidate.reject") }}" method="post">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="job_merging_id" id="id" value="{{ $row->job_merging_id }}" />
                                        <input type="hidden" name="job_merging_identity" id="id" value="{{ $row->job_merging_identity }}" />
                                      Have you interviewed this candidate?
                                    </div>
                                    <div class="modal-footer">
                                        <button data-bs-toggle="modal" data-bs-target="#RejectModal{{ $row->job_merging_identity }}" class="btn btn-success" style="background-color: #ffa836 !important; color: black" type="button">Yes</button>
                                        <a href="{{ route("employer.candidate.reject-without-interview", ["jobMergingIdentity" => $row->job_merging_identity, ])  }}"  class="btn btn-success" style="background-color: #ffa836 !important; color: black" type="button">No</a>

                                        <input value="{{ $row->identity }}" type="hidden" name="rejectTechnical"  id="rejectTechnical">

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="RejectModal{{ $row->job_merging_identity }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route("employer.candidate.reject") }}" method="post">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">On a scale from 0 (lowest) to 10 (highest), how would you rate this candidate in each of the following areas?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <input type="hidden" name="job_merging_identity" id="id" value="{{ $row->job_merging_identity }}" />
                                        <div class="form-check">
                                            <div id="reject-wait">Please wait...</div>
                                            <div class="mb-3">Select Technical Skill to rate this candidate</div>
                                            <input class="form-check-input" value="{{ $row->identity }}" type="radio" name="rejectTechnical"  id="rejectTechnical">
                                            <label class="form-check-label" for="flexRadioDefault1">
                                                Technical Skills
                                            </label>
                                            <div id="rejectSkills{{ $row->identity }}"></div>
                                            <div id="rejectReview">
                                                <h5 for="" class=" mb-3 mt-4">Review</h5>
                                                <input type="hidden" name="job_merging_id" id="id" value="{{ $row->job_merging_id }}" />
                                                <input  type="text" required placeholder="Share your experience with this candidate" name="remark" class="form-control mt-1">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" id="btn-reject" class="btn btn-danger">Reject</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="NoShow{{ $row->job_merging_identity }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route("employer.candidate.reject") }}" method="post">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Review</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input value="{{ $row->identity }}" type="hidden" name="rejectTechnical"  id="rejectTechnical">
                                        <input type="hidden" name="job_merging_identity" id="id" value="{{ $row->job_merging_identity }}" />

                                        <input  type="text" required placeholder="Share your experience with this candidate" name="remark" class="form-control mt-1">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" id="btn-reject" class="btn btn-danger">Reject</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div style="margin-top: 1rem;">
            No Screened Applicants yet <br />
            Post a job <a href="{{route("employer.job")}}" style="color: blue">here</a>
        </div>
    @endif
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>

<script>
    $(document).ready(function() {
        $('input[name="acceptTechnical"]').prop('checked', false);
        $("#btn-accept").prop("disabled", true)
        $("#btn-reject").prop("disabled", true)

        $('input[type=radio][name=acceptTechnical]').change(function() {
            const id =  $(this).val()
            let skills = [];
            let scores = ""
            $("div#accept-wait").css("display", "block")
            $("div#acceptReview").css("display", "block")
            $("#btn-accept").prop("disabled", false)
            axios.get('/employer/get-user-tech-skills?id=' + id )
                .then(function (response) {
                    $("#acceptSkills" + id).html(response.data)
                })
                .catch(function (error) {
                    // handle error
                    $("#acceptSkills" + id).html("")
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                    $("div#accept-wait").css("display", "none")

                });
        });

        $('input[name="rejectTechnical"]').prop('checked', false);

        $('input[type=radio][name=rejectTechnical]').change(function() {
            const id =  $(this).val()
            $("div#reject-wait").css("display", "block")
            $("div#rejectReview").css("display", "block")
            $("#btn-reject").prop("disabled", false)

            let skills = [];
            let scores = ""
            axios.get('/employer/get-user-tech-skills?id=' + id )
                .then(function (response) {
                    console.log("id is here ", id)
                    $("#rejectSkills" + id).html(response.data)

                })
                .catch(function (error) {
                    // handle error
                    $("#rejectSkills" + id).html("")
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                    $("div#reject-wait").css("display", "none")
                });
        });
        $("#ok").click(function (){

        })

    });

</script>
