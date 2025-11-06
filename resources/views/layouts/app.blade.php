<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','UTS Bootstrap')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .warna-header { background:#ff7f2a; color:#000; }     /* oranye */
    .peach-tua   { background:#ffe2d7; }                  /* versi sebelumnya */
    .peach-muda  { background:#ffede8; }                  /* versi fix */
    .frame { border:1px solid #fff; padding:15px; min-height:120px; }
    .frame-title { font-weight:700; margin-bottom:.5rem; }
    .scroll-container { overflow:hidden; white-space:nowrap; }
    .scroll-text { display:inline-block; padding-left:100%; animation:scroll 12s linear infinite; }
    @keyframes scroll { 0%{transform:translateX(0)} 100%{transform:translateX(-100%)} }
    .blink { animation:blink 1s infinite; font-weight:bold; } @keyframes blink{50%{opacity:0}}
    .warna-orange {
    background-color: #fe8637;
  }
  </style>
  @stack('head')
</head>
<body>
  <div class="container my-4">
    @yield('content')
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
