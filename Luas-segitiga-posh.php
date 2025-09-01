<?php
// Simpan file ini sebagai index.php lalu jalankan via server PHP/Apache
$hasil = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input, trim spasi, lalu ubah ke float
    $alas   = isset($_POST['alas']) ? trim($_POST['alas']) : '';
    $tinggi = isset($_POST['tinggi']) ? trim($_POST['tinggi']) : '';

    // Validasi sederhana
    if ($alas === '' || !is_numeric($alas)) {
        $errors[] = "Alas wajib diisi dan harus berupa angka.";
    }
    if ($tinggi === '' || !is_numeric($tinggi)) {
        $errors[] = "Tinggi wajib diisi dan harus berupa angka.";
    }

    if (!$errors) {
        $alasF = (float)$alas;
        $tinggiF = (float)$tinggi;

        if ($alasF <= 0 || $tinggiF <= 0) {
            $errors[] = "Alas dan tinggi harus lebih dari 0.";
        } else {
            // Rumus luas segitiga = 1/2 * alas * tinggi
            $hasil = 0.5 * $alasF * $tinggiF;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Hitung Luas Segitiga (POST, PHP)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, Arial, sans-serif; max-width: 560px; margin: 40px auto; line-height: 1.5; }
    .card { border: 1px solid #ddd; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,.04); }
    label { display:block; margin: 12px 0 6px; font-weight: 600; }
    input { width: 100%; padding: 10px; border:1px solid #ccc; border-radius:8px; }
    button { margin-top: 14px; padding: 10px 16px; border: 0; border-radius: 10px; background: #0ea5e9; color: #fff; font-weight: 600; cursor: pointer; }
    .errors { background: #fee2e2; border:1px solid #fecaca; color:#7f1d1d; padding:10px; border-radius:10px; margin-bottom:12px; }
    .result { background: #ecfeff; border:1px solid #a5f3fc; color:#083344; padding:10px; border-radius:10px; margin-top:12px; }
    small { color:#555 }
  </style>
</head>
<body>
  <h1>Hitung Luas Segitiga</h1>
  <div class="card">
    <?php if ($errors): ?>
      <div class="errors">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <label for="alas">Alas (mis. 10.5)</label>
      <input type="number" step="any" name="alas" id="alas" value="<?= isset($alas) ? htmlspecialchars($alas, ENT_QUOTES, 'UTF-8') : '' ?>" required>

      <label for="tinggi">Tinggi (mis. 7)</label>
      <input type="number" step="any" name="tinggi" id="tinggi" value="<?= isset($tinggi) ? htmlspecialchars($tinggi, ENT_QUOTES, 'UTF-8') : '' ?>" required>

      <button type="submit">Hitung</button>
      <div><small>Rumus: ½ × alas × tinggi</small></div>
    </form>

    <?php if ($hasil !== null && !$errors): ?>
      <div class="result">
        <strong>Hasil:</strong> Luas segitiga = <?= rtrim(rtrim(number_format($hasil, 6, '.', ''), '0'), '.') ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
