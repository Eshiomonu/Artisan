@extends('home.layouts.content')
@section('content')
    <!-- Start Page Banner Area -->
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>BANK TRANSFER</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page Banner Area -->

    <!-- Start About Area -->
    <div class="pay-page ptb-100">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    @if(\Illuminate\Support\Facades\Session::has("msg"))
                        <div class="alert alert-success">{{ \Illuminate\Support\Facades\Session::get("msg") }}</div>
                    @endif
                    <?php  $currency =  ($location["country"] == "Nigeria") ? "NGN" : "$"; ?>
                    <input type="hidden" value="{{ $currency }}" id="currency">

                    @include("shared.components.alert")
                    <div class="bank-transfer">
                        <div>
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    {!! implode('', $errors->all('<div>:message</div>')) !!}
                                </div>
                            @endif
                        </div>
                        @include("shared.components.alert")
                        <h4>Please Complete the form after payment</h4>
                        <div class="account-details">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Naira Accounts:</h5>
                                    <h6 class="mb-3">ZENITH BANK, 1015255690, Artisan Oga Ltd</h6>
                                    <h6>UBA, 1020641475, Artisan Oga Ltd</h6>
                                </div>
                                <div class="col-md-6">
                                    <h5>Dollar Account:</h5>
                                    <h6>ACCESS BANK, 1862512766, Artisan Oga Ltd</h6>
                                    <h5>Euro Account</h5>
                                    <h6>Zenith Bank, 5080430125, Artisan Oga Ltd</h6>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route("employers.generate-invoice") }}" method="POST">
                            <input type="hidden" style="color: black" name="currency" value="{{ $currency == "$" ? "USD" : "NGN" }}">
                            @csrf
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">Bank Paid Into</label>
                                <select id="" class="form-select" required name="bank">
                                    <option value="">Select Bank</option>
                                    <option value="Zenith Bank">Zenith Bank</option>
                                    <option value="UBA Bank">UBA</option>
                                    <option value="Access Bank">Access Bank</option>
                                </select>
                            </div>
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">Type of Payment</label>
                                <select id="" class="form-select" required name="type_of_payment">
                                    <option value=""> Type of Payment</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Mobile App">Mobile App</option>
                                    <option value="ATM Transfer">ATM Transfer</option>
                                    <option value="POS">POS</option>
                                </select>
                            </div>
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">Select Package</label>
                                <select name="package" id="package" class="form-select" required>
                                    <option value="">Select Package</option>
                                    <option value="Silver">Silver <?php echo  $currency == "$" ? "(99 USD)" : "(25k NGN)"; ?></option>
                                    <option value="Gold">Gold <?php  echo $currency == "$" ? "(149 USD)" : "(35k NGN)"; ?></option>
                                    <option value="Platinum">Platinum <?php echo  $currency == "$" ? "(199 USD)" : "(50k NGN)"; ?></option>
                                </select>
                            </div>
                            <input type="hidden" name="currency" value=" <?php echo  $currency == "$" ? "USD" : "NGN"; ?>" >
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">No Of Candidate(s)</label>
                                <input type="text"  id="no_of_candidate" class="form-control expand" required name="no_of_candidate">
                            </div>
                            <div class="mb-3">
                                I am paying
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="75" name="percentage" id="seventy">
                                <label class="form-check-label" for="flexRadioDefault1">
                                   75%
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" value="100" name="percentage" id="hundred" checked>
                                <label class="form-check-label" for="flexRadioDefault2">
                                    100%
                                </label>
                            </div>
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">Amount</label>
                                <input type="text" id="amount" class="form-control expand" required name="amount">
                            </div>
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">Balance</label>
                                <input type="text" value="0" id="balance" class="form-control expand" required name="balance">
                            </div>
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">Depositor's Name</label>
                                <input type="text" class="form-control expand" required name="depositor_name">
                            </div>
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">Location</label>
                                <input type="text" class="form-control expand" required name="location">
                            </div>
                            <div class="form-group mb-4">
                                <label for="" class="mb-2">Teller(optional)</label>
                                <input type="text" class="form-control expand"  name="teller">
                            </div>
                            <div class="form-group mb-4">
                                <button type="submit" class="default-btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script>
        $('#package').on('change', function() {
            const package = this.value;
            let amount = 0;
            const currency = $("#currency").val();
            amount = assignAmount(currency, package)
            let total = amount * $("#no_of_candidate").val();
            const seventy = $("input[name='percentage']:checked").val();
            seventy === 75 ?  calculateTotalAndBalance(75, amount, 1) : calculateTotalAndBalance(100, amount, 1)


        });
        $('#seventy').on('change', function() {
            const value = $('input[name="percentage"]:checked').val()

            const package = $('#package').find(":selected").val();
            const currency = $("#currency").val();


            let amount = 0;
            amount = assignAmount(currency, package)
            const no_of_candidate = $('#no_of_candidate').val() > 0 ?  $('#no_of_candidate').val() : 1
            calculateTotalAndBalance(75, amount, no_of_candidate,)
        });

        $('#hundred').on('change', function() {
            const value = $('input[name="percentage"]:checked').val()
            const package = $('#package').find(":selected").val();
            const currency = $("#currency").val();

            let amount = 0;
            amount = assignAmount(currency, package)
            const no_of_candidate = $('#no_of_candidate').val() > 0  ?  $('#no_of_candidate').val() : 1
            calculateTotalAndBalance(100, amount, no_of_candidate)
        });


        $('#no_of_candidate').on('keyup change', function() {
            const package = $('#package').find(":selected").val();
            const currency = $("#currency").val();

            let amount = 0;
            amount = assignAmount(currency, package)
            let total = amount * this.value;

            const seventy = $("input[name='percentage']:checked").val();
            seventy === 75 ?  calculateTotalAndBalance(75, total, 1) : calculateTotalAndBalance(100, total, 1)
        });

        function calculateTotalAndBalance(percentage, amount, no_of_candidate){
            const percentageBalance = 100 - percentage
            console.log("percentage ", percentage)
            let paidAmount = (percentage/100) * amount * no_of_candidate;
            let balance = (percentageBalance/100) * amount * no_of_candidate;

            displayAmount(paidAmount, balance)
        }

        function displayAmount(paidAmount, balance){

            $("#amount").val(paidAmount)
            $("#balance").val(balance > 0 ? balance : 0)
        }
        function assignAmount(currency, package, amount = 0){

            if(currency !== "$"){
                if(package === "FREE")
                  return   amount = 10000
                else if(package === "Silver")
                  return   amount = 25000
                else if(package === "Gold")
                  return   amount = 35000
                else if(package === "Platinum")
                  return   amount = 50000
            }else{
                if(package === "Silver")
                  return   amount = 99
                else if(package === "Gold")
                  return   amount = 149
                else if(package === "Platinum")
                 return    amount = 199
            }
        }
    </script>
@endsection
