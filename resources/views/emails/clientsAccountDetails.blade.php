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

  <h4>Hello {{ $data["fullname"] }}</h4>,

  <p> A new employer account has been created for you on ArtisanOga Portal and your job(s) has been posted.</p>

  <p> To access your screened candidates, you will have to activate your account. </p>

 <p>
    Activation lets you view the candidates' profiles, schedule an interview, and accept or reject the screened candidates.
   __________________________________________________________________________
 </p>
   <p>
    Activate your account by clicking on the link below.
    </p>
   <p>
       https://artisanoga.com/register/{{ $data["identity"] }}
       __________________________________________________________________________
   </p>
   <p>
    If the above URL doesn’t work, copy and paste it into your browser.
   </p>
    <p>
        In case you are stuck, please write to us for assistance and one of our Client Service Officers would be happy to help.
        Regards,

    </p>

</body>
</html>
