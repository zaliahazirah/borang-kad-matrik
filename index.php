
<?php

// ---------- SESSION ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// ---------- AMBIL ERROR DAN MESEJ ----------
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$flash = $_SESSION['flash'] ?? '';

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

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

// ---------- 3. AMBIL DATA MYSQL ----------
function dariMysql() {
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=permohonan_db;charset=utf8mb4",
            "root",
            ""
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo->query(
            "SELECT * FROM permohonan_kad_matrik ORDER BY id DESC LIMIT 1"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $e) {
        return [];
    }
}

// ---------- BUTANG SESSION / COOKIES / MYSQL ----------
$papar = $_GET['papar'] ?? '';

$prefill = [];
$notis = '';

$nama_papar = [
    'session' => 'Session',
    'cookies' => 'Cookies',
    'mysql' => 'MySQL'
];

if (isset($nama_papar[$papar])) {

    if ($papar === 'session') {
        $prefill = dariSession();

    } elseif ($papar === 'cookies') {
        $prefill = dariCookies();

    } elseif ($papar === 'mysql') {
        $prefill = dariMysql();
    }

    if ($prefill) {
        $notis = [
            'info',
            'Data dipaparkan daripada ' . $nama_papar[$papar]
        ];
    } else {

        if ($papar === 'session') {
            $notis = ['warning', 'Tiada data session.'];

        } elseif ($papar === 'cookies') {
            $notis = [
                'warning',
                'Tiada data cookies. Cookies telah tamat tempoh.'
            ];

        } else {
            $notis = ['warning', 'Tiada data dalam MySQL.'];
        }
    }

} else {

    // Auto isi selepas refresh
    $prefill = dariSession() ?: dariCookies();
}

// ---------- DATA UNTUK DIPAPARKAN DI BAWAH BORANG ----------
$papar_data = [];

if (isset($nama_papar[$papar])) {
    $papar_data = $prefill;

} elseif ($flash) {
    // Paparkan data selepas Submit berjaya
    $papar_data = dariSession();
}

// ---------- PAPAR NILAI DALAM INPUT ----------
function nilai($old, $prefill, $k) {
    return e($old[$k] ?? $prefill[$k] ?? '');
}

// ---------- PAPAR ERROR ----------
function err($errors, $k) {
    return isset($errors[$k])
        ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>'
        : '';
}

function cls($errors, $k) {
    return isset($errors[$k]) ? ' is-invalid' : '';
}

// ---------- PANGGIL FAIL VIEW ----------
require 'borang.view.php';

