@extends('admin.content')
@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Add Note</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{route('admin.home')}}">Home</a></li>
            <li class="item"><a href="">Dashboard</a></li>
            <li class="item">Add Note</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="post-a-new-job-box">
        @if(\Illuminate\Support\Facades\Session::has("success"))
            <div class="alert alert-success m-4">{{ \Illuminate\Support\Facades\Session::get("success") }}</div>
        @endif
        <h3>Add Note</h3>

        <form method="post" action="{{ route('admin.add.note.save')}}"  enctype="multipart/form-data" style="color:#000000;">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Name</label>
                        <input disabled class="form-control" value="{{ $name }}"></input>
                        <input type="hidden" name="user_id" class="form-control" value="{{ $user_id }}"></input>
                    </div>
                </div>

            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                        <label>Note</label>
                        <textarea cols="3" rows="4" class="form-control" placeholder="Note" name="note"></textarea>
                    </div>
                </div>


                <div class="col-lg-12 col-md-12">
                    <button type="submit" class="default-btn">Submit<i class="flaticon-send"></i></button>
                </div>
            </div>
        </form>
            <table class="table mt-4">
                <thead>
                <th>#</th>
                <th>Recruiter's Name</th>
                <th>Notes</th>
                <th>Date</th>
                </thead>
                <tbody>
                @foreach($notes as $key => $note)
                    <tr>
                        <th>{{ $key++ }}</th>
                        <th>{{ $note->users->full_name }}</th>
                        <th>{{ $note->notes }}</th>
                        <th>{{ \Carbon\Carbon::parse($note->created_at)->format("d M, Y") }}</th>
                    </tr>
                @endforeach
                </tbody>
            </table>
    </div>
@endsection
