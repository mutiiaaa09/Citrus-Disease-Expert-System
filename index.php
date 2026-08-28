<?php
  include 'header.php';
  include 'koneksi.php';
?>
  
<!-- Background Image Section -->
<section class="bg-image text-white d-flex align-items-center justify-content-center text-center" style="
  background-image: url('images/jeruk2.jpg');
  background-size: cover;
  background-position: center;
  height: 100vh;
  margin: 0;
  padding: 0;
">
  <div class="bg-dark bg-opacity-50 p-4">
    <h2 class="fw-bold mb-3">Diagnosa Penyakit Tanaman Jeruk</h2>
    <p class="mb-4">Dapatkan diagnosa penyakit pada tanaman jeruk Anda.</p>
    <a href="diagnosa.php" class="btn btn-light btn-lg px-4 py-2">
      <i class="fas fa-stethoscope me-2"></i> Mulai Diagnosa
    </a>
  </div>
</section>

<?php include 'footer.php'; ?>