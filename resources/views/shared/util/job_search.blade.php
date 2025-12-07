<style>

    .industry{
        color: transparent;
        text-shadow: 0 0 5px rgba(0,0,0,0.5);
        -webkit-user-select: none; /* Safari */
        -ms-user-select: none; /* IE 10 and IE 11 */
        user-select: none; /* Standard syntax */
    }
</style>
<div class="col-lg-4 col-md-6 jobs">
    @if($row->closed == 1)
        <img id="close" class="carousel-slide" src="{{ asset("assets/images/closed.png") }}" alt="tailors">
    @endif

    <div class="single-job-list-box">
       <h4><a href="{{url('job/'.$row->url)}}">{{ucwords($row->job_title)}}</a></h4>
            @if(\Illuminate\Support\Facades\Auth::check())
                @if(\Illuminate\Support\Facades\Auth::user()->role == "Admin" || \Illuminate\Support\Facades\Auth::user()->role == "Recruiter")
                    <p>Company:{{$row->industry}}</p>
                @else
                    @if(\App\Models\JobMerging::where("user_id", \Illuminate\Support\Facades\Auth::user()->id)->where("employer_id", $row->user_id)->where("approved", ">", 0)->where("approved", "!=", 6)->exists())
                        <p>Company: <span class="indust" >{{$row->industry}}</span></p>
                    @else
                        <p>Company: <span class="industry" data-bs-toggle="tooltip" data-bs-placement="top" title="You need to be assigned to view Employer's Name">{{$row->industry}}</span></p>
                    @endif
               @endif
            @else
                <p >Company: <span class="industry" data-bs-toggle="tooltip" data-bs-placement="top" title="You need to be assigned to view Employer's Name">{{$row->industry}}</span></p>
            @endif
        <br />
        <ul class="location-information">
            @if(!empty($row->basic_salary) && ($row->basic_salary !== "₦0 - ₦0"))
                <li><img src="{{asset('images/job_icon.jpeg')}}" style="width: 30px;float: left;">{{$row->basic_salary}}</li>
            @else
                <li><img src="{{asset('images/job_icon.jpeg')}}" style="width: 30px;float: left;">Pay Per Job</li>
            @endif

            <li><i class="ri-map-pin-line"></i> {{$row->city.",".$row->state}}</li>
            <li><i class="ri-time-line"></i> {{$row->created_at}}</li>
        </ul>
        <div class="job-btn">
            <div class="d-flex">
                <a href="{{url('job/'.$row->url)}}" class="default-btn" {{ $row->closed ?? "disabled" }} >View Job Details <i class="flaticon-list-1"></i></a>
                @if(isset(Auth::user()->id) && Auth::user()->is_admin  == 0)
                    <!-- Button trigger modal -->
{{--                    <button type="button" class="default-btn" data-toggle="modal" data-target="#exampleModal">--}}
{{--                        Apply--}}
{{--                    </button>--}}

                    <!-- Modal -->
                    <form method="post" action="{{ route('index.staffing.job.save')}}"  enctype="multipart/form-data" style="color:#000000;">
                        @csrf
                        <input type="hidden" name="job_id" value="{{$row->id}}" class="form-control">
                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault1">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                I confirm my suitability for this position after reviewing the job details and requirements.
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault2">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                I am available for the online screening and subsequent in-person interview if required.
                                            </label>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit"  id="apply" class="btn btn-warning">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                @else
{{--                    <a href="{{route('login')}}" class="default-btn" target="_blank">Apply<i class="flaticon-list-1"></i></a>--}}
                @endif
            </div>

        </div>
    </div>
</div>
