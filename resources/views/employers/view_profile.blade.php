@extends('home.layouts.content')
@section("title","Employer Profile")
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
                                        <img src="{{asset('storage/'.$rows->profile_image)}}" alt="image">
                                    @else
                                        <a href="#"><img src="{{asset('icon_02.jpeg')}}" alt="image"></a>
                                    @endif
                                </div>
                                <div class="information-box" style="padding-bottom: 30px; padding-left: 150px !important;padding-top: 25px !important;">
                                    <h3>{{$rows->business_name}}</h3>
                                    <span>{{ \App\Models\Category::where("id", $rows->business_category)->value("name") }}</span>
                                </div>

                                <ul class="information-list-box" >
                                    <li>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span><i class="flaticon-calendar"></i> Member Since</span>
                                            {{date(' jS \of F Y', strtotime($rows->created_at))}}
                                        </div>
                                    </li>

                                </ul>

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
                                <h3>About Us <i class="flaticon-user-1"></i></h3>
                                <p>{!! $rows->service_description  !!} </p>
                            </div>



                            <div class="candidates-desc-content">
                                @if($errors->any())
                                    {!! implode('', $errors->all('<div style="fon-size: 20px">:message</div>')) !!}
                                @endif

                                <div class="candidates-desc-content mt-4" >
                                    <h3 class="">Reviews <i class="flaticon-star-of-favorites-outline"></i></h3>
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

                                @if(isset(Auth::user()->id) && (Auth::user()->role == "Artisan"))
                                    <div class="candidates-desc-content mb-0">
                                        <h3>Leave A Review</h3>
                                        <form action="{{route('index.user.review.employer.save')}}" method="POST" class="candidates-leave-comment">
                                            {{ csrf_field() }}
                                            <div class="row">

                                                <div class="col-lg-12 col-md-12">
                                                    <div class="form-group">
                                                        <textarea name="review" class="form-control" placeholder="Your Review" required></textarea>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="rating_pro" value="rating">
                                                <input type="hidden" value="{{\Illuminate\Support\Facades\Request::segment(3)}}" name="user_id"/>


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
