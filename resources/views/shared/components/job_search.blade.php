
<div class="row" id="employer_jobs">
    @foreach($employers_job as $row)
        @include('shared.util.job_search')
    @endforeach
    {{$employers_job->links("shared.components.general_custom_link")}}

</div>
