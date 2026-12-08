
<?php

// ---------- SESSION ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/'
]);

session_start();

// Ambil error dan mesej
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$flash = $_SESSION['flash'] ?? '';

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

// Escape output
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
    }

    elseif ($papar === 'cookies') {
        $prefill = dariCookies();
    }

    elseif ($papar === 'mysql') {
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
        }

        elseif ($papar === 'cookies') {
            $notis = [
                'warning',
                'Tiada data cookies. Cookies telah tamat tempoh.'
            ];
        }

        else {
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
}

elseif ($flash) {
    // Paparkan data selepas Submit berjaya
    $papar_data = $prefill;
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

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Kad Matrik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

<div class="row justify-content-center">

<div class="col-12 col-md-8 col-lg-10">

    <!-- BUTANG SESSION / COOKIES / MYSQL -->

    <form action="index.php" method="get" class="text-end mb-3">

        <button type="submit"
            name="papar"
            value="session"
            class="btn btn-primary">
            Session
        </button>

        <button type="submit"
            name="papar"
            value="cookies"
            class="btn btn-warning">
            Cookies
        </button>

        <button type="submit"
            name="papar"
            value="mysql"
            class="btn btn-success">
            MySQL
        </button>

    </form>

    <!-- BORANG PERMOHONAN KAD MATRIK -->

    <form action="proses.php" method="post" novalidate>

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white text-center py-4">

                <h3 class="mb-1">
                    BORANG PERMOHONAN KAD MATRIK
                </h3>

                <p class="mb-0">
                    Sila lengkapkan maklumat permohonan anda
                </p>

            </div>

            <div class="card-body p-4">

                <!-- FLASH MESSAGE -->

                <?php if ($flash): ?>

                    <div class="alert alert-success">
                        <?= e($flash) ?>
                    </div>

                <?php endif; ?>

                <!-- NOTIFICATION -->

                <?php if ($notis): ?>

                    <div class="alert alert-<?= $notis[0] ?>">
                        <?= e($notis[1]) ?>
                    </div>

                <?php endif; ?>

                <!-- NAMA PENUH -->

                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh *
                    </label>

                    <input type="text"
                        name="nama_penuh"
                        class="form-control<?= cls($errors,'nama_penuh') ?>"
                        placeholder="Masukkan nama penuh"
                        value="<?= nilai($old,$prefill,'nama_penuh') ?>">

                    <?= err($errors,'nama_penuh') ?>

                </div>

                <!-- NO KAD PENGENALAN -->

                <div class="mb-3">

                    <label class="form-label">
                        No. Kad Pengenalan *
                    </label>

                    <input type="text"
                        name="no_kp"
                        class="form-control<?= cls($errors,'no_kp') ?>"
                        placeholder="Contoh: 000101-01-1234"
                        value="<?= nilai($old,$prefill,'no_kp') ?>">

                    <?= err($errors,'no_kp') ?>

                </div>

                <!-- KELAS -->

                <div class="mb-3">

                    <label class="form-label">
                        Kelas *
                    </label>

                    <input type="text"
                        name="kelas"
                        class="form-control<?= cls($errors,'kelas') ?>"
                        placeholder="Masukkan kelas"
                        value="<?= nilai($old,$prefill,'kelas') ?>">

                    <?= err($errors,'kelas') ?>

                </div>

                <!-- PROGRAM -->

                <div class="mb-3">

                    <label class="form-label">
                        Program *
                    </label>

                    <input type="text"
                        name="program"
                        class="form-control<?= cls($errors,'program') ?>"
                        placeholder="Masukkan program"
                        value="<?= nilai($old,$prefill,'program') ?>">

                    <?= err($errors,'program') ?>

                </div>

                <!-- NO TELEFON -->

                <div class="mb-3">

                    <label class="form-label">
                        No. Telefon *
                    </label>

                    <input type="text"
                        name="no_telefon"
                        class="form-control<?= cls($errors,'no_telefon') ?>"
                        placeholder="Contoh: 0123456789"
                        value="<?= nilai($old,$prefill,'no_telefon') ?>">

                    <?= err($errors,'no_telefon') ?>

                </div>

                <!-- SEMESTER -->

                <div class="mb-3">

                    <label class="form-label">
                        Semester *
                    </label>

                    <select name="semester"
                        class="form-select<?= cls($errors,'semester') ?>">

                        <option value="">
                            -- Pilih Semester --
                        </option>

                        <?php

                        $semesters = [
                            'Semester 1',
                            'Semester 2',
                            'Semester 3',
                            'Semester 4',
                            'Semester 5',
                            'Semester 6'
                        ];

                        foreach ($semesters as $sem):

                        ?>

                            <option value="<?= e($sem) ?>"
                                <?= (($old['semester'] ?? $prefill['semester'] ?? '') === $sem) ? 'selected' : '' ?>>

                                <?= e($sem) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?= err($errors,'semester') ?>

                </div>

                <!-- SEBAB PERMOHONAN -->

                <div class="mb-3">

                    <label class="form-label">
                        Sebab Permohonan *
                    </label>

                    <textarea
                        name="sebab_permohonan"
                        class="form-control<?= cls($errors,'sebab_permohonan') ?>"
                        rows="4"
                        placeholder="Nyatakan sebab permohonan kad matrik"><?= nilai($old,$prefill,'sebab_permohonan') ?></textarea>

                    <?= err($errors,'sebab_permohonan') ?>

                </div>

                <!-- BUTTON HANTAR -->

                <button type="submit"
                    class="btn btn-dark w-100 mt-2">

                    Hantar Permohonan

                </button>

                <hr>

                <!-- PENERANGAN STORAN -->

                <div class="small text-muted">

                    <div>
                        <b>Session:</b>
                        Data hilang selepas browser telah ditutup
                    </div>

                    <div>
                        <b>Cookies:</b>
                        Data hilang selepas tamat tempoh ditetapkan
                    </div>

                    <div>
                        <b>MySQL:</b>
                        Data kekal dalam database
                    </div>

                </div>

            </div>

        </div>

    </form>

    <!-- PAPAR MAKLUMAT BERDASARKAN SESSION / COOKIES / MYSQL -->

    <?php if ($papar !== '' || $flash): ?>

    <div class="card shadow-sm mt-4">

        <div class="card-header bg-info text-white text-center">

            <h4 class="mb-0">

                <?php

                if ($papar === 'session') {
                    echo 'Current Session';
                }

                elseif ($papar === 'cookies') {
                    echo 'Current Cookies';
                }

                elseif ($papar === 'mysql') {
                    echo 'MySQL Data';
                }

                else {
                    echo 'Maklumat Permohonan Berjaya';
                }

                ?>

            </h4>

        </div>

        <div class="card-body">

            <?php if (!empty($papar_data)): ?>

                <table class="table table-bordered table-striped">

                    <tr>
                        <th>Nama Penuh</th>
                        <td><?= e($papar_data['nama_penuh'] ?? '') ?></td>
                    </tr>

                    <tr>
                        <th>No. Kad Pengenalan</th>
                        <td><?= e($papar_data['no_kp'] ?? '') ?></td>
                    </tr>

                    <tr>
                        <th>Kelas</th>
                        <td><?= e($papar_data['kelas'] ?? '') ?></td>
                    </tr>

                    <tr>
                        <th>Program</th>
                        <td><?= e($papar_data['program'] ?? '') ?></td>
                    </tr>

                    <tr>
                        <th>No. Telefon</th>
                        <td><?= e($papar_data['no_telefon'] ?? '') ?></td>
                    </tr>

                    <tr>
                        <th>Semester</th>
                        <td><?= e($papar_data['semester'] ?? '') ?></td>
                    </tr>

                    <tr>
                        <th>Sebab Permohonan</th>
                        <td><?= nl2br(e($papar_data['sebab_permohonan'] ?? '')) ?></td>
                    </tr>

                </table>

            <?php else: ?>

                <div class="alert alert-warning text-center mb-0">

                    <?php

                    if ($papar === 'session') {
                        echo 'Tiada data session.';
                    }

                    elseif ($papar === 'cookies') {
                        echo 'Tiada data cookies. Cookies telah tamat tempoh.';
                    }

                    else {
                        echo 'Tiada data MySQL.';
                    }

                    ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

    <?php endif; ?>

</div>
</div>
</div>

</body>
</html>
