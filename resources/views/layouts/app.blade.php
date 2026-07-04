<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TradeVision | Global Trade Intelligence</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body>

<div class="wrapper">

    @include('partials.sidebar')

    <div class="main-content">

        @include('partials.navbar')

        <div class="page-content">

            @yield('content')

        </div>

    </div>

</div>

</body>

</html>