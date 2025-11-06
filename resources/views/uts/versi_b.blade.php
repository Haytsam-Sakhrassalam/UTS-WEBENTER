<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Soal Essay: Document Object Model (Halaman B)</title>
  {{-- JS dari file dom.js --}}
  <script src="{{ asset('js/dom.js') }}" defer></script>
  <style>
    body { font-family: Arial, sans-serif; line-height: 1.5; margin: 16px; }
    #basket { padding: 8px; margin-top: 12px; border: 1px solid #000; }
    img { width: 150px; height: auto; margin-right: 6px; cursor: pointer; }
    .d-flex { display: flex; }
    .justify-content-between { justify-content: space-between; }
    .btn { display:inline-block; padding:.5rem .75rem; border:1px solid #ccc; border-radius:6px;
           text-decoration:none; color:#000; }
    .btn-outline-secondary { border-color:#6c757d; }
    .btn-outline-secondary.disabled { opacity:.5; pointer-events:none; }
  </style>
</head>
<body id="bd">
  <h1>Soal Essay: Document Object Model</h1>

  <div>
    <img id="img1" src="{{ asset('thumbnails/flo1.jpg') }}" alt="flower 1">
    <img id="img2" src="{{ asset('thumbnails/flo2.jpg') }}" alt="flower 2">
    <img id="img3" src="{{ asset('thumbnails/flo3.jpg') }}" alt="flower 3">
  </div>

  <p id="text1">
    Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex
    ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat
    nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit
    anim id est laborum.
  </p>

  <form action="#">
    <input type="button" id="chtext" value="Change Text Color">
    <input type="button" id="bccol" value="Change Background Color">
  </form>

  <div id="basket">
    <p id="basketstat">The flower basket currently contains 0 flowers.</p>
  </div>

  {{-- Tombol navigasi diperbaiki --}}
  <div class="d-flex justify-content-between mt-4">
    <a class="btn btn-outline-secondary" href="{{ route('uts.a') }}">← Prev</a>
    <a class="btn btn-outline-secondary disabled" tabindex="-1" aria-disabled="true">Next →</a>
  </div>
</body>
</html>
