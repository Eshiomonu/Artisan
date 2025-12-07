<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        .inner-container{
            padding: 2rem 3rem;
            border-radius: 1rem;
        }

        .container{
            margin: 0 auto;
            width: 100%;
        }
        .inner-header{
            font-weight: bolder;
            font-size: 1.4rem;
            margin: 1rem 0rem 1.5rem 0rem;


        }
        body{
            background-color: #e0e0fd;
        }
        .code{
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="inner-container">
        Hi {{$details["full_name"]}},
        <p>
        We hope this message finds you well. We regret to inform you that your account on our platform has been temporarily suspended due to a violation of our terms of service guidelines.
        </p>
        <p>
         The suspension is a result of the following reasons:
        </p>
        <p>
            {!! $details["message"] !!}
        </p>
        <p>
            You can reach out to our support team support@artisanoga.com
        </p>
        Support Team <br />
        ArtisanOGA

    </div>
</div>
</body>
</html>
