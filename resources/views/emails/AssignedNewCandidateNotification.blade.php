<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<p>
<div  style="font-size: 18px; font-weight: bolder">Candidate(s) has been assigned to you</div>
<div  style="font-size: 16px">Details</div>
<hr />
<div style="font-size: 14px">
{{--    Name {{ $data["candidate_name"] }} <br />--}}
    Job Title: {{ $data["job_title"] }} <br />
    Click <a href="{{ route("login.log") }}">Here</a> to log in to your account on our website to view the candidate's profile and schedule an interview.
    Should you have any questions or require further assistance, please don't hesitate to reach out to your Account Officer. We are here to support you throughout the hiring process.

</div>

</body>
</html>
