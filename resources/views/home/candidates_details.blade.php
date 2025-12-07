@extends('home.layouts.content')
@section("title","Hire the best candidate for the job")
@section('content')
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>Candidate's Profile</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @foreach($user as $rows)
    <!-- Start Candidates Details Area -->
    <div class="candidates-details-area ptb-100">
        <div class="container">
            @if(session('msg'))
                <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                    {{session('msg')}}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            @endif
            <div class="row">

                <div class="col-lg-4 col-md-12">
                    <div class="candidates-details-sticky">
                        <div class="candidates-details-information" >
                                <div class="circle" style="position: absolute;">
                                @if(!empty($rows->profile_image))
                                    <div id="lightgallery">
                                        <a href="{{ asset("storage/". $rows->profile_image) }}"  data-lightbox="roadtrip">
                                            <img src="{{ asset("storage/". $rows->profile_image) }}" class="img-responsive rounded">
                                        </a>
                                    </div>
                                @else
                                    <a href="#"><img src="{{asset('icon_02.jpeg')}}" alt="image"></a>
                                @endif
                                </div>
                            <div class="information-box" style="padding-bottom: 30px; padding-left: 150px !important;padding-top: 25px !important;">
                                <h3>{{$rows->full_name}}</h3>
                                <span>{{ \App\Models\Category::where("id", $rows->business_category)->value("name") }}</span>
                            </div>

                            <ul class="information-list-box" >
                                <li>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="flaticon-calendar"></i> Member Since</span>
                                        {{date(' jS \of F Y', strtotime($rows->created_at))}}
                                    </div>
                                </li>
                                @if(Auth::check())
                                    @if(isset(Auth::user()->is_admin))

                                        @if(isset($status) && ($status === "view/".$rows->identity."/".Auth::user()->identity) || Auth::user()->role== "Admin" || Auth::user()->role== "Recruiter")
                                            <li>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span><i class="flaticon-telephone"></i> Phone</span>
                                                    {{$rows->phone}}
                                                </div>
                                            </li>
                                        @endif
                                    @endif
                                @endif
{{--                                @else--}}
{{--                                    <li>--}}
{{--                                        <div class="d-flex justify-content-between align-items-center">--}}
{{--                                            <span><i class="flaticon-telephone"></i> Phone</span>--}}
{{--                                            <form action="{{route('index.user.contact.phone.request')}}" method="POST" class="candidates-leave-comment">--}}
{{--                                                {{ csrf_field() }}--}}
{{--                                                <button type="submit" style="background-color: transparent;border: none;">View Phone Number</button>--}}
{{--                                            </form>--}}

{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                    @endif--}}

{{--                                @if(isset(Auth::user()->is_admin))--}}
{{--                                    @if(isset($status) && ($status === "view/".$rows->identity."/".Auth::user()->identity) || Auth::user()->role== "Admin")--}}
{{--                                        <li>--}}
{{--                                            <div class="d-flex justify-content-between align-items-center">--}}
{{--                                                <span><i class="flaticon-email"></i> Email</span>--}}
{{--                                                <a href="mailto:hello@eeza.com">{{$rows->email}}</a>--}}
{{--                                            </div>--}}
{{--                                        </li>--}}
{{--                                        @endif--}}
{{--                                @endif--}}

                                @if(isset(Auth::user()->is_admin))
{{--                                    @if(isset($status) && ($status === "view/".$rows->identity."/".Auth::user()->identity) || Auth::user()->role== "Admin")--}}
                                       <li>
                                           <div class="d-flex justify-content-between align-items-center">
                                               <span><i class="flaticon-location"></i> Location</span>
                                              {!! "<br />".$rows->city.",".$rows->state !!}
                                           </div>
                                       </li>
{{--                                   @endif--}}
                                @else
                                    <li>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span><i class="flaticon-location"></i> Location</span>
                                            {{$rows->city}}
                                        </div>
                                    </li>
                                @endif

                                <li>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="flaticon-layers"></i> Experience</span>
                                        {{$rows->work_experience}} Years
                                    </div>
                                </li>

                                <li>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="ri-ticket-2-line"></i> Job Preference</span>
                                        <div class="badge" style="background-color: #ffa836 !important; ">
                                            @if($rows->job_preference == "full_time" || $rows->job_preference == "fullTime" ||  $rows->job_preference == "FullTime")
                                                 Full Time
                                            @else
                                                {{ $rows->job_preference }}
                                            @endif
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="ri-scan-line"></i>Employability Training <i style="cursor: pointer" class="ri-question-line" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Before candidates secure jobs through our platform, we equip them with essential job-readiness skills to improve their professionalism, confidence, interview performance, workplace etiquette, and familiarity with using the ArtisanOga platform.
The goal is to ensure every candidate is fully prepared to meet employer expectations from day one."></i></span>
                                        <div>
                                            @if($rows->employability == 1)
                                                ✅
                                            @else
                                                ❌
                                            @endif
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="ri-split-cells-horizontal"></i> Soft Skill Training  <i style="cursor: pointer" class="ri-question-line" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="After job placement, we continue to invest in growth of candidates by offering training to develop essential soft skills such as employer-employee relationships, business etiquette, communication, teamwork, emotional intelligence, conflict resolution, time and productivity management.
The goal is to support their long-term success, client satisfaction, and performance in the workplace."></i></span>
                                        <div class="">
                                            @if($rows->soft_skill == 1)
                                                ✅
                                            @else
                                                ❌
                                            @endif
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <a href="{{ route("home.request.candidate", ["identity" => $rows->identity, "name" => $rows->full_name, "phone" => $rows->phone]) }}" class="btn default-btn" style="background-color: black; color: white">Hire Me</a>
                                </li>
{{--                                <li>--}}
{{--                                    <div class="d-flex justify-content-between align-items-center">--}}
{{--                                        <span><i class="flaticon-briefcase"></i> Qualification</span>--}}
{{--                                        Master Degree--}}
{{--                                    </div>--}}
{{--                                </li>--}}

