@extends('admin.content')
@section('content')
    <style>
        img.status{
            width: 1rem;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Employer's Jobs</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Employer's Jobs</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <div class="d-flex justify-content-between">
            <h3>Employer's Jobs</h3>

            <div class="form-group">
                <input type="text" name="serach" id="serach" class="form-control" />
            </div>
        </div>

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

        <div class="manage-jobs-table table-responsive">
            <table class="table table-bordered" id="myTabl">
                <thead>
                <tr>
                    <th>FullName</th>
                    <th>Company</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Recruiter</th>
                    <th>Closed</th>
                    <th>Approved</th>
                    <th>Job Title</th>
                    <th>View</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                    @include("admin.sub_tables.employer-jobs")
                </tbody>
            </table>
            {!! $jobs->links('admin.pagination.custom') !!}

        </div>
    </div>
    <!-- End Manage Jobs Area -->

    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script>
        $(document).ready(function(){
            console.log("contry", "{{ url('country') }}")
            const fetch_data = (page, seach_term) => {
                if(status === undefined){
                    status = "";
                }
                if(seach_term === undefined){
                    seach_term = "";
                }
                $.ajax({
                    url:"/search-employer-jobs?page="+page+"&search_item="+seach_term,
                    success:function(data){
                        $('tbody').html('');
                        $('tbody').html(data);
                    }
                })
            }
            $('body').on('keyup', '#serach', function(){
                var status = $('#status').val();
                var seach_term = $('#serach').val();
                var page = $('#hidden_page').val();
                console.log("search is ", seach_term)
                fetch_data(page, seach_term);
            });

        });
    </script>
@endsection
