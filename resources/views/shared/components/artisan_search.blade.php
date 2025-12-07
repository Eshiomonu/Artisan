<div class="row">
    @foreach($artisan_services as $row)
        <div class="col-lg-6 col-md-6">
            <div class="featured-candidates-box">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-sm-6">
                        <div class="candidates-box-content">
                            @include('shared.util.candidate')
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6">
                        <div class="featured-candidates-hire">
                            <ul class="job-other-info">
                                <li>Top Rated</li>
                                <li class="featured">Featured</li>
                            </ul>
                            {{--                                    <a href="#" class="default-btn">Hire Me <i class="flaticon-list-1"></i></a>--}}
                            <a href="{{url('user/'.$row->identity)}}" class="default-btn">View Profile <i class="flaticon-list-1"></i></a>
                            <a href="{{ route("home.request.candidate", ["identity" => $row->identity, "name" => $row->full_name, "phone" => $row->phone]) }}" class=" mt-2" style="height: 3rem; width: 9rem; background-color: black; color: white; padding: 10px 58px 16px 15px; border-radius: 10px">Hire Me</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
<div class="row">

{{$artisan_services->links()}}
