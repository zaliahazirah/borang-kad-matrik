
<?php

// ---------- SESSION ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// Tempoh Cookies: 30 saat
define('TEMPOH_COOKIES', 30);

// ---------- CLEAR SESSION ----------
if (isset($_GET['clear']) && $_GET['clear'] === 'session') {

    unset($_SESSION['data']);

    session_write_close();

    header("Location: index.php");

    exit;
}

// Pastikan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");

    exit;
}

// ---------- AMBIL DATA BORANG ----------

$data = [

    'nama_penuh' => trim($_POST['nama_penuh'] ?? ''),

    'no_kp' => trim($_POST['no_kp'] ?? ''),

    'kelas' => trim($_POST['kelas'] ?? ''),

    'program' => trim($_POST['program'] ?? ''),

    'no_telefon' => trim($_POST['no_telefon'] ?? ''),

    'semester' => trim($_POST['semester'] ?? ''),

    'sebab_permohonan' => trim($_POST['sebab_permohonan'] ?? '')

];

// ---------- VALIDATION ----------

$errors = [];

// Nama Penuh
if ($data['nama_penuh'] === '') {

    $errors['nama_penuh'] = 'Nama penuh wajib diisi';

}

// No. Kad Pengenalan
if ($data['no_kp'] === '') {

    $errors['no_kp'] = 'No. kad pengenalan wajib diisi';

} elseif (!preg_match('/^\d{6}-?\d{2}-?\d{4}$/', $data['no_kp'])) {

    $errors['no_kp'] = 'Format no. kad pengenalan tidak sah';

}

// Kelas
if ($data['kelas'] === '') {

    $errors['kelas'] = 'Kelas wajib diisi';

}

// Program
if ($data['program'] === '') {

    $errors['program'] = 'Program wajib diisi';

}

// No. Telefon
if ($data['no_telefon'] === '') {

    $errors['no_telefon'] = 'No. telefon wajib diisi';

} elseif (!preg_match('/^[0-9+\-\s]{9,15}$/', $data['no_telefon'])) {

    $errors['no_telefon'] = 'Format no. telefon tidak sah';

}

// Semester
$semester_sah = [

    'Semester 1',
    'Semester 2',
    'Semester 3',
    'Semester 4',
    'Semester 5',
    'Semester 6'

];

if (!in_array($data['semester'], $semester_sah, true)) {

    $errors['semester'] = 'Sila pilih semester';

}

// Sebab Permohonan
if ($data['sebab_permohonan'] === '') {

    $errors['sebab_permohonan'] = 'Sebab permohonan wajib diisi';

}

// ---------- JIKA ADA ERROR ----------

if ($errors) {

    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = $data;

    session_write_close();

    header("Location: index.php");

    exit;

}

// ---------- 1. SIMPAN DALAM SESSION ----------

$_SESSION['data'] = $data;

// ---------- 2. SIMPAN DALAM COOKIES ----------

setcookie(

    'data',

    json_encode($data),

    [
        'expires' => time() + TEMPOH_COOKIES,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]

);

// ---------- 3. SIMPAN DALAM MYSQL ----------

try {

    // Connect MySQL
    $pdo = new PDO(

        "mysql:host=localhost;charset=utf8mb4",

        "root",

        ""

    );

    $pdo->setAttribute(

        PDO::ATTR_ERRMODE,

        PDO::ERRMODE_EXCEPTION

    );

    // Create Database
    $pdo->exec(

        "CREATE DATABASE IF NOT EXISTS permohonan_db"

    );

    $pdo->exec("USE permohonan_db");

    // Create Table
    $pdo->exec("

        CREATE TABLE IF NOT EXISTS permohonan_kad_matrik (

            id INT AUTO_INCREMENT PRIMARY KEY,

            nama_penuh VARCHAR(150) NOT NULL,

            no_kp VARCHAR(20) NOT NULL,

            kelas VARCHAR(50) NOT NULL,

            program VARCHAR(100) NOT NULL,

            no_telefon VARCHAR(20) NOT NULL,

            semester VARCHAR(20) NOT NULL,

            sebab_permohonan TEXT NOT NULL,

            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

        )

    ");

    // Insert Data
    $stmt = $pdo->prepare("

        INSERT INTO permohonan_kad_matrik

        (

            nama_penuh,

            no_kp,

            kelas,

            program,

            no_telefon,

            semester,

            sebab_permohonan

        )

        VALUES

        (

            :nama_penuh,

            :no_kp,

            :kelas,

            :program,

            :no_telefon,

            :semester,

            :sebab_permohonan

        )

    ");

    $stmt->execute($data);

} catch (PDOException $e) {

    $_SESSION['errors'] = [

        'nama_penuh' => 'Ralat MySQL: ' . $e->getMessage()

    ];

    $_SESSION['old'] = $data;

    session_write_close();

    header("Location: index.php");

    exit;

}

// ---------- MESEJ BERJAYA ----------

$_SESSION['flash'] = 'Permohonan kad matrik berjaya dihantar!';

// ---------- SIMPAN SESSION SEBELUM REDIRECT ----------

session_write_close();

header("Location: index.php");

exit;

?>
