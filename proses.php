<?php

// ---------- SESSION ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// Tempoh Cookies: 3 minit (180 saat)
define('TEMPOH_COOKIES', 180);

// Pastikan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ---------- AMBIL DATA BORANG ----------
$data = [
    'nama_penuh'       => trim($_POST['nama_penuh'] ?? ''),
    'no_kp'            => trim($_POST['no_kp'] ?? ''),
    'kelas'            => trim($_POST['kelas'] ?? ''),
    'program'          => trim($_POST['program'] ?? ''),
    'no_telefon'       => trim($_POST['no_telefon'] ?? ''),
    'semester'         => trim($_POST['semester'] ?? ''),
    'sebab_permohonan' => trim($_POST['sebab_permohonan'] ?? '')
];

// ---------- VALIDATION ----------
$errors = [];

if ($data['nama_penuh'] === '') {
    $errors['nama_penuh'] = 'Nama penuh wajib diisi';
}

if ($data['no_kp'] === '') {
    $errors['no_kp'] = 'No. kad pengenalan wajib diisi';
} elseif (!preg_match('/^\d{6}-?\d{2}-?\d{4}$/', $data['no_kp'])) {
    $errors['no_kp'] = 'Format no. kad pengenalan tidak sah';
}

if ($data['kelas'] === '') {
    $errors['kelas'] = 'Kelas wajib diisi';
}

if ($data['program'] === '') {
    $errors['program'] = 'Program wajib diisi';
}

if ($data['no_telefon'] === '') {
    $errors['no_telefon'] = 'No. telefon wajib diisi';
} elseif (!preg_match('/^[0-9+\-\s]{9,15}$/', $data['no_telefon'])) {
    $errors['no_telefon'] = 'Format no. telefon tidak sah';
}

$semester_sah = [
    'Semester 1', 'Semester 2', 'Semester 3',
    'Semester 4', 'Semester 5', 'Semester 6'
];

if (!in_array($data['semester'], $semester_sah, true)) {
    $errors['semester'] = 'Sila pilih semester';
}

// Had 500 aksara supaya muat dalam cookies (had cookies ~4KB)
if ($data['sebab_permohonan'] === '') {
    $errors['sebab_permohonan'] = 'Sebab permohonan wajib diisi';
} elseif (mb_strlen($data['sebab_permohonan']) > 500) {
    $errors['sebab_permohonan'] = 'Sebab permohonan maksimum 500 aksara';
}

// ---------- JIKA ADA ERROR ----------
if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    session_write_close();
    header('Location: index.php');
    exit;
}

// ---------- 1. SIMPAN DALAM SESSION ----------
$_SESSION['data'] = $data;

// ---------- 2. SIMPAN DALAM COOKIES ----------
setcookie('data', json_encode($data), [
    'expires'  => time() + TEMPOH_COOKIES,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// ---------- 3. SIMPAN DALAM MYSQL (hanya 1 rekod, id = 1) ----------
try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS permohonan_db');
    $pdo->exec('USE permohonan_db');

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS permohonan_kad_matrik (
            id INT PRIMARY KEY,
            nama_penuh VARCHAR(150) NOT NULL,
            no_kp VARCHAR(20) NOT NULL,
            kelas VARCHAR(50) NOT NULL,
            program VARCHAR(100) NOT NULL,
            no_telefon VARCHAR(20) NOT NULL,
            semester VARCHAR(20) NOT NULL,
            sebab_permohonan TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ');

    // Semak sama ada rekod sudah wujud
    $semak = $pdo->query('SELECT COUNT(*) FROM permohonan_kad_matrik WHERE id = 1');

    if ((int) $semak->fetchColumn() === 0) {
        // Kali pertama: INSERT
        $sql = 'INSERT INTO permohonan_kad_matrik
                    (id, nama_penuh, no_kp, kelas, program, no_telefon, semester, sebab_permohonan)
                VALUES
                    (1, :nama_penuh, :no_kp, :kelas, :program, :no_telefon, :semester, :sebab_permohonan)';
    } else {
        // Selepas itu: UPDATE
        $sql = 'UPDATE permohonan_kad_matrik SET
                    nama_penuh = :nama_penuh,
                    no_kp = :no_kp,
                    kelas = :kelas,
                    program = :program,
                    no_telefon = :no_telefon,
                    semester = :semester,
                    sebab_permohonan = :sebab_permohonan
                WHERE id = 1';
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);

} catch (PDOException $e) {
    // Session & cookies sudah disimpan; ralat MySQL direkod dalam log PHP
    error_log('MySQL: ' . $e->getMessage());
}

// ---------- KEMBALI KE BORANG ----------
session_write_close();
header('Location: index.php');
exit;