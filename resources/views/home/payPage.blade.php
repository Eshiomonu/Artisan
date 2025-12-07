@extends('home.layouts.content')
@section('content')
    <?php  $currency =  $location["country"] == "Nigeria" ? 'NGN' : "$";  ?>
        <!-- Start Job List Area -->
    <div class="pay-page ptb-100">

        <div class="container">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h4>
                            <span>{{$package}} Package &nbsp

                        </h4>
                        <h4>  {{ $currency }} {{ number_format($amount, 2) }}</h4>
                    </div>
                    <hr />
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            Taxes & Fees
                        </div>
                        <div>
                            {{ $currency }} {{number_format(0, 2)}}
                        </div>
                    </div>
                    <hr />
                    <div class="d-flex justify-content-between mb-5">
                        <h5>Total</h5>
                        <h5> {{ $currency }} {{ number_format($amount, 2) }}</h5>
                        <?php $trx_id = substr(rand(0,time()), 0, 7); ?>
                    </div>
                    <form>

                        @if(isset(\Illuminate\Support\Facades\Auth::user()->id))
                            <input type="hidden" name="user_id" value="{{\Illuminate\Support\Facades\Auth::id()}}" id="user_id"  class="form-control">
                        @endif
                        <input type="hidden" name="package" value="{{ $package }}" id="package">
                        <input type="hidden" class="form-control" name="expectedAmount" value="{{ $amount }}" id="amounts">
                        <input type="hidden" name="package" value="{{ $package }}" id="plan">
                        <input type="hidden" name="public_key" value="{{env("PUBLIC_KEY")}}" id="pub_key" />
                        <input type="hidden" name="tx_ref" value="artisanoga-{{$trx_id}}" id="trx_id" />
                        @csrf
                        <div class="form-group">
                            <div class="row mb-4">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="mb-2">Name</label>
                                        <input type="text"  readonly="true" id="name" value="{{\Illuminate\Support\Facades\Auth::user()->company_name}}" name="name" placeholder="Full Name" class="form-control" >
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="mb-2">Email</label>
                                        <input type="email" readonly="true" id="email" value="{{\Illuminate\Support\Facades\Auth::user()->email}}" name="cardNumber" placeholder="Enter Email" class="form-control" >
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="mb-2">Phone Number</label>
                                        <input type="text" readonly="true" id="phone" value="{{\Illuminate\Support\Facades\Auth::user()->phone}}" name="phone" placeholder="Phone" class="form-control" >
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" value="{{ $currency }}" name="sam" id="currency" style="color: black">
                            <button onclick="makePayment()" type="button" class="default-btn w-100">Continue ></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script src="https://checkout.flutterwave.com/v3.js"></script>
    <script>
        function makePayment() {
            const trx_id = $("#trx_id").val();
            const amount = $("#amounts").val();
            const email = $("#email").val();
            const phone = $("#phone").val();
            const name = $("#name").val();
            const package = $("#package").val();
            const user_id = $("#user_id").val();
            const currency = $("#currency").val();
            console.log("currency ", currency)
            console.log("trx_id is ", amount)
            const curr = currency == "$" ? "USD" : "NGN"
            if(user_id){
                if(email && phone && name){
                    FlutterwaveCheckout({
                        public_key: "{{env("PUBLIC_KEY")}}",
                        tx_ref: trx_id,
                        amount: amount,
                        currency: curr,
                        payment_options: "",
                        callback: function(payment) {
                            $.ajax({
                                type: "get",
                                url: "{{url("verify-payment")}}" + "/" + trx_id + "/" + amount + "/NGN/" + package + "/" + name + "/" + email + "/" + phone ,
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

        function verifyTransactionOnBackend(transactionId) {
            // Let's just pretend the request was successful
            setTimeout(function() {
                window.verified = true;
            }, 200);
        }
    </script>
@endsection
