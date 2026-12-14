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

    <!-- BUTANG SESSION / COOKIES / MYSQL -->
    <form action="index.php" method="get" class="d-flex justify-content-end mb-3">
        <div class="btn-group">
            <button type="submit" name="papar" value="session" class="<?= btn($papar, 'session') ?>">Session</button>
            <button type="submit" name="papar" value="cookies" class="<?= btn($papar, 'cookies') ?>">Cookies</button>
            <button type="submit" name="papar" value="mysql" class="<?= btn($papar, 'mysql') ?>">MySQL</button>
        </div>
    </form>

    <!-- TAJUK -->
    <h3 class="mb-4">Borang Permohonan Kad Matrik</h3>

    <!-- BORANG -->
    <form action="proses.php" method="post" novalidate>
        <div class="row g-3">

            <div class="col-md-6">
                <label for="nama_penuh" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= cls($errors, 'nama_penuh') ?>" id="nama_penuh" name="nama_penuh" value="<?= nilai($old, $prefill, 'nama_penuh') ?>">
                <?= err($errors, 'nama_penuh') ?>
            </div>

            <div class="col-md-6">
                <label for="no_kp" class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= cls($errors, 'no_kp') ?>" id="no_kp" name="no_kp" value="<?= nilai($old, $prefill, 'no_kp') ?>">
                <?= err($errors, 'no_kp') ?>
            </div>

            <div class="col-md-6">
                <label for="kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= cls($errors, 'kelas') ?>" id="kelas" name="kelas" value="<?= nilai($old, $prefill, 'kelas') ?>">
                <?= err($errors, 'kelas') ?>
            </div>

            <div class="col-md-6">
                <label for="program" class="form-label">Program <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= cls($errors, 'program') ?>" id="program" name="program" value="<?= nilai($old, $prefill, 'program') ?>">
                <?= err($errors, 'program') ?>
            </div>

            <div class="col-md-6">
                <label for="no_telefon" class="form-label">No. Telefon <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= cls($errors, 'no_telefon') ?>" id="no_telefon" name="no_telefon" value="<?= nilai($old, $prefill, 'no_telefon') ?>">
                <?= err($errors, 'no_telefon') ?>
            </div>

            <div class="col-md-6">
                <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                <select class="form-select<?= cls($errors, 'semester') ?>" id="semester" name="semester">
                    <option value="">-- Pilih Semester --</option>
                    <?php foreach ($senarai_semester as $s): ?>
                        <option value="<?= e($s) ?>"<?= $semester_dipilih === $s ? ' selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= err($errors, 'semester') ?>
            </div>

            <div class="col-12">
                <label for="sebab_permohonan" class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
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
