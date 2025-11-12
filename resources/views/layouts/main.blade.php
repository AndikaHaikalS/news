<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Berita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
    }
    nav.navbar {
      background-color: #fff;
      border-bottom: 1px solid #e0e0e0;
    }
    .navbar-brand {
      color: #007bff !important;
      font-weight: 600;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      border: none;
    }
    .card:hover {
      transform: translateY(-2px);
      transition: 0.3s;
    }
  </style>
</head>
<body>

<nav class="navbar mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('news.index') }}">Portal Berita</a>
  </div>
</nav>

<div class="container mb-5">
  @yield('content')
</div>

</body>
</html>
