@component('mail::message')

    A new client has sent a request for job posting. Click on the link below to view it.

@component('mail::button', ['url' => 'https://artisanoga.com'])
Link
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
