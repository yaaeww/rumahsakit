<?php
include_once("../library/koneksi.php");

if (isset($_GET["aksi"], $_GET["nmr"])) {
	if ($_GET["aksi"] === "hapus") {
		$kd_tindakan = $_GET["nmr"];

		// Prepared statement untuk hapus data
		$stmt = $conn->prepare("DELETE FROM tindakan WHERE kd_tindakan = ?");
		$stmt->bind_param("s", $kd_tindakan);

		if ($stmt->execute()) {
			// Redirect ke halaman tindakan setelah sukses hapus
			echo "<meta http-equiv='refresh' content='0; url=?menu=tindakan'>";
			// Bisa juga tampilkan pesan sukses jika perlu sebelum redirect
		} else {
			echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Gagal menghapus data: ' . htmlspecialchars($stmt->error) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
		}

		$stmt->close();
	} else {
		echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Perhatian!</strong> Aksi tidak dikenali.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
	}
} else {
	echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Perhatian!</strong> Data yang dihapus tidak ada atau parameter kurang lengkap.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}
