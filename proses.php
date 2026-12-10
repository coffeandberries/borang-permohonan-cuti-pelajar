
<?php
session_start();

$errors = [];

$nama = trim($_POST['nama'] ?? '');
$no_pendaftaran = trim($_POST['no_pendaftaran'] ?? '');
$ic = trim($_POST['ic'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$email = trim($_POST['email'] ?? '');
$jenis_cuti = trim($_POST['jenis_cuti'] ?? '');
$tarikh_mula = trim($_POST['tarikh_mula'] ?? '');
$tarikh_akhir = trim($_POST['tarikh_akhir'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');

if ($nama == '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

if ($no_pendaftaran == '') {
    $errors['no_pendaftaran'] = 'Sila isi nombor pendaftaran pelajar.';
}

if ($ic == '') {
    $errors['ic'] = 'Sila isi nombor kad pengenalan.';
}

if ($kelas == '') {
    $errors['kelas'] = 'Sila isi kelas.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Sila masukkan alamat e-mel yang sah.';
}

if ($jenis_cuti == '') {
    $errors['jenis_cuti'] = 'Sila pilih jenis cuti.';
}

if ($tarikh_mula == '') {
    $errors['tarikh_mula'] = 'Sila pilih tarikh mula cuti.';
}

if ($tarikh_akhir == '') {
    $errors['tarikh_akhir'] = 'Sila pilih tarikh akhir cuti.';
}

if ($sebab == '') {
    $errors['sebab'] = 'Sila nyatakan sebab permohonan cuti.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: index.php');
    exit;
}

$_SESSION['permohonan'] = [
    'nama' => $nama,
    'no_pendaftaran' => $no_pendaftaran,
    'ic' => $ic,
    'kelas' => $kelas,
    'email' => $email,
    'jenis_cuti' => $jenis_cuti,
    'tarikh_mula' => $tarikh_mula,
    'tarikh_akhir' => $tarikh_akhir,
    'sebab' => $sebab
];

header('Location: index.php?source=session');
exit;
?>
