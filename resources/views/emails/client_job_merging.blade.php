<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>New Account</title>
</head>
<body>

<h4>Hello {{ $details["fullname"] }}</h4>,
<p>
    We’re pleased to inform you that a new candidate has been screened and added to your dashboard:
</p>
* Name: {{ $details["candidate_name"] }}
* Role: {{ $details["job_title"] }}

Log in to your account to view details and invite them for an interview.

Login: https://artisanoga.com/account/login
</body>
</html>
