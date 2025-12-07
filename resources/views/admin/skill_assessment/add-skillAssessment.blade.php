@extends('admin.content')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Create Skill Assessment</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item"><a href="">Dashboard</a></li>
            <li class="item">Create Skill Assessment</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">
        <h3>Create Skill Assessment</h3>



        <form method="post" action="{{route('admin.user.save-skill')}}" enctype="multipart/form-data"  role="form">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" placeholder="Enter Title" class="form-control" required="true">
                    </div>
                    <div class="form-group">
                        <label>Skill Type</label>
                        <select name="skill_type" id="" class="form-select">
                            <option value="SS">Soft Skill</option>
                            <option value="TS">Technical Skill</option>
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="default-btn">Create <i class="flaticon-send"></i></button>

        </form>
    </div>




@endsection
