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
        @if(session('response'))
            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                {{session('response')}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        @endif


        <div class="others-options d-flex justify-content-between">
            @if($title === "Artisan Management")
                <input type="hidden" value="artisan" id="artisan" class="form-control" />

                <div class="option-item">
                    <a href="{{route('admin.user.mgt.create')}}" class="default-btn">Create Artisan <i class="flaticon-plus"></i></a>
                </div>
            @else
                <input type="hidden" value="employer" id="employer" class="form-control" />


            @endif
            <div class="form-group">
                <input type="text" name="serach" id="serach" class="form-control" />
            </div>
        </div>

        <div class="manage-jobs-table table-responsive">
            <table class="table table-bordered" id="myTabl">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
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
        const employer = $("#employer").val()
        const artisan = $("#artisan").val()
        $(document).ready(function(){
            const fetch_data = (page, seach_term) => {
                if(seach_term === undefined){
                    seach_term = "";
                }
                $.ajax({
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    // url:  "management?page="+page+"&search_item="+seach_term,
                    url: "http://" + window.location.host + "/admin/secure/user/management?page="+page+"&search_item="+seach_term+"&artisan="+artisan+"&employer="+employer,
                    success:function(data){
                        $('tbody').html('');
                        $('tbody').html(data);
                    },
                    error: function(err){
                        console.log('AJAX load did not work', err);
                    }
                })
            }
            $('body').on('keyup', '#serach', function(){
                var status = $('#status').val();
                var seach_term = $('#serach').val();
                var page = $('#hidden_page').val();
                clearTimeout(timer);

                timer = setTimeout(() => {
                    fetch_data(1, seach_term);
                }, waitTime);
            });

        });
    </script>
@endsection
