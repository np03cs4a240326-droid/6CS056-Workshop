<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute Management System')</title>
</head>
<body>

   @include('components.navbar')

    <main>
        <x-alert />
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>