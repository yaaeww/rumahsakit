<?php
session_start();
include_once("../library/koneksi.php");

if (isset($_POST["lab"])) {
    // Prepared statement untuk insert
    $stmt = $conn->prepare("INSERT INTO laboratorium (no_rm, hasil_lab, ket) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST["tgl"], $_POST["hasil"], $_POST["ket"]);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> Data berhasil ditambahkan ke database.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
        echo "<meta http-equiv='refresh' content='2; url=?menu=laborat'>";
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal!</strong> Terjadi kesalahan saat menyimpan data: ' . htmlspecialchars($stmt->error) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
    $stmt->close();
}
?>

<div class="card">
    <div class="card-header">
        <h5>Tambah Laboratorium</h5>
    </div>
    <div class="card-body">
        <form action="" method="post" class="needs-validation" novalidate>
            <div class="mb-3 row">
                <label for="tgl" class="col-sm-4 col-form-label">Tanggal Rekam Medis</label>
                <div class="col-sm-4">
                    <select name="tgl" id="tgl" class="form-select" required>
                        <option value="" disabled selected>Pilih Tanggal</option>
                        <?php
                        $rmQuery = "SELECT no_rm, tgl_pemeriksaan FROM rekam_medis ORDER BY tgl_pemeriksaan DESC";
                        $rmResult = $conn->query($rmQuery);
                        while ($rmRow = $rmResult->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($rmRow['no_rm']) . '">' . htmlspecialchars($rmRow['tgl_pemeriksaan']) . '</option>';
                        }
                        ?>
                    </select>
                    <div class="invalid-feedback">
                        Silakan pilih tanggal rekam medis.
                    </div>
                </div>
            </div>

            <div class="mb-3 row">
                <label for="hasil" class="col-sm-4 col-form-label">Hasil Laborat</label>
                <div class="col-sm-4">
                    <input type="text" id="hasil" name="hasil" class="form-control" required>
                    <div class="invalid-feedback">
                        Hasil laborat harus diisi.
                    </div>
                </div>
            </div>

            <div class="mb-3 row">
                <label for="ket" class="col-sm-4 col-form-label">Keterangan</label>
                <div class="col-sm-4">
                    <textarea id="ket" name="ket" class="form-control" rows="3" required></textarea>
                    <div class="invalid-feedback">
                        Keterangan harus diisi.
                    </div>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" name="lab" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
// Bootstrap 5 form validation
(() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})();
</script>
