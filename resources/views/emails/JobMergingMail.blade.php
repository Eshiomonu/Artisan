@component('mail::message')
    Dear {{$details["candidate_name"]}},

    I am delighted to inform you that your application for the {{ $details["job_title"] }} at {{$details["company_name"]}}, posted on the ArtisanOga platform, has been successful. Your profile has been matched to {{$details["company_name"]}} account, and they are interested in proceeding with your application.

    {{$details["company_name"]}} will be in touch with you shortly to arrange an interview and discuss the next steps of the hiring process. We encourage you to prepare for the interview and showcase your skills and qualifications.

    We wish you the best of luck and thank you for choosing ArtisanOga for your job search. If you have any questions or need further assistance, please feel free to reach out to our support team.

    <a href="https://artisanoga.com/account/login" style="background-color: goldenrod; padding: 1rem 2rem;"> View Application</a>
{{--@component('mail::button', ['url' => 'https://artisanoga.com/account/login'])--}}
{{--    Link--}}
{{--@endcomponent--}}

    Best regards,
    HR Team,
    ArtisanOga Ltd

@endcomponent