{{--                                <li>--}}
{{--                                    <div class="d-flex justify-content-between align-items-center">--}}
{{--                                        <span><i class="flaticon-money"></i> Salary</span>--}}
{{--                                        $40 - $60 / Hr--}}
{{--                                    </div>--}}
{{--                                </li>--}}
                            </ul>

{{--                            <form action="{{route('index.user.contact.request')}}" method="POST" class="candidates-leave-comment">--}}
{{--                                {{ csrf_field() }}--}}
{{--                                <div class="candidates-details-btn-box">--}}
{{--                                    <input type="hidden" name="full_name" value="{{$rows->full_name}}">--}}
{{--                                    <button type="submit" class="default-btn">Contact Me <i class="flaticon-send"></i></button>--}}
{{--                                </div>--}}
{{--                            </form>--}}
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-md-12">
                    <div class="candidates-details-desc">

                        @if(session('error'))
                            <div class="notification-alert alert alert-danger alert-dismissible fade show" role="alert">
                                {{session('error')}}
                                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                        @endif

                        @if(session('response'))
                            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                                {{session('response')}}
                                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                        @endif

                        <div class="candidates-desc-content mb-30">
                            <h3>About Me <i class="flaticon-user-1"></i></h3>
                            <p>{!! $rows->service_description  !!} </p>
                        </div>

                        <div class="candidates-desc-content">
                            <h3>Education <i class="flaticon-mortarboard"></i></h3>
                            @if($rows->education_qualification == "No Education")
                                No Education
                            @else
                                <div class="candidates-desc-list">
                                    @foreach($education as $row)
                                        <div class="list-box">
                                            <h4>{{$row->title}} ({{$row->purpose}})</h4>
                                            <span>{{$row->year}}</span>
                                            <p>{{$row->desc}}</p>
                                        </div>
                                    @endforeach
                                </div>

                            @endif
                        </div>

                        <div class="candidates-desc-content">
                            <h3>Work Experience <i class="flaticon-layers"></i></h3>
                            @if(count($experience) <= 0)
                                No Work Experience
                            @else
                                <div class="candidates-desc-list">
                                    @foreach($experience as $row)
                                        <div class="list-box">
                                            <h4>{{$row->title}} ({{$row->purpose}})</h4>
                                            <span>{{$row->start_year}} - {{$row->end_year}} </span>
                                            <p>{!!$row->desc !!}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="candidates-desc-content">
                            <h3>Work Photos <i class="flaticon-layers"></i></h3>
                            <div class="row flex-wrap">

                                @if(count($rows->workPhotos) > 0)
                                    @foreach($rows->workPhotos as $workPhoto)
                                        <div class="col-md-2">
                                            <div id="lightgallery">
                                                <a href="{{ asset("storage/". $workPhoto->photos) }}"  data-lightbox="roadtrip">
                                                    <img src="{{ asset("storage/". $workPhoto->photos) }}" class="img-responsive rounded">
                                                </a>

                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <div class="candidates-desc-content">
                            @if(Auth::check())
                                @if((isset(Auth::user()->id) && !empty($rows->resume)))
                                    @if(\App\Models\JobMerging::where("employer_id", Auth::user()->id)->where("user_id", $rows->id)->exists())
                                        <h3>Download Resume <i class="flaticon-layers"></i></h3>
                                        <a href="{{asset('storage/'.$rows->resume)}}" target="_blank">Download Resume</a>
                                    @endif
                                @endif
                                @if(Auth::user()->role == "Admin" || Auth::user()->role == "Recruiter")
                                    <h3>Resume <i class="flaticon-layers"></i></h3>
                                    <a href="{{asset('storage/'.$rows->resume)}}" target="_blank">Download Resume</a>
                                @endif
                            @endif
                        </div>
                        <div class="candidates-desc-content">
                            @if(!is_null($rows->artisansAssignedSkills) && count($rows->artisansAssignedSkills) > 0)
                                <h3>Skills <i class="flaticon-layers"></i></h3>
                                @foreach($rows->artisansAssignedSkills as $items)
                                        <span style="border: 1px solid #9E9E9E; background: #d5d5da; margin-bottom: .5rem; color: black; margin-right: .5rem; padding: .2rem .5rem; border-radius: 1rem">
                                         {{ $items->skills}}
                                    </span>
                                @endforeach
                            @endif
                        </div>
                        <div class="candidates-desc-content">
                            <h3>Awards & Certificates <i class="flaticon-trophy"></i></h3>

                            <div class="candidates-desc-list">

                                @foreach($awards as $row)
                                    <div class="list-box">
                                        <h4><a target="_blank" href="{{ asset('storage/'. $row->certificate) }}">{{$row->title}} ({{$row->year}})</a></h4>
                                        <span>{{$row->purpose}}</span> <br />
                                        <span>{{$row->description}}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>


