@extends('home.layouts.content')
@section('og')
    <meta property="og:title" content="{{ $job_description }}" />
{{--        <meta property="og:image" content="{{ $blog->image_url }}" />--}}
    <meta property="og:type" content="website" />
@endsection
@section('content')

<div class="page-banner-area item-bg-three">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container">
                <div class="page-banner-content">
                    <h2>Job Details</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@include('shared.components.alert')
<style>

    .industry{
        color: transparent;
        text-shadow: 0 0 10px rgba(0,10,0,1);
        -webkit-user-select: none; /* Safari */
        -ms-user-select: none; /* IE 10 and IE 11 */
        user-select: none; /* Standard syntax */
    }
    .bg-light{
     background-color:  rgb(205 206 207) !important;
    }
</style>

<!-- Start Job Details Area -->
<div class="job-details-area ptb-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">

                @foreach($result as $row)
                <div class="job-details-desc">
                    <h2>{{$row->job_title}}</h2>
                    <p>{!! $row->job_description !!}</p>

                    <div class="job-details-content">
                        <h3>Job Position:</h3>

                        <ul class="list">
                            <li>{{$row->position}}</li>

                        </ul>
                    </div>

                    <div class="job-details-content">
                        <h3>Education:</h3>

                        <ul class="list">
                            <li>{{$row->level_of_education}}.</li>

                        </ul>
                    </div>

                    @if(!empty($row->experience))
                        <div class="job-details-content">
                            <h3>Experience:</h3>

                            <ul class="list">
                                <li>{{$row->experience }} years</li>

                            </ul>
                        </div>
                    @endif
                        <div class="job-details-content">
                            <h3>Accommodation</h3>

                            <ul class="list mb-3">
                                <li>{{$row->accommodation_available}}</li>
                            </ul>
                            <div>
                                @if($row->accommodation_available == "Yes")
                                    For: {{$row->accommodation_for}}
                                @endif
                            </div>
                        </div>
{{--                    <div class="job-details-content">--}}
{{--                        <h3>About Company</h3>--}}
{{--                        <p>Lorem ipsum dolor sit amet consetetur sadipscing elitr sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat sed diam voluptua at vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren no sea taki mata sanctus est Lorem ipsum dolor sit amet lorem ipsum dolor sit amet consetetur.</p>--}}
{{--                    </div>--}}

                    <div class="row job-article-footer">
                        <div class="col-lg-6 col-md-6">
                            <div class="article-tags">
                                <span>Required Skill:</span>
                                    @if(count($job_skills) > 0)
                                        @foreach($job_skills as $key => $value)
                                        <span class="badge bg-light">{{$value->skills}}</span>


                                        @endforeach
                                    @endif
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="article-share">
                                <ul class="social">
                                    <li><span>Share:</span></li>
                                    <li>
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{Request::url()}}" target="_blank">
                                            <i class="flaticon-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://twitter.com/intent/tweet?text=Job By {{$row->industry}}, Position for {{$row->job_title}}, visit for more information. {{Request::url()}}" target="_blank">
                                            <i class="flaticon-twitter"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{Request::url()}}" target="_blank">
                                            <i class="flaticon-linkedin"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @foreach($result as $row)

            <div class="col-lg-4 col-md-12">
                <div class="job-details-sticky">
                    <div class="job-details-information">

                        @if(\Illuminate\Support\Facades\Auth::check())
                            @if(\Illuminate\Support\Facades\Auth::user()->role == "Admin" || \Illuminate\Support\Facades\Auth::user()->role == "Recruiter")
                                <div class="indust">{{$row->industry}}</div>
                            @else
                                @if(\App\Models\JobMerging::where("user_id", \Illuminate\Support\Facades\Auth::user()->id)->where("employer_id", $row->user_id)->where("approved", ">", 0)->where("approved", "!=", 6)->exists())
                                    <div class="indust">{{$row->industry}}</div>
                                @else
                                    <div class="industry" data-bs-toggle="tooltip" data-bs-placement="top" title="You need to be assigned to view Employer's Name">{{$row->industry}}</div>
                                @endif
                            @endif
                        @else
                            <div class="industry" data-bs-toggle="tooltip" data-bs-placement="top" title="You need to be assigned to view Employer's Name">{{$row->industry}}</div>
                        @endif
                        <span>{{$row->job_title}}</span>

                        <ul class="information-list-box">
                            <li>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="flaticon-calendar"></i> Date Posted</span>
                                   {{$row->created_at}}
                                </div>
                            </li>

                            <li>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="flaticon-reload"></i> Application Deadline</span>
                                    {{$row->application_deadline}}
                                </div>
                            </li>


                            @if(!empty($row->hire_type))
                            <li>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="flaticon-location"></i> Work Type</span>
                                    {{$row->hire_type}}
                                </div>
                            </li>
                            @endif
                            @if(!empty($row->hire_type))
                            <li>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="ri-taxi-line"></i> Commute Type</span>
                                    {{$row->work_type}}
                                </div>
                            </li>
                            @endif

                            <li>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="flaticon-location"></i> Location</span>
                                    {{$row->state. ', '.$row->city}}
                                </div>
                            </li>

                            <li>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="flaticon-briefcase"></i> Qualification</span>
                                    {{$row->level_of_education}}
                                </div>
                            </li>

                            <li>

                                <div class="d-flex justify-content-between align-items-center">
                                    @if(!empty($row->basic_salary) && ($row->basic_salary !== "₦0 - ₦0"))
                                        <span><i class="flaticon-money"></i> Pay</span>{{$row->basic_salary}} - {{$row->max_salary}}
                                    @else
                                    <span><i class="flaticon-money"></i> Pay</span>
                                            Pay Per Job
                                    @endif
                                </div>

                            </li>

                        </ul>

                        <div class="job-details-btn-box">
                            @if(isset(Auth::user()->id) && Auth::user()->is_admin  == 0)
                                @if($row->posted_by_agent == 1)<!-- Button trigger modal -->
                                    <button type="button"   class="default-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                        Apply Now
                                    </button>
                                    <form method="post" action="{{ route('index.staffing.job.save')}}"  enctype="multipart/form-data" style="color:#000000;">
                                        <input type="hidden" name="job_id" value="{{$row->id}}" class="form-control">
                                        @csrf

                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content" style="padding: 0px; width: 100%; text-align: left">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Disclaimer</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>
                                                            This Job was posted by an agent
                                                        </p>
                                                        <p>
                                                            You will be charged 30 - 45 % of your first salary
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary" style="background-color: #ffa836">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                @else
                                    <!-- Button trigger modal -->
                                    <button type="button" {{ $row->closed ?? "disabled" }}  class="default-btn" data-toggle="modal" data-target="#exampleModal">
                                        Apply Now
                                    </button>
                                @endif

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
                                <a href="{{route('login')}}" {{ $row->closed ?? "disabled" }} class="default-btn" target="_blank">Apply Now <i class="flaticon-list-1"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="col-lg-12 col-md-12">
                <div class="related-jobs-box">
                <h3>Related Jobs</h3>
                    <br />

                <div class="row">
                    @foreach($related_jobs as $row)
                        @include('shared.util.job_search')
                    @endforeach
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
<!-- Start Job Details Area -->
@endsection
