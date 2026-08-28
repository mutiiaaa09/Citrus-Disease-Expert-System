<?php
  include 'header.php';
  include 'koneksi.php';
?>

<!-- Main content -->
  <div class="container mt-5">
    <div class="row">
        <div class="col-12">
          <h1 class="text-center mb-4">Tentang Sistem Pakar Diagnosis Penyakit Tanaman Jeruk</h1>
          
          <p>Sistem ini dibuat untuk mendiagnosa apakah tanaman jeruk Anda terkena penyakit atau tidak.
            Sistem akan memberikan hasil diagnosa tanaman jeruk melalui kumpulan gejala yang tampak di daun, buah, dan akar.
          </p>

          <h3>Cara Kerja</h3>
          <p>Sistem pakar ini bekerja berdasarkan pertanyaan dan evaluasi bagian-bagian tanaman berikut:</p>
          <ul>
            <li><strong>Daun</strong>: Carilah pewarnaan yang tidak wajar, kelayuan, atau bercak-bercak.</li>
            <li><strong>Buah</strong>: Cek kebusukan, warna, dan pertumbuhan buah.</li>
            <li><strong>Akar</strong>: Perhatikan tanda-tanda kebusukan atau kerusakan pada akar.</li>
          </ul>

          <p>Setelah Anda memberikan informasi yang dibutuhkan mengenai tanaman Anda, sistem akan menganalisis data 
            dan memberikan diagnosis berdasarkan gejala-gejala yang ada.
          </p>

          <h3>Mengapa Menggunakan Sistem Ini?</h3>
          <p>Tanaman jeruk rawan terhadap berbagai penyakit yang dapat berdampak buruk pada kesehatan dan produksinya.
            Dengan menggunakan sistem ini, Anda akan dapat menilai risiko tanaman Anda dan melakukan pencegahan atau perawatan sebelum darurat.
          </p>

          <h3>Teknologi</h3>
          <p>Sistem ini berbasis forward-chaining, metode alasan berbasis aturan yang menggunakan aturan logis pada fakta 
            yang diketahui untuk mencapai suatu kesimpulan. Dengan mengevaluasi kondisi tanaman, sistem dapat menganalisis kemungkinan secara logis.
          </p>

        </div>
    </div>
  </div>

<?php include 'footer.php'; ?>