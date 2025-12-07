@extends('admin.content')
@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Add Candidate Review</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item"> Add Candidate Review</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        @include("shared.components.alert")
        <div class="d-flex justify-content-between">
            <h3>Add Candidate Review</h3>
        </div>
        <form action="{{ route("admin.employer.add-review") }}" method="POST" class="mt-4">
            @csrf
            <div class="form-group mb-4">
                <label for="" class="mb-2">Employer</label>
                <select name="employers" id="artisan_skills" class="form-select select2">
                    @foreach($employers as $key => $value)
                        <option value="{{ $value->id }}">{{ $value->full_name }}({{ $value->phone }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-4">
                <label for="" class="mb-2">Candidate</label>
                <select name="user_id" id="" class="form-select select2">
                    @foreach($candidates as $key => $value)
                        <option value="{{ $value->identity }}">{{ $value->full_name }}({{ $value->phone }})</option>
                    @endforeach
                </select>
            </div>
            <textarea name="review" id="" cols="30" rows="10" class="form-control"></textarea>
            <div class="form-group">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </form>
    </div>
@endsection
