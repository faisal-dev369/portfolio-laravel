<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','Faisal Mahamud | Portfolio')</title>

  @vite([
    'resources/css/app.css',
    'resources/js/app.js'
  ])
</head>

<body class="bg-zinc-950 text-zinc-100">

  @yield('content')

  @stack('scripts')

</body>
</html>
