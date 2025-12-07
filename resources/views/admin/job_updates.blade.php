
@extends('shared.layouts.admin')
@section('content')
    <style>
        #spinner{
            display: none;
        }
        #processing, #completed{
            display: none;
        }

        #searchContainer {
            display: none;
            padding: 20px;
            margin-top: 10px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
        }
        #searchContainer h6 {
            margin-top: 1rem;
        }
        #searchContainer hr {
            margin-top: .35em;
        }
        .status-num {
            margin-top: 2px;
        }
        #showButton {
            cursor: pointer;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>
            Field Recruiters' Candidates
        </h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item">All Candidates </li>
        </ol>
    </div>

    <!-- Start Dashboard Fun Fact Area -->

    <div class="manage-jobs-box">
        @if(Session::has('response'))
            <div class="alert alert-success">{{Session::get("response")}}</div>
        @endif
        <div class="manage-jobs-table table-responsive" style="margin: 0px">
            <div class="alert alert-danger" id="processing">Updating Status...</div>
            <div class="alert alert-success" id="completed">Update Complete</div>
            <div class="d-flex justify-content-between">
                <h2> Field Recruiters' Candidates</h2>
                <div class="d-flex gap-2">
                    <div>

                    </div>
                    <div class="d-flex gap-2" id="showButton">
                        <div>
                            Filter
                        </div>
                        <div class="mt-1">
                            <i class="ri-equalizer-line" id="showButton"></i>
                        </div>
                    </div>
                </div>
            </div>
                        <div id="searchContainer">
                            <div class="spinner-border" id="spinner" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <div>
                                <h6>Search Candidate By Name/Email</h6>
                                <hr />
                                <input type="text" id="candidate_search_item" name="agent_search_item" placeholder="Name/Email">
                                <h6>Search By Date</h6>
                                <hr />
                                <div class="d-flex gap-2">
                                    <input type="text" id="candidateStartDatepicker" placeholder="Start Date">
                                    <input type="text" id="candidateEndDatepicker" placeholder="End Date">
                                </div>
                                <h6>Field Recruiters</h6>
                                <hr />
                                <select name="" id="field_recruiter" class="form-select select2" style="width: 30%" id="job_status">
                                    <option value="">Select Field Recruiter</option>
                                    @foreach($fieldRecruitersAll as $fieldRecruiter)
                                        <option value="{{ \App\Models\User::where("id", $fieldRecruiter->agent_id)->value("identity") }}"> {{\App\Models\User::where("id", $fieldRecruiter->agent_id)->value("full_name") }}</option>
                                    @endforeach
                                </select>
                                <h6>Job Status</h6>
                                <hr />
                                <select name="" id="job_status" class="form-select" style="width: 30%" id="job_status">
                                    <option value="">Select Status</option>
                                    <option value="1">Screened</option>
                                    <option value="2">Rejected</option>
                                    <option value="4">Interviewed</option>
                                    <option value="5">Hired</option>
                                    <option value="7">No Show</option>
                                </select>
                            </div>
                            <hr />
                            <button class="btn btn-primary" id="search">Search</button>
                        </div>
            <hr />
            <div id="stats">
                <div>
                    <h5 class="text-center">Total Stats</h5>
                    <div class="d-flex gap-2 my-3 justify-content-center">
                        <h6 class="status-num">Hired:</h6>
                        <span style="background-color: #e4bc45 !important;" class="badge bg-warning" id="total_candidates">
                            <h6 id="total_hired" >
                                {{ number_format($total_hired, 0)}}
                            </h6>
                        </span>
                        <h6 class="status-num">Screened:</h6>
                        <span style="background-color: #81d66a !important;" class="badge bg-warning" id="total_candidates">
                            <h6 id="total_screened">
                                {{ number_format($total_screened, 0)}}
                            </h6>
                        </span>
                        {{--                        <h6 class="status-num" >Applied: </h6>--}}
                        {{--                        <span  style="background-color: #e05d88 !important;" class="badge bg-warning" id="total_candidates">--}}
                        {{--                            <h6 id="total_applied">{{ number_format($total_applied, 0)}}</h6>--}}
                        {{--                        </span>--}}
                        <h6 class="status-num" >Interviewed:</h6>
                        <span style="background-color: #616ce6 !important;" class="badge bg-warning" id="total_candidates">
                            <h6  id="total_interviewed">{{ number_format($total_interviewed, 0)}}</h6>
                        </span>
                        <h6 class="status-num">Rejected:</h6>
                        <span   style="background-color: #e2af40 !important;" class="badge bg-warning" id="total_candidates">
                            <h6 id="total_rejected">{{ number_format($total_rejected, 0)}}</h6>
                        </span>
                        <h6 class="status-num">No Show:</h6>
                        <span style="background-color: rgb(96, 234, 190) !important;" class="badge bg-warning" id="total_candidates">
                            <h6  id="total_no_show">{{ number_format($total_no_show, 0)}}</h6>
                        </span>
                    </div>
                </div>
                <hr />
                <h5 class="text-center">Today's Stats</h5>
                <div class="d-flex gap-2 my-3 justify-content-center">
                    <h6 class="status-num">Hired:</h6>
                    <span style="background-color: #e4bc45 !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_hired">
                            {{ number_format($today_hired, 0)}}
                        </h6>
                    </span>
                    <h6 class="status-num">Screened:</h6>
                    <span style="background-color: #81d66a !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_screened">
                            {{ number_format($today_screened, 0)}}
                        </h6>
                    </span>
                    {{--                    <h6 class="status-num">Applied: </h6>--}}
                    {{--                    <span style="background-color: #e05d88 !important;" class="badge bg-warning" id="total_candidates">--}}
                    {{--                        <h6  id="today_applied">--}}
                    {{--                            {{ number_format($today_applied, 0)}}--}}
                    {{--                        </h6>--}}
                    {{--                    </span>--}}
                    <h6 class="status-num">Interviewed:</h6>
                    <span style="background-color: #616ce6 !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_interviewed">
                            {{ number_format($today_interviewed, 0)}}
                        </h6>
                    </span>
                    <h6 class="status-num">Rejected:</h6>
                    <span style="background-color: #e2af40 !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_rejected">
                            {{ number_format($today_rejected, 0)}}
                        </h6></span>
                    <h6 class="status-num">No Show:</h6>
                    <span style="background-color: rgb(96, 234, 190) !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_no_show">
                            {{ number_format($today_no_show, 0)}}
                        </h6>
                    </span>
                </div>
            </div>
            <div class="manage-jobs-table table-responsive">

                <table class="table table-bordered" id="myTabl">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Field Recruiter</th>
                        <th>Account Officer</th>
                        <th>Candidates</th>
                        <th>Cand. Email</th>
                        <th>Employer</th>
                        <th>Job</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody id="candidates">
                    @include("admin.sub_tables.candidate_fr_mgt")
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Status Change Modal -->
    <div class="modal fade" id="statusChangeModal" tabindex="-1" aria-labelledby="statusChangeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusChangeModalLabel">Confirm Status Change</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to change the status? This cannot be reversed
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmStatusChangeBtn">Yes, Change</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <!-- End Dashboard Fun Fact Area -->
    <script>

        $(document).on('click', ".pager li a", function (e){
            e.preventDefault();


            var page = $(this).attr('href').split('page=')[1];
            var startDate = $(this).attr('href').split('startDate=')[1];
            var endDate = $(this).attr('href').split('endDate=')[1];
            var fieldRecruiter = $(this).attr('href').split('fieldRecruiter=')[1];
            var job_status = $(this).attr('href').split('job_status=')[1];
            console.log("page ", page)
            fetch_data(startDate, endDate, fieldRecruiter, job_status);
        })


        const fetch_data = (startDate, endDate, fieldRecruiter, job_status) => {
            const protocol = window.location.protocol;
            $.ajax({
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                url: protocol + "//" + window.location.host + "/admin/secure/candidates/search?startDate="+startDate+"&endDate="+endDate+"&fieldRecruiter="+fieldRecruiter+"&job_status="+job_status,
                success:function(data){
                    // console.log("dats is here", data)
                    $('tbody').empty().html(data);
                },
                error: function(err){
                    console.log('AJAX load did not work', err);
                }
            })
        }


        $(document).ready(function(){
            $("#showButton").click(function(){
                $("#searchContainer").slideToggle("slow");
            });
        });

        let selectedUserId = null;
        let newStatus = null;
        let currentSelect = null;

        $(document).ready(function() {
            $('.select2').select2();

            $('#candidateStartDatepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                orientation: 'bottom',
            });
            $('#candidateEndDatepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                orientation: 'bottom',
            });
        });


        $(document).on("click", "#search", function() {
            const startDate = $("#candidateStartDatepicker").val() + " 00:00:00";
            const endDate = $("#candidateEndDatepicker").val() + " 23:59:59";
            const fieldRecruiter = $("#field_recruiter").val();
            const job_status = $("#job_status").val();
            const url = '{{ url('admin/secure/candidates/search') }}';
            const spinner = $("#spinner");
            spinner.css("display", "block")

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                }
            });
            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                data: {
                    startDate,
                    endDate,
                    fieldRecruiter,
                    job_status,
                },
                success:function(data) {
                    // console.log("data is ", data)
                    spinner.css("display", "none")

                    $("#stats").empty().html(data.number_html)
                    $("#candidates").empty().html(data.html)

                },
                error: function (error, textStatus, errorThrown) {
                    console.log("Error is ", error);

                }
            });
        });

        let typingTimers; // Timer variable
        const typingDelay = 2000; // 10 seconds delay

        $(document).on("keyup", "#candidate_search_item", function () {
            clearTimeout(typingTimers); // Clear previous timer

            typingTimers = setTimeout(function () {
                console.log("Including that on after 10 seconds");

                const search_item = $("#candidate_search_item").val();
                console.log("Search item is:", search_item);
                const spinner = $("#spinner");
                spinner.css("display", "block")

                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                    }
                });

                const url = '{{ url('admin/secure/field-recruiters/candidates/all') }}';
                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
                    data: { search_item },
                    success: function (data) {
                        // console.log("data is ", data)
                        spinner.css("display", "none")

                        $("#candidates").empty().html(data.html)
                    },
                    error: function (error) {
                        console.log("Error:", error);
                    }
                });

            }, typingDelay);

            // Execute after 10 seconds
        });

        $(document).on("change", ".status-select", function () {
            newStatus  = $(this).val();
            selectedUserId = $(this).data("user-id");

            // Perform AJAX or form submission here
            console.log('User ID:', selectedUserId);
            console.log('New Status:', newStatus);

            if (newStatus !== "") {
                let modal = new bootstrap.Modal(document.getElementById('statusChangeModal'));
                modal.show();
            }
        });

        document.getElementById('confirmStatusChangeBtn').addEventListener('click', function () {

            // Perform AJAX or form submission here
            console.log('User ID:', selectedUserId);
            console.log('New Status:', newStatus);
            updateStatus(selectedUserId, newStatus)


            // Close modal
            let modal = bootstrap.Modal.getInstance(document.getElementById('statusChangeModal'));
            modal.hide();

            // Optional: send AJAX request
            // $.post('/update-status', { user_id: selectedUserId, status: newStatus, _token: '{{ csrf_token() }}' }, function(response) {
            //     location.reload(); // or show a toast
            // });
        });


        function updateStatus(jobMergingIds, selectedvalues){


            const processing = document.getElementById("processing");
            const completed = document.getElementById("completed");
            processing.style.display = "block"
            completed.style.display = "none";

            const jobMergingId = jobMergingIds
            const selectedValue = selectedvalues;
            const data = {
                jobMergingId,
                selectedValue
            }

            console.log("working on the tab", selectedValue);
            console.log("identity", jobMergingId);
            if (selectedValue === "") {
                alert("Kindly select a status");
            } else {
                const url = '{{ url('admin/secure/update-job-candidate-status') }}';
                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
                    data: data,
                    success: function (data) {
                        console.log("data is ", data)
                        if (data.msg === "success") {
                            processing.style.display = "none";
                            completed.style.display = "block";
                            console.log("sometimes ", selectedUserId)
                            const resultCell = document.getElementById(`result-cell-${selectedUserId}`);
                            console.log(`result-cell-${selectedUserId}`)
                            console.log('result-cell-', selectedUserId)
                            console.log('result-cell-', resultCell)
                            resultCell.innerHTML = data.status;



                        } else {
                            processing.style.display = "none";
                            completed.style.display = "block";
                            completed.text("Error Occurred. Try Again.");
                        }
                    },
                    error: function (error) {
                        console.log("Error:", error);
                    }
                });
            }
        }
    </script>


@endsection
