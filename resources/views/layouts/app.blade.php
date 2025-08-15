@php
    $userRole = Auth::user()->role;
    $redirectUrl = 'navigation';

switch ($userRole){
    //Admin
    case 1:
    $redirectUrl = 'layouts.navigation-admin';
    break;
    //Pembina
    case 2:
    $redirectUrl = 'layouts.navigation-pbn';
    break;

    default:
    $redirectUrl = 'layouts.navigation';

    break;

}
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" sizes="32x32" href="/Logoambalan.png">
        <title>KHALANSA</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="/css/flickity.css" rel="stylesheet" media="screen">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans">
            @include($redirectUrl)
            <x-javascript></x-javascript>

        
            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </body>
</html>
