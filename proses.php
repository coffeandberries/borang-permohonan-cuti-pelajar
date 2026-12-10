
<?php
session_start();

$pdo = new PDO(
    "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$fields = [
    'nama',
    'no_pendaftaran',
    'ic',
    'kelas',
    'email',
    'jenis_cuti',
    'tarikh_mula',
    'tarikh_akhir',
    'sebab'
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}

$errors = [];

if ($data['nama'] == '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

if ($data['no_pendaftaran'] == '') {
    $errors['no_pendaftaran'] = 'Sila isi nombor pendaftaran pelajar.';
}

if ($data['ic'] == '') {
    $errors['ic'] = 'Sila isi nombor kad pengenalan.';
}

if ($data['kelas'] == '') {
    $errors['kelas'] = 'Sila isi kelas.';
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Sila masukkan alamat e-mel yang sah.';
}

if ($data['jenis_cuti'] == '') {
    $errors['jenis_cuti'] = 'Sila pilih jenis cuti.';
}

if ($data['tarikh_mula'] == '') {
    $errors['tarikh_mula'] = 'Sila pilih tarikh mula cuti.';
}

if ($data['tarikh_akhir'] == '') {
    $errors['tarikh_akhir'] = 'Sila pilih tarikh akhir cuti.';
}

if ($data['sebab'] == '') {
    $errors['sebab'] = 'Sila nyatakan sebab permohonan cuti.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    header('Location: index.php');
    exit;
}

// Store data in Session
$_SESSION['permohonan'] = $data;

// Store data in Cookies
setcookie('permohonan', json_encode($data), time() + 86400, '/');

// Store data in MySQL
$sql = "INSERT INTO permohonan
        (nama, no_pendaftaran, ic, kelas, email, jenis_cuti,
         tarikh_mula, tarikh_akhir, sebab)
        VALUES
        (:nama, :no_pendaftaran, :ic, :kelas, :email, :jenis_cuti,
         :tarikh_mula, :tarikh_akhir, :sebab)";

$stmt = $pdo->prepare($sql);
$stmt->execute($data);

header('Location: index.php?source=session');
exit;
?>
