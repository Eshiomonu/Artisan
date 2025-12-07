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
    <div  style="font-size: 18px; font-weight: bolder">New Job Post</div>
    <div  style="font-size: 16px">Details</div>
    <hr />
    <div style="font-size: 14px">
        company Name {{ $data["company_name"] }} <br />
        Job Title: {{ $data["job"] }} <br />
        Phone: {{ $data["phone"] }}
    </div>

</body>
</html>
