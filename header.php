<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Webpage</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="images/favicon.ico">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Font Awesome (via CDN) -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f9f9f9;
    }

    .navbar-brand,
    .navbar-nav, .nav-link {
      color: #fff !important;
    }

  </style>
</head>
<body  class="d-flex flex-column" style="min-height: 100vh;">

  <nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top shadow-sm">
    <div class="container">
      <!-- Title as brand -->
      <span class="navbar-brand fw-bold mb-0 h1">Sistem Diagnosa Jeruk</span>
      <!-- Toggler (optional if you're using collapse on mobile) -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Nav links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php"><i class="fa fa-home me-1"></i>Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="diagnosa.php"><i class="fa fa-search me-1"></i>Diagnosa</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="tentang.php"><i class="fa fa-info-circle me-1"></i>Tentang</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="mt-5">
  </div>

</body>
</html>