@extends('home.layouts.content')
@section("title","Complete your profile")
@section('content')
    <!-- Start Page Banner Area -->
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2 style="font-size: 40px;">You're almost done!</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Banner Area -->
    <div class="about-area pt-100 center post-a-new-job-box">
        <div class="container col-lg-8">
            <h1 class="mbr-section-title mbr-white pb-3 mbr-fonts-style display-1">
                STEP 2/2</h1>
            <p class="mbr-section-text">Tell us more about what you do and we'll match you with the right jobs.</p>

            <div class="mbr-section-text mbr-white pb-3 ">
                <p class="mbr-text mbr-fonts-style display-7"></p>
                <form method="post" action="{{route('index.register.artisan.two')}}">
                    {{ csrf_field() }}
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Years of Experience</label>
                            <input type="number" name="WorkExperience" placeholder="Years of Experience"
                                   class="form-control" required="true">
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Your Service Category</label>
                            <select name="BusinessCategory" class="form-control" required="true">
                                <option>Select your service category</option>
                                @foreach($category as $row)
                                    <option value="{{$row->title}}">{{$row->title}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Website Address (Optional)</label>
                            <input type="url" name="WebsiteAddress" placeholder="Website Address (Optional)"
                                   class="form-control">
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                            <label>Please describe what you do</label>
                            <textarea name="ServiceDescription" required="true" class="form-control" row="10" col="10"
                                      placeholder="I can do ..."></textarea>
                        </div>
                    </div>
                    @foreach($old_request as $old_request_)
                        <input type="hidden" name="old_request[]" value="{{ $old_request_ }}">

                    @endforeach

                    <button type="submit" name="Next" class="btn btn-lg btn-black icon-caret-right" style="background: orange;">&nbsp;SUBMIT
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection
