<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="theme-color" content="#0F4C3A" />
    <title inertia>{{ config('app.name', 'ZIS Digital Multi-Masjid') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    @viteReactRefresh
    @vite(['resources/css/zis-mobile.css', 'resources/js/zis-mobile.jsx'])
    @inertiaHead
  </head>
  <body class="bg-[#EDEBE3] text-[#12261E] antialiased">
    @inertia
  </body>
</html>
