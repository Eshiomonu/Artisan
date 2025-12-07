@extends('admin.content')
@section('content')
    <style>
        .my-badge{
            padding: .5rem 1rem .4rem 0rem;
            border-radius: 10px;
        }
        .orange{
            background: orange;
            color: white;
        }
        .blue{
            background: #05057e;
            color: white;
        }
        .green{
            background: #1e9d1e;
            color: white;
        }
        .badge-secondary{
            background-color: red;
            margin-right: .5rem;
        }
        .skill-th, .skill-td{
            width: .5rem !important;
        }
        .margins{
            margin-left: 1rem;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>{{$title}}</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item">{{$title}}</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        @if(Session::has('response'))
            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                {{Session::get('response')}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        @endif

        <div class="alert alert-success activate-alert" id="activate-alert">Candidates Activated Successfully.</div>
        <div class="alert alert-primary processing-alert" id="processing-alert">Processing. Please Wait...</div>
        <div class="others-options d-flex justify-content-between">
            @if($title === "Artisan Management")
                <input type="hidden" value="artisan" id="role">
{{--                <input type="hidden" value="artisan" id="artisan" class="form-control" />--}}

{{--                <div class="option-item">--}}
{{--                    <a href="{{route('admin.user.mgt.create')}}" class="default-btn">Create Artisan <i class="flaticon-plus"></i></a>--}}
{{--                </div>--}}
               <button class="default-btn" id="activate">Activate</button>
            @else
                <input type="hidden" value="employer" id="role">

{{--                <input type="hidden" value="employer" id="employer" class="form-control" />--}}

{{--                <div class="option-item">--}}
{{--                    <a href="{{route('admin.employer.mgt.create')}}" class="default-btn">Create Employer <i class="flaticon-plus"></i></a>--}}
{{--                </div>--}}

            @endif
            <div class="form-group d-flex">
                <input type="text" name="serach" placeholder="Name, Email..." id="serach" class="form-control margins" />
                <input type="text" name="location" placeholder="Location..." id="location" class="form-control margins" />
                @if($title === "Artisan Management")
{{--                    <input type="text" placeholder="Location..." name="location" id="location" class="form-control margins" />--}}
                    <select name="category" id="category" class="form-select margins">
                        <option value="">Select Skills</option>
                        @foreach($db_skills as $db_skill)
                            <option value="{{ $db_skill->name }}">{{ $db_skill->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
        </div>

        <div class="manage-jobs-table table-responsive">
            <table class="table table-bordered" id="myTabl">
                <thead>
                <tr>
                    <th>
                        <div class="form-check">
                            <input class="form-check-input" disabled type="checkbox" value="" id="flexCheckIndeterminate">
                        </div>
                    </th>
                    <th>Full Name</th>
                    <th>Scheduled</th>
                    <th>Employability</th>
                    <th>Soft Skill</th>
                    <th>Archived</th>
                    <th>Partner</th>
                    <th>Whatsapp</th>
                    <th>Location</th>
{{--                    <th class="skill-th">Skills</th>--}}
                    <th>Email</th>
                    <th>Date of Birth</th>
                    @if($title === "Artisan Management")
                    <th>Category</th>
                    @endif
                    <th>Status</th>
                    <th>Blocked</th>
                    <th>Phone</th>
                    <th>Guarantor Name</th>
                    <th>Guarantor Phone</th>
                    <th>Guarantor Email</th>
                    <th>Guarantor Address</th>
                    <th>Availability</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                    @include("admin.sub_tables.artisan-mgt")
                </tbody>
            </table>
        </div>
    </div>


    <!-- End Manage Jobs Area -->
    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script>
        let timer;
        const waitTime = 1000;
        const role = $("#role").val()
        console.log("role", role)

        $(document).ready(function(){

            $(document).on('click', ".pager li a", function (e){
                e.preventDefault();

                var page = $(this).attr('href').split('page=')[1];
                var search_item = $(this).attr('href').split('search_item=')[1];
                var location = $(this).attr('href').split('location=')[1];
                var category = $(this).attr('href').split('category=')[1];
                var artisan = $(this).attr('href').split('artisan=')[1];
                var employer = $(this).attr('href').split('employer=')[1];
                console.log("page ", page)
                fetch_data(page, search_item, location, category, artisan, employer);
            })


            const fetch_data = (page, seach_term = "", location = "", category = "", artisan = "", employer = "") => {
                const protocol = window.location.protocol;
                if(seach_term === undefined){
                    seach_term = "";
                }
                $.ajax({
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    url: protocol + "//" + window.location.host + "/admin/secure/user/management?page="+page+"&location="+location+"&role="+role+"&category="+category+"&search_item="+seach_term+"&artisan="+artisan+"&employer="+employer,
                    success:function(data){
                        // console.log("dats is here", data)
                        $('tbody').empty().html(data);
                    },
                    error: function(err){
                        console.log('AJAX load did not work', err);
                    }
                })
            }
            $('body').on('keyup', '#serach', function(){
                var status = $('#status').val();
                var seach_term = $('#serach').val();
                var location = $('#location').val();
                var page = $('#hidden_page').val();
                var category = $('#category').find(":selected").val();

                clearTimeout(timer);

                timer = setTimeout(() => {
                    fetch_data(1, seach_term, location, category, "", "");
                }, waitTime);
            });
            $('body').on('keyup', '#location', function(){
                var status = $('#status').val();
                var seach_term = $('#serach').val();
                var location = $('#location').val();
                var page = $('#hidden_page').val();
                var category = $('#category').find(":selected").val();
                console.log("location is ", category)

                clearTimeout(timer);
                console.log("location is ", location)
                timer = setTimeout(() => {
                    fetch_data(1, seach_term, location, category, "", "");
                }, waitTime);
            });

            $('body').on('change', '#category', function(){
                var status = $('#status').val();
                var seach_term = $('#serach').val();
                var location = $('#location').val();
                var category = $('#category').find(":selected").val();
                console.log("location is ", category)
                var page = $('#hidden_page').val();
                clearTimeout(timer);

                timer = setTimeout(() => {
                    fetch_data(1, seach_term, location, category, "", "");
                }, waitTime);
            });
        });
    </script>
@endsection
