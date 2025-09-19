<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'Courses')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS CDN (optional) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Minimal dark-ish theme similar to your screenshot */
    body { background: #0f1724; color: #d1d5db; }
    .card-dark { background: #0b1220; color: #cbd5e1; border:1px solid #1f2937; }
    .btn-blue { background:#2563eb; color:#fff; }
    .btn-red { background:#ef4444; color:#fff; }
    .accent { background:#111827; padding:20px; border-radius:6px; }
    .module-card { background:#0f1724; border:1px solid #1f2937; padding:12px; margin-bottom:10px; }
    .content-card { background:#0b1220; border:1px solid #1f2937; padding:10px; margin-bottom:8px; }
    .small-muted { color:#9ca3af; font-size:0.9rem; }
  </style>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  @stack('head')
</head>
<body>
<nav class="navbar navbar-dark" style="background:#0b1220;">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('courses.index') }}">Course Admin</a>
  </div>
</nav>

<div class="container my-4">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  @yield('content')
</div>

@stack('scripts')
</body>
</html>
