@extends('shared.layouts.users')
@section('content')
    <style>
        #title{
            width: 2px !important;
        }
        .option-list a{
            background-color:  #ffa836 !important;
        }
        #card, #c_payment{
            display: none;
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

    <div class="row">
        <div class="col-md-9">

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
                <?php

                    if ($paymentInvoice->percentage == 75){
                        if ($paymentInvoice->status == 0){
                            $total = ($paymentInvoice->vat * $paymentInvoice->total) + $paymentInvoice->total;
                            $totalToPay = ($paymentInvoice->vat * $paymentInvoice->amount) + $paymentInvoice->amount;
                            $tax = $paymentInvoice->vat * $paymentInvoice->total;
                        }else if ($paymentInvoice->status == 2){
                            $total = ($paymentInvoice->vat * $paymentInvoice->balance) + $paymentInvoice->balance;
                            $totalToPay = ($paymentInvoice->vat * $paymentInvoice->balance) + $paymentInvoice->balance;
                            $tax = $paymentInvoice->vat * $paymentInvoice->balance;
                        }else{

                            $total = ($paymentInvoice->vat * $paymentInvoice->total) + $paymentInvoice->total;
                            $tax = $paymentInvoice->vat * $paymentInvoice->total;
                            $totalToPay = $paymentInvoice->total + $tax;

                        }

                    }else{
                        $total = ($paymentInvoice->vat * $paymentInvoice->total) + $paymentInvoice->total;
                        $tax = $paymentInvoice->vat * $paymentInvoice->total;
                        $totalToPay = ($paymentInvoice->vat * $paymentInvoice->amount) + $paymentInvoice->amount;

                    }
                ?>
                <div class="manage-jobs-table table-responsive invoice">
                    <div class="row">
                        <div class="col-md-3">
                            <header>
                                invoice Number
                            </header>
                            <h3>{{ $paymentInvoice->invoice_number }}</h3>
                        </div>
                        <div class="col-md-3">
                            <header>
                                Invoice status
                            </header>
                            @if($paymentInvoice->status == 2)
                                @if($paymentInvoice->percentage == 100)
                                    <h6><span class="badge badge-success">Paid</span></h6>
                                @else
                                    <h6><span class="badge badge-warn">Half Payment</span></h6>
                                @endif
                            @elseif($paymentInvoice->status == 4)
                                <h6><span class="badge badge-success">Paid</span></h6>
                            @elseif($paymentInvoice->status == 1 || $paymentInvoice->status == 3 )
                                <h6><span class="badge badge-warn">Waiting for Approval...</span></h6>
                            @else
                                <h6><span class="badge badge-danger">Unpaid</span></h6>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <header>
                                Billed to
                                <h4>{{ $paymentInvoice->users->full_name }}</h4>
                                <div>{{ $paymentInvoice->users->email }}</div>
                                <div>{{ $paymentInvoice->users->phone }}</div>
                            </header>
                        </div>
                        <div class="col-md-3">
                            <header>
                                Invoice date
                            </header>
                            <h3>{{ \Carbon\Carbon::parse($paymentInvoice->created_at)->format("d M, Y") }}</h3>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="invoice-header my-5 px-5 py-3">
                        Description
                    </div>
                    <div class="my-5">
                        @if($paymentInvoice->status != 2)
                            <div class="d-flex justify-content-between">
                                <h6 class="mt-3">
                                    Initial Payment (75%)
                                </h6>
                                <h6 class="mt-3">&#x20A6;  {{ number_format($paymentInvoice->amount,2) }}</h6>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between">
                            <h6 class="mt-3">
                                Balance (25%)

                            </h6>
                            <h6 class="mt-3">&#x20A6;  {{ number_format($paymentInvoice->balance,2) }}</h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="mt-3">
                                VAT Tax (7.5%)
                            </h6>
                            <h6 class="mt-3">&#x20A6;  {{ number_format($tax,3) }}</h6>
                        </div>
                    </div>

                </div>
                <div>
                    <div class="invoice-header d-flex justify-content-between  px-5 py-3">
                        <div><h5>Total</h5> </div>
                        <div>&#x20A6;  {{ number_format($total, 2) }} </div>
                    </div>
                </div>
                @if($paymentInvoice->status > 0 )

                    <h5 class="mt-5 mb-4 ">Transaction</h5>
                    <table class="table">
                        <thead  class="invoice-header">
                        <th>Transaction Date</th>
                        <th>Payment Gateway</th>
                        <th>Transaction ID</th>
                        <th>Amount</th>
                        </thead>
                        <tbody>
                        @foreach($paymentInvoice->payments as $payment)

                            <tr>
                                <td>{{ \Carbon\Carbon::parse($payment->created_at)->format("d M, Y") }}</td>
                                <td>{{ $payment->payment_gateway }}</td>
                                <td>{{ $payment->transaction_id }}</td>
                                <td>&#x20A6; {{ number_format($payment->amount, 2) }}</td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
        @if(\Illuminate\Support\Facades\Auth::user()->role != "Admin")
            @if($paymentInvoice->status == 0 || $paymentInvoice->status == 1 || $paymentInvoice->status == 2 || $paymentInvoice->status == 3)
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mt-4">
                                @if($paymentInvoice->status == 0)
                                    Amount
                                @else
                                    Balance
                                @endif

                                to Pay</h5>
                            <h2 >&#x20A6; {{ number_format($totalToPay, 2) }}</h2>
                            <hr>
                            Payment Method
                            <form action="{{ route("employer.bank-transfer.submit") }}" method="post" id="bank_transfer">
                                @csrf
                                <select name="payment_option" id="payment" class="form-select" onchange="getSelectedValue()">
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Card">Card</option>
                                </select>
                                <div class="form-group mb-4">
                                    <label for="" class="mb-2">Bank Paid Into</label>
                                    <select id="" class="form-select" required name="bank">
                                        <option value="">Select Bank</option>
                                        <option value="Zenith Bank">Zenith Bank</option>
                                        <option value="UBA Bank">UBA</option>
                                        <option value="Access Bank">Access Bank</option>
                                    </select>
                                </div>

                                <input type="hidden" name="email"  id="email" value="{{  $paymentInvoice->users->email }}" />
                                <input type="hidden" name="status"  id="status" value="{{  $paymentInvoice->status }}" />
                                <input type="hidden" name="percentage"  id="percentage" value="{{  $paymentInvoice->percentage }}" />
                                <input type="hidden" name="identity"  id="percentage" value="{{  $paymentInvoice->identity }}" />
                                <input type="hidden" name="phone"  id="phone" value="{{  $paymentInvoice->users->phone }}" />
                                <input type="hidden" name="name"  id="name" value="{{  $paymentInvoice->users->full_name }}" />
                                <input type="hidden" name="user_id" id="user_id" value="{{  $paymentInvoice->users->id }}" />
                                <input type="hidden" name="status" id="status" value="{{  $paymentInvoice->status }}" />
                                <input type="hidden" name="identity"  id="identity" value="{{ $paymentInvoice->identity }}" />
                                <input type="hidden" name="amount"  id="amount" value="{{ $totalToPay }}" />
                                <input type="hidden" name="percentage"  id="percentage" value="{{ $paymentInvoice->percentage }}" />
                                @if($paymentInvoice->status < 3)
                                    <button class="btn btn-success mt-3 btn-block" type="submit">Submit</button>
                                @endif
                            </form>
                            <form id="c_payment" onchange="getCardPayment()">
                                @csrf
                                <select name="" id="card_option" class="form-select">
                                    <option value="Card">Card</option>
                                    <option  value="Bank Transfer">Bank Transfer</option>
                                </select>
                                <button onclick="makePayment()" class="btn btn-success mt-3 btn-block" type="button">Pay</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endif
        @if(\Illuminate\Support\Facades\Auth::user()->role == "Admin")
            <div class="col-md-3"><!-- Button trigger modal -->
{{--                @if($paymentInvoice->status != 4)--}}
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal{{$paymentInvoice->identity}}">
                        Confirm Payment
                    </button>
{{--                @endif--}}
                <!-- Modal -->
                <div class="modal fade" id="exampleModal{{$paymentInvoice->identity}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you Confirm this payment?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <form action="{{ route("admin.payment.confirm") }}" method="post">
                                    @method("PATCH")
                                    @csrf
                                    <input type="hidden" name="identity" value="{{ $paymentInvoice->identity }}">
                                    <input type="hidden" name="status" value="{{ $paymentInvoice->status }}">
                                    <button type="submit" class="btn btn-primary">Confirm</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <script src="https://checkout.flutterwave.com/v3.js"></script>
    <!-- End Manage Jobs Area -->
    <script>
        function getSelectedValue() {
            // Get the select element by its ID
            var selectElement = document.getElementById("payment");

            // Get the selected value
            var selectedValue = selectElement.value;

            if(selectedValue == "Card"){
                const bank_transfer = document.getElementById("bank_transfer");
                bank_transfer.style.display = "none";
                const card = document.getElementById("c_payment");
                card.style.display = "block";
            }
        }
        function getCardPayment() {
            // Get the select element by its ID
            var selectElement = document.getElementById("card_option");

            // Get the selected value
            var selectedValue = selectElement.value;
            console.log("value is ", selectedValue)
            if(selectedValue == "Bank Transfer"){
                const cards = document.getElementById("c_payment");
                cards.style.display = "none";
                const bank_transfer = document.getElementById("bank_transfer");
                bank_transfer.style.display = "block";
            }
        }

        function makePayment() {

            const amount = $("#amount").val();
            const identity = $("#identity").val();
            const email = $("#email").val();
            const phone = $("#phone").val();
            const name = $("#name").val();
            const status = $("#status").val();
            const percentage = $("#percentage").val();
            const user_id = $("#user_id").val();
            const trx_id = generateUniqueNumbers(8)


            if(user_id){
                if(email && phone && name){
                    FlutterwaveCheckout({
                        public_key: "{{env("FLUTTERWAVE_PUBLIC_KEY")}}",
                        tx_ref: trx_id,
                        amount: amount,
                        currency: "NGN",
                        payment_options: "card",
                        callback: function(payment) {
                            $.ajax({
                                type: "get",
                                url: "{{url("verify-payment")}}" + "?trx_id="+ trx_id + "&identity=" + identity + "&status=" + status + "&amount=" + amount + "&name="  + name + "&email=" + email + "&phone=" + phone ,
                                data: "data",
                                dataType: "dataType",
                                success: function (response){

                                }
                            })
                        },
                        onclose: function(incomplete) {
                            if (incomplete || window.verified === false) {
                                document.querySelector("#payment-failed").style.display = 'block';
                            } else {
                                document.querySelector("form").style.display = 'none';
                                if (window.verified == true) {
                                    document.querySelector("#payment-success").style.display = 'block';
                                } else {
                                    document.querySelector("#payment-pending").style.display = 'block';
                                }
                            }
                        },
                        meta: {
                            consumer_id: 23,
                            consumer_mac: "92a3-912ba-1192a",
                        },
                        customer: {
                            email: email,
                            phone_number: phone,
                            name: name,
                        },
                        customizations: {
                            title: "ArtisanOGA limited",
                            logo: "{{asset("artisanOga.png")}}",
                        },
                    });
                }else{
                    alert("Complete the form");
                }
            }else{
                window.location.href = `https://${window.location.host}/account/login`;

            }
        }
        function generateUniqueNumbers(count) {
            // Get the current time in milliseconds and convert to microseconds
            const microseconds = Date.now();

            // Convert to a string and get the last 8 digits
            const uniqueID = microseconds.toString().slice(-11);

            return uniqueID;
        }

    </script>

@endsection
