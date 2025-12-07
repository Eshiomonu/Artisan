@extends('home.layouts.content')
@section('content')

    <!-- Start Job List Area -->
    <div class="pay-page ptb-100">
        <div class="container">
            <div class="card">
                <div class="card-body page-completed">
                    <div class="img">
                        <img src="{{ asset("_images/correct.png") }}" alt="" style="margin: 0px !important;">
                    </div>
                    <h4>Payment Completed. Click <a href="{{ route('employer.job.request') }}">here</a> to continue</h4>

                </div>
            </div>
        </div>
    </div>
@endsection
