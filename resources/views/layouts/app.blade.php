<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', '3Website Terpadu') }}</title>
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @stack('styles')
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<style>
    body {
      background: url('@yield('background_image', asset('images/rumah_kodiklat.jpg'))') 
                  no-repeat center center fixed;
      background-size: cover;
      /* Smooth transition untuk background image */
      transition: background-image 0.6s ease-in-out;
    }
    
    /* Fade-in animation saat halaman load */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: inherit;
      opacity: 0;
      animation: backgroundFadeIn 0.8s ease-in-out forwards;
      z-index: -1;
    }
    
    @keyframes backgroundFadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }
  </style>
<body>
  
    <div id="app">
        {{-- Konten utama dari layout modul akan masuk di sini --}}
        @yield('body')
    </div>
    
      @stack('scripts') {{-- Pastikan ini ada SETELAH bootstrap --}}
</body>
</html>

