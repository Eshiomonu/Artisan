@extends('admin.content')
@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Employer Candidate Assessment</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Candidate Assessment</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Manage Jobs Area -->
    <div class="manage-jobs-box">
        <div class="d-flex justify-content-between">
            <h3>Employer Candidate Assessment</h3>
        </div>
        <form action="{{ route("admin.employer.update-candidate-skill") }}" method="POST" class="mt-4">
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
                <select name="candidate" id="" class="form-select select2">
                    @foreach($candidates as $key => $value)
                        <option value="{{ $value->identity }}">{{ $value->full_name }}({{ $value->phone }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </form>
    </div>
@endsection
