
@foreach($users as $key => $user)
    <tr  data-user-id="{{ $user->merging_identity }}">

        <td>{{ $key + 1 }}</td>
        <td>{{ \App\Models\User::where("id", $user->agent_id)->value("full_name")   }}</td>
        <td>{{\App\Models\Recruiters::where("id", $user->recruiter_id)->value("name") }}</td>
        <td>
            @if(!empty($user->artisan_id))
                {{ \App\Models\User::where("id", $user->artisan_id)->value("full_name")}}
            @else
                {{ \App\Models\User::where("id", $user->user_id)->value("full_name")}}
            @endif

        </td>
        <td>{{$user->email }}</td>
        <td>{{ $user->industry }}</td>
        <td>{{ $user->job_title  }}</td>
        <td id="result-cell-{{$user->merging_identity}}">
            @php
                $status = $user->approved;
            @endphp
            @if($status == 0)
                Applied
            @elseif($status == 1)
                Screened
            @elseif($status == 2)
                Rejected
            @elseif($status == 4)
                Interviewed
            @else
                Hired
            @endif
        </td>
        <td>{{ \Carbon\Carbon::parse($user->updated_at ?? null)->format("d M, Y") }}</td>
        <td>
            <select name="status_change" id="status_change-{{ $user->merging_identity ?? null }}" class="form-select dropdown status-select"  data-user-id="{{ $user->merging_identity ?? null }}" data-current-status="{{ $user->approved ?? null }}" style="width: 8rem">
                <option value="">Select Status</option>
                <option value="0">Applied</option>
                <option value="1">Screened</option>
                <option value="2">Rejected</option>
                <option value="4">Interviewed</option>
                <option value="5">Accepted</option>
                <option value="7">No Show</option>
            </select>
        </td>
    </tr>
@endforeach

{{--<tr>--}}
{{--    <td colspan="16">--}}
{{--        {!! $users->appends(request()->query())->links('admin.pagination.custom') !!}--}}
{{--    </td>--}}
{{--</tr>--}}
