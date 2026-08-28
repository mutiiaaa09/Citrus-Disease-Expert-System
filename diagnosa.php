<?php
include 'koneksi.php';
include 'header.php';

function forwardChaining($input) {
    $kondisi = ['daun' => null, 'buah' => null, 'akar' => null];

    $daun_gejala = ['G01', 'G04', 'G05'];
    $buah_gejala = ['G07', 'G03'];
    $akar_gejala = ['G02', 'G08'];

    foreach ($input as $g) {
        if (in_array($g, $daun_gejala)) $kondisi['daun'] = 'Not ok';
        if (in_array($g, $buah_gejala)) $kondisi['buah'] = 'Not ok';
        if (in_array($g, $akar_gejala)) $kondisi['akar'] = 'Not ok';
    }

    foreach ($kondisi as $bagian => $val) {
        if ($val === null) $kondisi[$bagian] = 'Ok';
    }

    if ($kondisi['daun'] === 'Ok' && $kondisi['buah'] === 'Ok' && $kondisi['akar'] === 'Ok') {
        return 'Tidak terserang penyakit';
    } elseif ($kondisi['daun'] === 'Ok' && $kondisi['buah'] === 'Ok' && $kondisi['akar'] === 'Not ok') {
        return 'Tidak terserang penyakit';
    } elseif ($kondisi['daun'] === 'Ok' && $kondisi['buah'] === 'Not ok') {
        return 'Terserang penyakit';
    } elseif ($kondisi['daun'] === 'Not ok') {
        return 'Terserang penyakit';
    } elseif ($kondisi['buah'] === 'Not ok') {
        return 'Terserang penyakit';
    }

    return 'Data tidak cukup';
}

$hasil = '';
$cf_total = null;
$input = [];
$form_submitted = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $form_submitted = true;
    $input = isset($_POST['gejala']) ? $_POST['gejala'] : [];

    if (empty($input)) {
        $hasil = "Silakan pilih minimal satu gejala.";
    } else {
        $hasil = forwardChaining($input);
        foreach ($input as $g) {
            $qry = mysqli_query($koneksi, "SELECT cf_gejala FROM gejala WHERE id_gejala = '$g'");
            $row = mysqli_fetch_assoc($qry);
            $cf = floatval($row['cf_gejala']);

            if ($cf_total === null) {
                $cf_total = $cf;
            } else {
                $cf_total = $cf_total + $cf * (1 - $cf_total);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Diagnosa Penyakit Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4 text-center">Diagnosa Penyakit Tanaman</h2>

    <?php if (!$form_submitted): ?>
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <form method="post" action="">
                    <h5 class="card-title mb-4 text-center">Pilih Gejala:</h5>
                    <?php
                    $gejala = mysqli_query($koneksi, "SELECT * FROM gejala");
                    while ($g = mysqli_fetch_assoc($gejala)) {
                        echo "<div class='form-check mb-2'>";
                        echo "<input class='form-check-input' type='checkbox' name='gejala[]' value='{$g['id_gejala']}' id='{$g['id_gejala']}'>";
                        echo "<label class='form-check-label' for='{$g['id_gejala']}'>{$g['nama_gejala']}</label>";
                        echo "</div>";
                    }
                    ?>
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success px-4">Diagnosa Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="alert <?= ($hasil === 'Terserang penyakit') ? 'alert-danger' : 'alert-primary' ?> mt-4 mx-auto" style="max-width: 600px;">
            <h5 class="alert-heading text-center">Hasil Diagnosa</h5>
            <p class="text-center"><strong>Status:</strong> <?= $hasil ?></p>
            <?php if (!empty($input)): ?>
                <p class="text-center"><strong>Nilai Keyakinan (CF):</strong> <?= round($cf_total * 100, 2) ?>%</p>
            <?php endif; ?>
            <div class="text-center mt-3">
                <a href="diagnosa.php" class="btn btn-light">Diagnosa Ulang</a>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>

<?php include 'footer.php';?>