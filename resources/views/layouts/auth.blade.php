<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.head')
</head>
<body class="bg-navy-950 !text-[15px] text-white">
    <div class="relative isolate flex min-h-[100svh] items-center justify-center overflow-hidden px-5 py-12">
        <img src="{{ asset('assets/img/kochi-metro-city-skyline-1600.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-30" aria-hidden="true">
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-navy-950/80 via-navy-950/90 to-navy-950" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-96 w-96 rounded-full bg-gold/20 blur-3xl" aria-hidden="true"></div>
        {{ $slot }}
    </div>
</body>
</html>
