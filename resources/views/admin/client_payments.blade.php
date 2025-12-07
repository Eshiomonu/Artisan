@extends('admin.content')
@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Artisan Services</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item">Client <Payments></Payments></li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        @include("shared.components.alert")
        <h2>Client Payments</h2>

        <div class="manage-jobs-table table-responsive">
            <table class="table table-hover">
                <thead>
                <tr>
                    <td>#</td>
                    <td>Name</td>
                    <td>Phone</td>
                    <td>Email</td>
                    <td>Package</td>
                    <td>Amount</td>
                    <td>Payment Method</td>
                    <td>Purchase Date</td>
                    <td>Expiry Date</td>
                    <td>Status</td>
                    <td>Action</td>
                    <td></td>
                </tr>
                </thead>
                <tbody>
                    @foreach($payments as $key => $payment)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $payment->user->full_name }}</td>
                            <td>{{ $payment->phone }}</td>
                            <td>{{ $payment->email }}</td>
                            <td>{{ $payment->user->package }}</td>
                            <td>{{ $payment->cost }}</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->purchase_date)->format("d M, Y") }}</td>
                            <td>{{ !is_null($payment->expiration_date) ? \Carbon\Carbon::parse($payment->expiration_date)->format("d M, Y") : "" }}</td>
                            <td>{{ $payment->status }}</td>
                            <td>
                                @if($payment->status !== "COMPLETED")
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal{{$payment->id}}">
                                        Complete Transaction
                                    </button>
                                @endif
                            </td>

                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal{{$payment->id}}" tabindex="-1" aria-labelledby="exampleModalLabel{{$payment->id}}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                           Are you sure you want to complete this transaction?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <a href="{{url('admin/secure/client/transaction-completed/'. $payment->trx_ref . "/" . $payment->email)}}" class="btn btn-primary">Yes</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
