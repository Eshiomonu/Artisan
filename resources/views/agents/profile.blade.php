@extends('shared.layouts.users')
@section('content')

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Profile</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{'/'}}">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Profile</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <div class="my-profile-box">
        @if($errors->any())
            {{ implode('', $errors->all('<div>:message</div>')) }}
        @endif
        <h3>Profile Details</h3>

        @if(session('response'))
            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                {{session('response')}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        @endif

        <form method="post" action="{{ route('agent.update.save')}}"  enctype="multipart/form-data" style="color:#000000;">
            {{ csrf_field() }}
            @method('patch')
            <input type="hidden" name="id" value="{{ \Illuminate\Support\Facades\Auth::user()->identity }}">
            <div class="row align-items-center ">
                <div class="col-12 d-flex justify-content-center employer mb-5">
                    <div class="d-flex flex-column">
                        <div class="d-flex justify-center">
                            @if(!empty(Auth::user()->profile_image))
                                <img src="{{asset('storage/'. Auth::user()->profile_image)}}" class="picture" alt="image" id="blah">
                            @else
                                <img src="{{asset('assets/images/user.png')}}" width="100" alt="image" id="blah">
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" class="form-control" placeholder="Full Name" name="full_name"  value="{{Auth::user()->full_name}}" required>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Email address</label>
                        <input type="email" class="form-control" placeholder="Email address" name="email"  value="{{Auth::user()->email}}" readonly required>
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" class="form-control"   value="{{Auth::user()->phone}}" name="phone" required >
                    </div>
                </div>


                <div class="col-xl-12 col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Business Name</label>
                        <input type="text" class="form-control" placeholder="Business Name" required  value="{{Auth::user()->company_name}}" name="business_name">
                    </div>
                </div>



                <div class="col-lg-12 col-md-12">
                    <button type="submit" class="default-btn">Submit Now <i class="flaticon-send"></i></button>
                </div>
            </div>
        </form>
    </div>

    <script>
        /*------------------- View and check size of Image before Upload --------------------------*/

        imgInp.onchange = evt => {
            const [file] = imgInp.files
            if (file) {
                blah.src = URL.createObjectURL(file)
            }
        }
    </script>
@endsection
