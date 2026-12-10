<?php
session_start();

$pdo = new PDO(
    "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti Pelajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

    <div class="container mt-4">

        
<h2 class="text-center mb-4">
    BORANG PERMOHONAN CUTI PELAJAR
</h2>

<form action="proses.php" method="POST">

    <div class="mb-3">
        <label class="form-label">Nama Penuh</label>
        <input type="text" name="nama" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Nombor Pendaftaran Pelajar</label>
        <input type="text" name="no_pendaftaran" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Nombor Kad Pengenalan</label>
        <input type="text" name="ic" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat E-mel</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Jenis Cuti</label>
        <select name="jenis_cuti" class="form-select">
            <option value="">Pilih Jenis Cuti</option>
            <option>Cuti Sakit</option>
            <option>Cuti Kecemasan</option>
            <option>Cuti Urusan Keluarga</option>
            <option>Cuti Peribadi</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Tarikh Mula Cuti</label>
        <input type="date" name="tarikh_mula" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Tarikh Akhir Cuti</label>
        <input type="date" name="tarikh_akhir" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Sebab Permohonan Cuti</label>
        <textarea name="sebab" class="form-control" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-success">
        Submit
    </button>

</form>


    </div>

</body>
</html>
