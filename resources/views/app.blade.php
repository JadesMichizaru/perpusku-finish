<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peminjaman Buku</title>

  @vite(['resources/assets/css/style.css', 'resources/assets/js/main.js'])

  <style>

  </style>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap ICONS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

</head>

<body>
  @include('layouts.navbar')

  @if(View::exists('layouts.home'))
    @include('layouts.home')
  @endif

  @yield('content')

  @include('layouts.footer')

  <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

{{-- Bootstrap Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <!-- GSAP & TextPlugin CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/TextPlugin.min.js"></script>
  <script>
    AOS.init();

    // Konfigurasi GSAP TextPlugin untuk span dengan kelas .text
    document.addEventListener("DOMContentLoaded", function() {
      gsap.registerPlugin(TextPlugin);
      gsap.to(".text", {
        duration: 3.5,
        text: "Perpusku",
        ease: "power2.out",
        delay: 0.5
      });
    });
  </script>
</body>

</html>