<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .active {
            color: red;
        }
    </style>
    <title>Document</title>
</head>
<body>
{{--Add Bootrap 5 to Header--}}
@include('layouts.header')
{{--app.blade.php is the master page--}}
{{--index.blade.php is the child page--}}
{{--about.blade.php is the child page--}}
@yield('content')
@include('layouts.footer')
</body>
</html>