{{--                        <div class="candidates-desc-content">--}}
{{--                            <h3>PHOTOS <i class="flaticon-trophy"></i></h3>--}}

{{--                            <div class="candidates-desc-list">--}}
{{--                                @foreach($services as $row)--}}
{{--                                    <div class="list-box">--}}
{{--                                        <h4>{{$row->title}} ({{$row->business_category}})</h4>--}}
{{--                                        <span>{{$row->cost}} {{$row->per_service}}</span>--}}
{{--                                    </div>--}}
{{--                                @endforeach--}}
{{--                            </div>--}}
{{--                        </div>--}}


{{--                        <div class="gallery-area pt-100 pb-75">--}}
{{--                            <div class="container">--}}
{{--                                <div class="row justify-content-center">--}}

{{--                                    @foreach($gallery as $row)--}}
{{--                                    <div class="col-lg-4 col-md-6">--}}
{{--                                        <div class="single-gallery-item">--}}
{{--                                            <a data-fancybox="gallery" href="{{asset('profile/gallery/'.$row->user_id.'/'.$row->images)}}">--}}
{{--                                                <img src="{{asset('profile/gallery/'.$row->user_id.'/'.$row->images)}}" alt="image">--}}
{{--                                            </a>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    @endforeach--}}

{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}

                        <div class="candidates-desc-content">
                            @if($errors->any())
                                {!! implode('', $errors->all('<div style="fon-size: 20px">:message</div>')) !!}
                            @endif
                            @if(isset(Auth::user()->id))
                                <h3 class="mt-4"> Skill Endorsements <i class="ri-donut-chart-line"></i></h3>
                                <h6 class="mb-4">On a scale of 0 (lowest) to 10 (highest), how would you rate this candidate in each of the following areas?</h6>
                            @endif
                            @if(isset(Auth::user()->id) &&  Auth::user()->is_admin == 1)
                                <form action="{{ route("index.user.merge-skill-to-artisan") }}" method="post">
                                    @csrf
                                    <div class="form-group mt-4">
                                        <label for="Select Skill">Select Skill</label>
                                        <input type="hidden" name="identity" value="{{ $rows->id }}" class="form-control" id="">
                                        <select name="skillAssessment[]" multiple  id="" class="form-select select2">
                                            <option value="">Select Skill Assessment</option>
                                            @foreach($technicalSkillAssessment as $key => $row)
                                                <option value="{{ $row->id }}">{{ $row->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group mt-4">
                                        <input type="hidden" name="skill_type" value="TS">
                                    </div>
                                    <button type="submit" class="default-btn mt-3">Add Skill <i class="ri-add-circle-line"></i></button>
                                </form>
                            @endif
{{--                            @if(isset(Auth::user()->id))--}}
{{--                                <h3 class="mt-5">Soft Skill Assessment <i class="ri-donut-chart-line"></i></h3>--}}
{{--                            @endif--}}
{{--                            @if(isset(Auth::user()->id) &&  Auth::user()->is_admin == 1)--}}
{{--                                <form action="{{ route("index.user.merge-skill-to-artisan") }}" method="post">--}}
{{--                                    @csrf--}}
{{--                                    <div class="form-group mt-4">--}}
{{--                                        <input type="hidden" name="identity" value="{{ $rows->id }}" class="form-control" id="">--}}
{{--                                        <label for="Select Skill">Select Skill</label>--}}
{{--                                        <select name="skillAssessment[]" multiple  id="" class="form-select select2">--}}
{{--                                            <option value="">Select Skill Assessment</option>--}}
{{--                                            @foreach($softSkillAssessment as $key => $row)--}}
{{--                                                <option value="{{ $row->id }}">{{ $row->title }}</option>--}}
{{--                                            @endforeach--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                    <div class="form-group mt-4">--}}
{{--                                        <input type="hidden" name="skill_type" value="SS">--}}

{{--                                    </div>--}}
{{--                                        <button type="submit" class="default-btn mt-3">Add Skill <i class="ri-add-circle-line"></i></button>--}}
{{--                                </form>--}}
{{--                            @endif--}}


                        @if(isset(Auth::user()->id) && (Auth::user()->is_admin == 2))
                            <div class="skill-assessment-box">

                                <form action="{{ route("index.user.rate-artisan-skill") }}" method="post" class="mb-4">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{$rows->id}}">
                                    <input type="hidden" name="employer" value="{{Auth::user()->id}}">
                                    @foreach($rows->artisansAssignedSkills as $key => $skill)
                                        <input type="hidden" name="skill_id" value="{{$skill->id}}">

                                            <input type="hidden" name="skills[]"   value="{{$skill->id}}">
                                            <label class="mb-2"> {{ $skill->skills }}</label>
                                            <select name="rating[]" id="" class="form-select mb-4">
                                                @for($i=1; $i<=10; $i++)
                                                    <option {{ ( $i == 10) ? "selected" : "" }} value="{{$i}}">{{$i}}</option>
                                                @endfor
                                            </select>
                                    @endforeach
                                    <button type="submit" class="default-btn">Submit</button>
                                </form>
{{--                                <h4 class="mt-4 mb-3"> Soft Skills</h4>--}}
{{--                                <form action="{{ route("index.user.rate-artisan-skill") }}" method="post" class="mb-4">--}}
{{--                                    @csrf--}}
{{--                                    <input type="hidden" name="user_id" value="{{$rows->id}}">--}}
{{--                                    <input type="hidden" name="employer" value="{{Auth::user()->id}}">--}}
{{--                                    @foreach($users_with_ss as $key => $user_with_ss)--}}
{{--                                        @foreach($user_with_ss->SkillAssessmentMerging as $key => $skill)--}}
{{--                                            <input type="hidden" name="skill_id" value="{{$skill->id}}">--}}
{{--                                            <?php--}}
{{--                                                $skills = json_decode($skill->skill_assessment_ids)--}}
{{--                                                ?>--}}
{{--                                            @foreach($skills as $key => $sk)--}}
{{--                                                <input type="hidden" name="skills[]" value="{{$sk}}">--}}
{{--                                                <label class="mb-2"> {{\App\Models\SkillAssessment::where('id', $sk)->value("title")}}</label>--}}
{{--                                                <select name="rating[]" id="" class="form-select mb-4">--}}
{{--                                                    @for($i=1; $i<=10; $i++)--}}
{{--                                                        <option value="{{$i}}">{{$i}}</option>--}}
{{--                                                    @endfor--}}
{{--                                                </select>--}}
{{--                                            @endforeach--}}
{{--                                        @endforeach--}}
{{--                                    @endforeach--}}
{{--                                    <button type="submit" class="default-btn">Submit</button>--}}
{{--                                </form>--}}
                            @endif

                            <h4 class="mt-4 mb-3"> Skill Endorsements From Employers</h4>
                            @foreach($rows->artisansAssignedSkills as $key => $skill)
                                <div>
                                        <h5> {{  $skill->skills }}</h5>
                                        <div class="progress mb-4">
                                            <div class="progress-bar progress-bar-striped" role="progressbar" style="width: {{!empty(\App\Models\SkillAssessmentAverage::where("skill_id",  $skill->id)->where("user_id", $skill->user_id)->value("average")) ? round(\App\Models\SkillAssessmentAverage::where("skill_id",   $skill->id)->where("user_id", $skill->user_id)->value("average")) : 0}}%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">{{!empty(\App\Models\SkillAssessmentAverage::where("skill_id",  $skill->id)->where("user_id", $skill->user_id)->value("average")) ? round(\App\Models\SkillAssessmentAverage::where("skill_id",  $skill->id)->where("user_id", $skill->user_id)->value("average")) : 0}}%</div>
                                        </div>

                                </div>
                            @endforeach
{{--                            <h4 class="mt-6 mb-3" style="margin-top: 3rem"> Soft Skills</h4>--}}
{{--                                @foreach($users_with_ss as $key => $user_with_ss)--}}
{{--                                    @foreach($user_with_ss->SkillAssessmentMerging as $key => $skill)--}}
{{--                                        <div>--}}
{{--                                                <?php--}}
{{--                                                $skills = json_decode($skill->skill_assessment_ids);--}}
{{--                                                ?>--}}

{{--                                                @if(count($skills) > 0)--}}
{{--                                                        @foreach($skills as $key => $sk)--}}
{{--                                                            <h5> {{\App\Models\SkillAssessment::where('id', $sk)->value("title")}}</h5>--}}
{{--                                                            <div class="progress mb-4">--}}
{{--                                                                <div class="progress-bar progress-bar-striped" role="progressbar" style="width: {{!empty(\App\Models\SkillAssessmentAverage::where("skill_id", $sk)->where("user_id", $skill->user_id)->value("average")) ? round(\App\Models\SkillAssessmentAverage::where("skill_id", $sk)->where("user_id", $skill->user_id)->value("average")) : 0}}%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">{{!empty(\App\Models\SkillAssessmentAverage::where("skill_id", $sk)->where("user_id", $skill->user_id)->value("average")) ? round(\App\Models\SkillAssessmentAverage::where("skill_id", $sk)->where("user_id", $skill->user_id)->value("average")) : 0}}%</div>--}}
{{--                                                            </div>--}}
{{--                                                        @endforeach--}}
{{--                                                @endif--}}


{{--                                        </div>--}}
{{--                                    @endforeach--}}
{{--                              @endforeach--}}

                        </div>
                        <div class="candidates-desc-content mt-4" >
                            <h3 class="">Employers' Feedback <i class="flaticon-star-of-favorites-outline"></i></h3>
                            @foreach($reviews as $row)
                            <div class="candidates-comments-list">
                                <img src="{{asset('icon_02.jpeg')}}" alt="image" width="50">
                                <h5>{{$row->fullname}}</h5>

                                <p>{!! $row->review !!}</p>

                                <div class="rating">
                                    @for($x = 1; $x <= $row->rating; $x++)
                                    <input type="radio"  checked="checked" value="5" /><label for="star5"></label>
                                    @endfor
                                </div>
                            </div>
                            @endforeach

                        </div>

                        @if(isset(Auth::user()->id) && (Auth::user()->is_admin == 2))
                        <div class="candidates-desc-content mb-0">
                            <h3>Leave A Review</h3>

                            <form action="{{route('index.user.review.save')}}" method="POST" class="candidates-leave-comment">
                                {{ csrf_field() }}

{{--                                <div class="rating" >--}}
{{--                                    <input name="rating" class="stars" value="0">--}}
{{--                                    <span class="star">&nbsp;</span>--}}
{{--                                    <span class="star">&nbsp;</span>--}}
{{--                                    <span class="star">&nbsp;</span>--}}
{{--                                    <span class="star">&nbsp;</span>--}}
{{--                                    <span class="star">&nbsp;</span>--}}
{{--                                </div>--}}
                                <div class="row">
{{--                                    <div class="col-lg-6 col-md-12">--}}
{{--                                        <div class="form-group">--}}
{{--                                            <input type="text" class="form-control" name="fullname" placeholder="Your Name">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

{{--                                    <div class="col-lg-6 col-md-12">--}}
{{--                                        <div class="form-group">--}}
{{--                                            <input type="text" class="form-control" name="email" placeholder="Your Email">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group">
                                            <textarea name="review" class="form-control" placeholder="Your Review" required></textarea>
                                        </div>
                                    </div>

{{--                                    <div class="col-lg-12 col-md-12">--}}
{{--                                        <p class="form-cookies-consent">--}}
{{--                                            <input type="checkbox" id="test1">--}}
{{--                                            <label for="test1">I Accept All <a href="{{route('index.terms')}}" target="_blank">Terms & Conditions</a></label>--}}
{{--                                        </p>--}}
{{--                                    </div>--}}

                                    <input type="hidden" name="rating_pro" value="rating">
                                    <input type="hidden" value="{{\Illuminate\Support\Facades\Request::segment(2)}}" name="user_id"/>


                                    <div class="col-lg-12 col-md-12">
                                        <button type="submit" class="default-btn">Post A Review <i class="flaticon-send"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                       @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start Candidates Details Area -->

    @endforeach
@endsection
