<?php

// ---------- SESSION ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// ---------- AMBIL ERROR DAN DATA LAMA (jika validation gagal) ----------
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

// ---------- ESCAPE OUTPUT ----------
function e($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

// ---------- 1. AMBIL DATA SESSION ----------
function dariSession() {
    return $_SESSION['data'] ?? [];
}

// ---------- 2. AMBIL DATA COOKIES ----------
function dariCookies() {
    if (isset($_COOKIE['data'])) {
        $data = json_decode($_COOKIE['data'], true);
        return is_array($data) ? $data : [];
    }

    return [];
}

// ---------- 3. AMBIL DATA MYSQL (hanya 1 rekod, id = 1) ----------
function dariMysql() {
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=permohonan_db;charset=utf8mb4",
            "root",
            ""
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo->query(
            "SELECT * FROM permohonan_kad_matrik WHERE id = 1"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $e) {
        return [];
    }
}

// ---------- BUTANG SESSION / COOKIES / MYSQL ----------
$papar = $_GET['papar'] ?? 'session';

if (!in_array($papar, ['session', 'cookies', 'mysql'], true)) {
    $papar = 'session';
}

if ($papar === 'cookies') {
    $prefill = dariCookies();
} elseif ($papar === 'mysql') {
    $prefill = dariMysql();
} else {
    $prefill = dariSession();
}

// ---------- FUNGSI BANTUAN UNTUK VIEW ----------
function nilai($old, $prefill, $k) {
    return e($old[$k] ?? $prefill[$k] ?? '');
}

function err($errors, $k) {
    return isset($errors[$k])
        ? '<div class="invalid-feedback">' . e($errors[$k]) . '</div>'
        : '';
}

function cls($errors, $k) {
    return isset($errors[$k]) ? ' is-invalid' : '';
}

function btn($papar, $semasa) {
    return $papar === $semasa ? 'btn btn-primary' : 'btn btn-outline-primary';
}

$senarai_semester = [
    'Semester 1', 'Semester 2', 'Semester 3',
    'Semester 4', 'Semester 5', 'Semester 6'
];

$semester_dipilih = $old['semester'] ?? $prefill['semester'] ?? '';

// ---------- PANGGIL FAIL VIEW ----------
require 'borang.view.php';