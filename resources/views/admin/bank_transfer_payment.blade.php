@extends('admin.content')
@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Artisan Services</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item">Bank Transfers</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        @include("shared.components.alert")
        <h2>Payments</h2>

        <div class="manage-jobs-table table-responsive">
            <table class="table table-hover">
                <thead>
                <tr>
                    <td>#</td>
                    <td>Name</td>
                    <td>Bank Transferred To</td>
                    <td>Phone</td>
                    <td>Package</td>
                    <td>First Deposit</td>
                    <td>Balance</td>
                    <td>Payment Method</td>
                    <td>Purchase Date</td>
{{--                    <td>Expiry Date</td>--}}
{{--                    <td>Status</td>--}}
{{--                    <td>Action</td>--}}
                    <td></td>
                </tr>
                </thead>
                <tbody>
                    @foreach($payments as $key => $value)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $value->depositor_name }}</td>
                            <td>{{ $value->bank }}</td>
                            <td>{{ $value->phone }}</td>
                            <td>{{ $value->package }}</td>
                            <td>&#x20A6; {{ $value->amount }}</td>
                            <td>&#x20A6; {{ $value->balance }}</td>
                            <td>{{ $value->payment_method }}</td>
                            <td>{{ \Carbon\Carbon::parse($value->created_at)->format("d M, Y")  }}</td>
{{--                            <td>{{ !is_null($value->expiration_date) ? \Carbon\Carbon::parse($value->expiration_date)->format("d M, Y") : "" }}</td>--}}
{{--                            <td>{{ $value->status }}</td>--}}
{{--                            <td>--}}
{{--                                @if($value->status === "INACTIVE")--}}
{{--                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#example{{ $value->id }}">--}}
{{--                                        Activate--}}
{{--                                    </button>--}}
{{--                                @else--}}
{{--                                    @if($value->status !== "COMPLETED")--}}
{{--                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#deactivate{{ $value->id }}">--}}
{{--                                            Deactivate--}}
{{--                                        </button>--}}
{{--                                    @endif--}}
{{--                                @endif--}}
{{--                                <!-- Modal -->--}}
{{--                                <div class="modal fade" id="example{{ $value->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">--}}
{{--                                    <div class="modal-dialog">--}}
{{--                                        <div class="modal-content">--}}
{{--                                            <div class="modal-header">--}}
{{--                                                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>--}}
{{--                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--                                            </div>--}}
{{--                                            <div class="modal-body">--}}
{{--                                                Are you sure you want to Activate this user's package?--}}
{{--                                            </div>--}}
{{--                                            <div class="modal-footer">--}}
{{--                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>--}}
{{--                                                <a href="{{url('admin/secure/client/bank-transfer/activate/'. $value->trx_id )}}" class="btn btn-warning text-white">Yes</a>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="modal fade" id="deactivate{{ $value->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">--}}
{{--                                    <div class="modal-dialog">--}}
{{--                                        <div class="modal-content">--}}
{{--                                            <div class="modal-header">--}}
{{--                                                <h5 class="modal-title" id="exampleModalLabel">Deactivate Package</h5>--}}
{{--                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--                                            </div>--}}
{{--                                            <div class="modal-body">--}}
{{--                                                Are you sure you want to deactivate this user's package?--}}
{{--                                            </div>--}}
{{--                                            <div class="modal-footer">--}}
{{--                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>--}}
{{--                                                <a href="{{url('admin/secure/client/bank-transfer/deactivate/'. $value->trx_id )}}" class="btn btn-warning text-white">Yes</a>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @if($value->status !== "COMPLETED")--}}
{{--                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $value->id }}">--}}
{{--                                        Completed--}}
{{--                                    </button>--}}
{{--                                @endif--}}

{{--                                <!-- Modal -->--}}
{{--                                <div class="modal fade" id="exampleModal{{ $value->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">--}}
{{--                                    <div class="modal-dialog">--}}
{{--                                        <div class="modal-content">--}}
{{--                                            <div class="modal-header">--}}
{{--                                                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>--}}
{{--                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--                                            </div>--}}
{{--                                            <div class="modal-body">--}}
{{--                                                Are you sure you want to complete this transaction?--}}
{{--                                            </div>--}}
{{--                                            <div class="modal-footer">--}}
{{--                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>--}}
{{--                                                <a href="{{url('admin/secure/client/bank-transfer/transaction-completed/'. $value->trx_id )}}" class="btn btn-primary text-white">Yes</a>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </td>--}}
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
