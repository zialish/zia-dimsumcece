<!DOCTYPE html>
<html lang="id" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dimsum Cece')</title>

    <link rel="apple-touch-icon" sizes="180x180"
        href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32"
        href="{{ asset('assets/img/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16"
        href="{{ asset('assets/img/favicons/favicon-16x16.png') }}">
    <link rel="shortcut icon" type="image/x-icon"
        href="{{ asset('assets/img/favicons/favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">

    <style>
        .bg-soft-warning {
            background-color: #FFF3E8;
        }
        .text-cece {
            color: #8B3E24;
        }
        .btn-cece {
            background-color: #8B3E24;
            border-color: #8B3E24;
            color: #fff;
        }
        .btn-cece:hover {
            background-color: #713B26;
            border-color: #713B26;
            color: #fff;
        }
        .nav-avatar {
            width: 28px;
            height: 28px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>

<body>
    @include('layouts.guest.header')

    <main class="main" id="top">
        @yield('content')
    </main>

    @include('layouts.guest.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
</body>

</html>
