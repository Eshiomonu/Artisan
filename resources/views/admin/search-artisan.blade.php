@extends('admin.content')
@section('content')

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>{{$title}}</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="dashboard.html">Home</a></li>
            <li class="item"><a href="dashboard.html">Dashboard</a></li>
            <li class="item">{{$title}}</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <div class="manage-jobs-table table-responsive">
            <h3 class="mb-4">Search For Artisans</h3>
            <form action="{{route('admin.user.filter-artisan')}}" method="post" class="login" >
                @csrf
                <div class="form-group">
                    <label for="services">Services</label>
                    <select name="services" id="" class="form-select">
                        <option value="">Select a Service</option>
                        @foreach($services as $row)
                            <option value="{{ $row->title }}">{{ $row->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mt-4">
                    <label for="states">States</label>
                    <select name="states" id="" class="form-select">
                        <option value="">Select a State</option>
                        @foreach($states as $row)
                            <option value="{{ $row->name }}">{{ $row->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mt-4">

                    <button type="submit" class="btn default-btn"><span class="icon"><i class="ri-search-2-line"></i></span> Search</button>
                </div>
            </form>
        </div>
    </div>

@endsection
