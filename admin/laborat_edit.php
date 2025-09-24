<?php
if (isset($_GET["aksi"], $_GET["nmr"])) {
	include_once("../library/koneksi.php");

	// Prepared statement untuk ambil data laboratorium sesuai kd_lab
	$stmt = $conn->prepare("SELECT * FROM laboratorium WHERE kd_lab = ?");
	$stmt->bind_param("s", $_GET["nmr"]);
	$stmt->execute();
	$result = $stmt->get_result();
	$editDb = $result->fetch_assoc();
	$stmt->close();

	if (!$editDb) {
		echo '<div class="alert alert-danger">Data tidak ditemukan.</div>';
		exit;
	}

	if (isset($_POST["lab"])) {
		// Ambil data dari form
		$no_rm = $_POST["tgl"];
		$hasil_lab = $_POST["hasil"];
		$ket = $_POST["ket"];

		// Update dengan prepared statement
		$stmt = $conn->prepare("UPDATE laboratorium SET no_rm = ?, hasil_lab = ?, ket = ? WHERE kd_lab = ?");
		$stmt->bind_param("ssss", $no_rm, $hasil_lab, $ket, $_GET["nmr"]);

		if ($stmt->execute()) {
			echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> Data berhasil diedit.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
			echo "<meta http-equiv='refresh' content='2; url=?menu=laborat'>";
		} else {
			echo '<div class="alert alert-danger">Gagal mengupdate data: ' . htmlspecialchars($stmt->error) . '</div>';
		}
		$stmt->close();
	}
?>

	<div class="container mt-4">
		<h5 class="mb-4">Edit Laboratorium</h5>
		<form action="" method="post" class="needs-validation" novalidate>
			<div class="mb-3 row">
				<label for="tgl" class="col-sm-3 col-form-label">Tanggal Rekam Medis</label>
				<div class="col-sm-6">
					<select name="tgl" id="tgl" class="form-select" required>
						<option value="" disabled>-- Pilih Tanggal Rekam Medis --</option>
						<?php
						// Ambil data rekam_medis
						$rmSql = "SELECT * FROM rekam_medis ORDER BY tgl_pemeriksaan DESC";
						$rmQry = mysqli_query($conn, $rmSql);
						while ($rmR = mysqli_fetch_assoc($rmQry)) {
							$selected = ($rmR['no_rm'] == $editDb['no_rm']) ? 'selected' : '';
							echo "<option value='" . htmlspecialchars($rmR['no_rm']) . "' $selected>" . htmlspecialchars($rmR['tgl_pemeriksaan']) . "</option>";
						}
						?>
					</select>
					<div class="invalid-feedback">Harap pilih tanggal rekam medis.</div>
				</div>
			</div>

			<div class="mb-3 row">
				<label for="hasil" class="col-sm-3 col-form-label">Hasil Laborat</label>
				<div class="col-sm-6">
					<input type="text" id="hasil" name="hasil" class="form-control" value="<?php echo htmlspecialchars($editDb["hasil_lab"]); ?>" required>
					<div class="invalid-feedback">Hasil laborat tidak boleh kosong.</div>
				</div>
			</div>

			<div class="mb-3 row">
				<label for="ket" class="col-sm-3 col-form-label">Keterangan</label>
				<div class="col-sm-6">
					<textarea id="ket" name="ket" class="form-control" rows="3" required><?php echo htmlspecialchars($editDb["ket"]); ?></textarea>
					<div class="invalid-feedback">Keterangan tidak boleh kosong.</div>
				</div>
			</div>

			<div class="text-center">
				<button type="submit" name="lab" class="btn btn-primary px-5">Simpan</button>
			</div>
		</form>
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
		})()
	</script>

<?php } else {
	echo '<div class="alert alert-warning">Parameter aksi dan nmr tidak ditemukan.</div>';
} ?>