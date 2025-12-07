@extends('home.layouts.content')
@section('content')

    <!-- Start Job List Area -->
    <div class="pay-page ptb-100">
        <div class="container">
            <div class="card">
                @if($errors->any())
                    {!! implode('', $errors->all('<div>:message</div>')) !!}
                @endif
                <div class="card-body">
                    @include("shared.components.alert")
                    <div class="d-flex justify-content-between">
                        <h4>
                            <span>{{$package}} Package &nbsp

                        </h4>
                        <h4>&#8358; {{ number_format($amount, 2) }}</h4>
                    </div>
                    <hr />
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            Taxes & Fees
                        </div>
                        <div id="tax_amount">
                            &#8358; {{number_format(0, 2)}}
                        </div>
                    </div>
                    <hr />
                    <div class="d-flex justify-content-between mb-5">
                        <h5>Total</h5>
                        <h5 >&#8358; {{ number_format($amount, 2) }}</h5>
                        <?php $trx_id = substr(rand(0,time()), 0, 7); ?>
                    </div>
                    <form action="{{ url("free-plan-payment") }}" method="post">
                        <input type="hidden" name="amount" value="1000" id="amount">
                        @if(isset(\Illuminate\Support\Facades\Auth::user()->id))
                            <input type="hidden" name="user_id" value="{{\Illuminate\Support\Facades\Auth::id()}}" id="user_id"  class="form-control">
                        @endif
                        <input type="hidden" name="package" value="{{ $package }}" id="package">
                        <input type="hidden" name="plan" value="{{ $plan }}" id="package">
                        <input type="hidden" name="trx_ref" value="artisanoga-{{$trx_id}}" id="trx_id" />
                        <input type="hidden" name="expectedAmount" value="{{ $amount }}" id="package">

                        @csrf
                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="mb-2">Company Name</label>
                                    <input type="text"  readonly="true" id="name" value="{{\Illuminate\Support\Facades\Auth::user()->company_name}}" name="name" placeholder="Company Name" class="form-control" >
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="mb-2">Email</label>
                                    <input type="email" readonly="true" id="email" value="{{\Illuminate\Support\Facades\Auth::user()->email}}" name="email" placeholder="Enter Email" class="form-control" >
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label class="mb-2">Phone Number</label>
                                <input type="text" readonly="true" id="phone" value="{{\Illuminate\Support\Facades\Auth::user()->phone}}" name="phone" placeholder="Phone" class="form-control" >
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label class="mb-2">No of Candidate</label>
                                <input type="text" id="no_of_candidates" required name="no_of_candidates" placeholder="No of Candidate" class="form-control" >
                            </div>
                        </div>
                        <button type="submit" class="default-btn w-100">Continue ></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script>
        $('#no_of_candidate').on('keyup change', function() {
            const package = $('#package').val();
            let amount = 0;
            if(package == "Essential")
                amount = 10000
            else if(package == "Premium")
                amount = 25000
            else if(package == "Premium Plus")
                amount = 35000
            else if(package == "Enterprise")
                amount = 50000

            let total = amount * this.value;

            $("#amount").val(total)
        });
    </script>
@endsection
