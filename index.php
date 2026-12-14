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

// ---------- PAPAR NILAI DALAM INPUT ----------
function nilai($old, $prefill, $k) {
    return e($old[$k] ?? $prefill[$k] ?? '');
}

// ---------- PAPAR ERROR ----------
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
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan Kad Matrik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

    <div class="d-flex justify-content-end mb-3">
        <div class="btn-group">
            <a href="index.php?papar=session" class="<?= btn($papar, 'session') ?>">Session</a>
            <a href="index.php?papar=cookies" class="<?= btn($papar, 'cookies') ?>">Cookies</a>
            <a href="index.php?papar=mysql" class="<?= btn($papar, 'mysql') ?>">MySQL</a>
        </div>
    </div>

    <h3 class="mb-4">Borang Permohonan Kad Matrik</h3>

    <form action="proses.php" method="post" novalidate>
        <div class="row g-3">

            <div class="col-md-6">
                <label for="nama_penuh" class="form-label">Nama Penuh</label>
                <input type="text" class="form-control<?= cls($errors, 'nama_penuh') ?>" id="nama_penuh" name="nama_penuh" value="<?= nilai($old, $prefill, 'nama_penuh') ?>">
                <?= err($errors, 'nama_penuh') ?>
            </div>

            <div class="col-md-6">
                <label for="no_kp" class="form-label">No. Kad Pengenalan</label>
                <input type="text" class="form-control<?= cls($errors, 'no_kp') ?>" id="no_kp" name="no_kp" value="<?= nilai($old, $prefill, 'no_kp') ?>">
                <?= err($errors, 'no_kp') ?>
            </div>

            <div class="col-md-6">
                <label for="kelas" class="form-label">Kelas</label>
                <input type="text" class="form-control<?= cls($errors, 'kelas') ?>" id="kelas" name="kelas" value="<?= nilai($old, $prefill, 'kelas') ?>">
                <?= err($errors, 'kelas') ?>
            </div>

            <div class="col-md-6">
                <label for="program" class="form-label">Program</label>
                <input type="text" class="form-control<?= cls($errors, 'program') ?>" id="program" name="program" value="<?= nilai($old, $prefill, 'program') ?>">
                <?= err($errors, 'program') ?>
            </div>

            <div class="col-md-6">
                <label for="no_telefon" class="form-label">No. Telefon</label>
                <input type="text" class="form-control<?= cls($errors, 'no_telefon') ?>" id="no_telefon" name="no_telefon" value="<?= nilai($old, $prefill, 'no_telefon') ?>">
                <?= err($errors, 'no_telefon') ?>
            </div>

            <div class="col-md-6">
                <label for="semester" class="form-label">Semester</label>
                <select class="form-select<?= cls($errors, 'semester') ?>" id="semester" name="semester">
                    <option value="">-- Pilih Semester --</option>
                    <?php foreach ($senarai_semester as $s): ?>
                        <option value="<?= e($s) ?>"<?= $semester_dipilih === $s ? ' selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= err($errors, 'semester') ?>
            </div>

            <div class="col-12">
                <label for="sebab_permohonan" class="form-label">Sebab Permohonan</label>
                <textarea class="form-control<?= cls($errors, 'sebab_permohonan') ?>" id="sebab_permohonan" name="sebab_permohonan" rows="4" maxlength="500"><?= nilai($old, $prefill, 'sebab_permohonan') ?></textarea>
                <?= err($errors, 'sebab_permohonan') ?>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>

        </div>
    </form>

</div>
</body>
</html>
