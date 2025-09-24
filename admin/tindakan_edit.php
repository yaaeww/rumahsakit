<?php
if (isset($_GET["aksi"], $_GET["nmr"])) {
    include_once("../library/koneksi.php");

    // Ambil data tindakan yang akan diedit
    $stmt = $conn->prepare("SELECT * FROM tindakan WHERE kd_tindakan = ?");
    $stmt->bind_param("s", $_GET["nmr"]);
    $stmt->execute();
    $result = $stmt->get_result();
    $editDb = $result->fetch_assoc();
    $stmt->close();

    if (!$editDb) {
        echo '<div class="alert alert-warning" role="alert">Data tidak ditemukan.</div>';
        exit;
    }

    // Proses update saat submit form
    if (isset($_POST["tdk"])) {
        $stmt = $conn->prepare("UPDATE tindakan SET nm_tindakan = ?, ket = ? WHERE kd_tindakan = ?");
        $stmt->bind_param("sss", $_POST["nama"], $_POST["ket"], $_GET["nmr"]);

        if ($stmt->execute()) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> Data berhasil diedit.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
            echo "<meta http-equiv='refresh' content='2; url=?menu=tindakan'>";
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal!</strong> Terjadi kesalahan: ' . htmlspecialchars($stmt->error) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        $stmt->close();
    }
?>

<div class="card">
    <div class="card-header">
        <h5>Edit Tindakan</h5>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="mb-3 row">
                <label for="nama" class="col-sm-4 col-form-label">Nama Tindakan</label>
                <div class="col-sm-6">
                    <input type="text" id="nama" name="nama" class="form-control" required value="<?php echo htmlspecialchars($editDb["nm_tindakan"]); ?>" />
                </div>
            </div>
            <div class="mb-3 row">
                <label for="ket" class="col-sm-4 col-form-label">Keterangan</label>
                <div class="col-sm-6">
                    <textarea id="ket" name="ket" class="form-control" required><?php echo htmlspecialchars($editDb["ket"]); ?></textarea>
                </div>
            </div>
            <div class="text-center">
                <button type="submit" name="tdk" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php
} else {
    echo '<div class="alert alert-warning" role="alert">Parameter tidak lengkap.</div>';
}
?>
