@extends('admin.content')
@section('content')


    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Assign Recruiter</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item"><a href="">Dashboard</a></li>
            <li class="item">Assign Recruiter</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <div class="all-applicants-box">

        @if(session('error'))
            <div class="notification-alert alert alert-danger alert-dismissible fade show" role="alert">
                {{session('error')}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        @endif

        @if(session('response'))
            <div class="notification-alert alert alert-success alert-dismissible fade show" role="alert">
                {{session('response')}}
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
    @endif

            <form action="{{ route("employer.job.assign-recruiter-to-job") }}" method="post">
                @csrf
                <input name="identity" type="hidden" value="{{ $id }}">
                <div class="form-group">
                    <label for=""></label>
                    <select name="recruiter" class="form-select">
                        <option value="1">Tina</option>
                        <option value="2">Amara</option>
                        <option value="3">Temitope</option>
                        <option value="4">Daniel</option>
                        <option value="5">Jonathan</option>
                        <option value="6">Titilayo</option>
                        <option value="8">Busola</option>
                        <option value="9">Afolabi</option>
                        <option value="10">Opeyemi</option>
                        <option value="11">Jessica</option>
                        <option value="12">Caleb</option>
                        <option value="13">Hannah</option>
                    </select>
                    <button type="submit" class="btn btn-warning my-4">Assign</button>
                </div>
            </form>
@endsection
