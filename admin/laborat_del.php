<?php
include_once("../library/koneksi.php");

if (isset($_GET["aksi"], $_GET["nmr"])) {
	if ($_GET["aksi"] === "hapus") {
		// Prepared statement untuk delete
		$stmt = $conn->prepare("DELETE FROM laboratorium WHERE kd_lab = ?");
		$stmt->bind_param("s", $_GET["nmr"]);

		if ($stmt->execute()) {
			// Redirect setelah hapus sukses
			echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> Data laboratorium berhasil dihapus.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
			echo "<meta http-equiv='refresh' content='2; url=?menu=laborat'>";
		} else {
			echo '<div class="alert alert-danger">Gagal menghapus data: ' . htmlspecialchars($stmt->error) . '</div>';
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
            <strong>Perhatian!</strong> Parameter aksi dan nmr tidak ditemukan.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}
