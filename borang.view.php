
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Cuti Pelajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?source=session" class="btn btn-primary">
            Session
        </a>

        <a href="index.php?source=cookies" class="btn btn-primary">
            Cookies
        </a>

        <a href="index.php?source=mysql" class="btn btn-primary">
            MySQL
        </a>

    </div>

    <h2 class="text-center mb-4">
        BORANG PERMOHONAN CUTI PELAJAR
    </h2>

    <form action="proses.php" method="POST" id="borangCuti" novalidate>

        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>
            <input type="text" name="nama" class="form-control"
                   value="<?= old('nama', $data) ?>" required>
            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['nama'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila isi nama penuh.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                No. Pendaftaran <span class="text-danger">*</span>
            </label>
            <input type="text" name="no_pendaftaran" class="form-control"
                   value="<?= old('no_pendaftaran', $data) ?>" required>
            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['no_pendaftaran'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila isi nombor pendaftaran.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>
            <input type="text" name="ic" class="form-control"
                   value="<?= old('ic', $data) ?>" required>
            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['ic'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila isi nombor kad pengenalan.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Kelas <span class="text-danger">*</span>
            </label>
            <input type="text" name="kelas" class="form-control"
                   value="<?= old('kelas', $data) ?>" required>
            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['kelas'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila isi kelas.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>
            <input type="email" name="email" class="form-control"
                   value="<?= old('email', $data) ?>" required>
            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['email'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila isi alamat email yang sah.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Jenis Cuti <span class="text-danger">*</span>
            </label>

            <select name="jenis_cuti" class="form-select" required>

                <option value="">Pilih Jenis Cuti</option>

                <?php
                $jenis = [
                    'Cuti Sakit',
                    'Cuti Kecemasan',
                    'Cuti Urusan Keluarga',
                    'Cuti Peribadi'
                ];

                foreach ($jenis as $pilihan) {
                    $selected = (($data['jenis_cuti'] ?? '') == $pilihan)
                        ? 'selected' : '';

                    echo '<option value="' . htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>'
                        . htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8')
                        . '</option>';
                }
                ?>

            </select>

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['jenis_cuti'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila pilih jenis cuti.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Mula Cuti <span class="text-danger">*</span>
            </label>
            <input type="date" name="tarikh_mula" class="form-control"
                   value="<?= old('tarikh_mula', $data) ?>" required>
            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['tarikh_mula'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila pilih tarikh mula cuti.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Akhir Cuti <span class="text-danger">*</span>
            </label>
            <input type="date" name="tarikh_akhir" class="form-control"
                   value="<?= old('tarikh_akhir', $data) ?>" required>
            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['tarikh_akhir'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila pilih tarikh akhir cuti.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan Cuti <span class="text-danger">*</span>
            </label>
            <textarea name="sebab" class="form-control"
                      rows="3" required><?= old('sebab', $data) ?></textarea>
            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['sebab'] ?? '') ?>
            </div>
            <div class="field-warning text-danger small mt-1" hidden>
                Sila nyatakan sebab permohonan cuti.
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            Submit
        </button>

    </form>

</div>

<script>
document.getElementById('borangCuti').addEventListener('submit', function(event) {

    let valid = true;

    const fields = this.querySelectorAll('[required]');

    fields.forEach(function(field) {

        const warning = field.parentElement.querySelector('.field-warning');

        let message = '';

        if (field.value.trim() === '') {
            message = 'empty';
        } else if (field.type === 'email' && !field.checkValidity()) {
            message = 'email';
        }

        if (message !== '') {
            valid = false;
            warning.hidden = false;

            if (message === 'email') {
                warning.textContent = 'Sila isi alamat email yang sah.';
            }
        } else {
            warning.hidden = true;
        }

    });

    if (!valid) {
        event.preventDefault();
    }

});

document.querySelectorAll('#borangCuti [required]').forEach(function(field) {

    field.addEventListener('input', function() {
        if (this.value.trim() !== '' && this.checkValidity()) {
            const warning = this.parentElement.querySelector('.field-warning');
            warning.hidden = true;
        }
    });

    field.addEventListener('change', function() {
        if (this.value.trim() !== '' && this.checkValidity()) {
            const warning = this.parentElement.querySelector('.field-warning');
            warning.hidden = true;
        }
    });

});
</script>

</body>
</html>
