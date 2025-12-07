
@foreach($users as $key => $user)
    <tr  data-user-id="{{ $user->merging_identity }}">
        <td>{{ $key + 1 }}</td>
        <td>{{ $user->full_name }}</td>
        <td>{{ \App\Models\Recruiters::where("id", $user->recruiter_id)->value("name") }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->industry }}</td>
        <td>{{ $user->job_title }}</td>
        <td id="result-cell-{{$user->merging_identity}}">
            @if($user->approved == 0)
                Applied
            @elseif($user->approved == 1)
                Screened
            @elseif($user->approved == 2)
                Rejected
            @elseif($user->approved == 4)
                Interviewed
            @elseif($user->approved == 5)
                Hired
            @elseif($user->approved == 7)
                No Show
            @else
                No Status
            @endif
        </td>
        <td>{{ \Carbon\Carbon::parse($user->updated_at)->format("d M, Y") }}</td>
        <td>
            <select name="status_change" id="status_change-{{ $user->merging_identity }}" class="form-select dropdown status-select"  data-user-id="{{ $user->merging_identity }}" data-current-status="{{ $user->approved }}" style="width: 8rem">
                <option value="">Select Status</option>
                <option value="0">Applied</option>
                <option value="1">Screened</option>
                <option value="2">Rejected</option>
                <option value="4">Interviewed</option>
                <option value="5">Hired</option>
                <option value="7">No Show</option>
            </select>
        </td>
    </tr>
@endforeach

<tr>
    <td colspan="16">
        {!! $users->appends(request()->query())->links('admin.pagination.custom') !!}
    </td>
</tr>
