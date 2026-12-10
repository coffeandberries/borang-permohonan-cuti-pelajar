
<?php
// Siap FASA 1

session_start();

$pdo = new PDO(
    "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$source = $_GET['source'] ?? '';

$data = [
    'nama' => '',
    'no_pendaftaran' => '',
    'ic' => '',
    'kelas' => '',
    'email' => '',
    'jenis_cuti' => '',
    'tarikh_mula' => '',
    'tarikh_akhir' => '',
    'sebab' => ''
];

if ($source == 'session' && isset($_SESSION['permohonan'])) {
    $data = $_SESSION['permohonan'];
}

if ($source == 'cookies' && isset($_COOKIE['permohonan'])) {
    $data = json_decode($_COOKIE['permohonan'], true) ?? $data;
}

if ($source == 'mysql') {
    $stmt = $pdo->query(
        "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1"
    );

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $data = $result;
    }
}

if (isset($_SESSION['old'])) {
    $data = array_merge($data, $_SESSION['old']);
    unset($_SESSION['old']);
}

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

function old($field, $data) {
    return htmlspecialchars(
        $data[$field] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

require 'borang.view.php';
