@extends('shared.layouts.users')
@section('content')
    <style>
        #title{
            width: 2px !important;
        }
        .option-list a{
            background-color:  #ffa836 !important;
        }
    </style>
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Jobs</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Invoices</li>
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
        <h2>Invoices</h2>

        <div class="manage-jobs-table table-responsive payments">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th id="title">#</th>
                    <th>Invoice Date</th>
                    <th>Employer</th>
                    <th>Job Title</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                @foreach($invoices as $key => $payment)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->created_at)->format("d M, Y")  }}</td>
                        <td>{{ $payment->users->full_name }}</td>
                        <td>{{ $payment->jobs->job_title }}</td>
                        <td>
                            @if($payment->status == 2)
                                @if($payment->percentage == 100)
                                    <h6><span class="badge badge-success">Paid</span></h6>
                                @else
                                    <h6><span class="badge badge-warn">Half Payment</span></h6>
                                @endif
                            @elseif($payment->status == 4)
                                <h6><span class="badge badge-success">Paid</span></h6>
                            @elseif($payment->status == 1 || $payment->status == 3 )
                                <h6><span class="badge badge-warn">Waiting for Approval...</span></h6>
                            @else
                                <h6><span class="badge badge-danger">Unpaid</span></h6>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route("employers.showInvoice", [ "id" => $payment->identity, "status" => $payment->status]) }}" class="btn btn-primary btn-sm text-white">View</a>

                        </td>
                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>
    </div>
    <!-- End Manage Jobs Area -->

@endsection
