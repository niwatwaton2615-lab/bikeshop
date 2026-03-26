<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'laravel')</title>
    {{-- Bootstrap --}}

    <link rel="stylesheet" href="css\style.css">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <script src="{{ 'js/jquery-3.6.0.min.js' }}"></script>
    <script src="{{ asset('js/angular.min.js') }}"></script>
    {{-- FontAwesome --}}
    <link rel="stylesheet" href="{{ asset('vendor/font-awesome/css/all.css') }}">
    {{-- Toast --}}
    <link rel="stylesheet" href="{{ asset('vendor/toastr/toastr.min.css') }}">

</head>

<body>

    {{-- left 2 right 2 = 4 + 8 = 12
    <div class="col-md-8 col-md-offset-2">2</div> --}}


    <nav class="navbar navbar-default navbar-static-top">
        <div class="container">

            @include('components.navbar')

        </div>
    </nav>


    <div class="container">
        @yield('content')
    </div>



    {{-- Bootstrap --}}
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    {{-- Toast --}}
    <script src="{{ asset('vendor/toastr/toastr.min.js') }}"></script>

    @if (session('msg'))
        @if (session('ok'))
            <script>
                toastr.success("{{ session('msg') }}")
            </script>
        @else
            <script>
                toastr.success("{{ session('msg') }}")
            </script>
        @endif
    @endif

    @yield('bottom-script-area')

</body>

</html>


<style>
    /* div {
        height: 40rem;
        border: 2px solid #222;
    } */
</style>
