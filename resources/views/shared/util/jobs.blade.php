
<div class="col-lg-4 col-md-6">
    <div class="single-job-list-box">
        <h4><a href="{{url('job/'.$row->url)}}">{{ucwords($row->job_title)}}</a></h4>
        <p>
            @if(\Illuminate\Support\Facades\Auth::check())
                @if(\App\Models\JobMerging::where("user_id", \Illuminate\Support\Facades\Auth::user()->id)->where("employer_id", $row->user_id)->where("approved", ">", 0)->where("approved", "!=", 6)->exists())
                    <p>Company: <span class="indust" >{{$row->industry}}</span></p>
                @else
                    <p>Company: <span class="industry" data-bs-toggle="tooltip" data-bs-placement="top" title="You need to be assigned to view Employer's Name">{{$row->industry}}</span></p>
                @endif
            @else
                <p >Company: <span class="industry" data-bs-toggle="tooltip" data-bs-placement="top" title="You need to be assigned to view Employer's Name">{{$row->industry}}</span></p>
            @endif
        </p>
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
            <a href="{{url('job/'.$row->url)}}" class="default-btn">View <i class="flaticon-list-1"></i></a>

        </div>
    </div>
</div>
