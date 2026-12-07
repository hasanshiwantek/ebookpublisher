<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Publishing Geeks Lead</title>
</head>
<body>
<p>@if($_REQUEST['name'] != null) Name: {{$_REQUEST['name']}}@endif</p>   
<p>@if($_REQUEST['email'] != null) Email: {{$_REQUEST['email']}}@endif</p>
<p>@if($_REQUEST['phone'] != null) Phone Address: {{$_REQUEST['phone']}}@endif</p>
<p>@if($_REQUEST['message'] != null) Message:{{$_REQUEST['message']}}@endif</p>
<p>@if($_REQUEST['pageurl'] != null) Page URL: {{$_REQUEST['pageurl']}}@endif</p>



</body>
</html>