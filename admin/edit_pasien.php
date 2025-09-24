<?php
if (isset($_GET["aksi"]) && isset($_GET["nmr"])) {
	include_once("../library/koneksi.php");

	// Buat koneksi mysqli
	$mysqli = new mysqli($host, $user, $pass, $dbname);

	if ($mysqli->connect_errno) {
		die("Gagal koneksi ke database: " . $mysqli->connect_error);
	}

	// Ambil parameter no_pasien dan sanitasi
	$no_pasien = $_GET["nmr"];

	// Prepare statement untuk select data pasien
	$stmt = $mysqli->prepare("SELECT * FROM pasien WHERE no_pasien = ?");
	$stmt->bind_param("s", $no_pasien);
	$stmt->execute();
	$result = $stmt->get_result();
	$editDb = $result->fetch_assoc();
	$stmt->close();

	if (!$editDb) {
		echo "<div class='alert alert-danger'>Data pasien tidak ditemukan.</div>";
		exit;
	}

	// Jika form disubmit
	if (isset($_POST["pasien"])) {
		// Ambil data dari POST, bisa juga lakukan sanitasi lebih lanjut
		$nama = $_POST["nama"];
		$jk = $_POST["jk"];
		$agama = $_POST["agama"];
		$alamat = $_POST["alamat"];
		$tgl = $_POST["tgl"];
		$usia = $_POST["usia"];
		$nomor = $_POST["nomor"];
		$kk = $_POST["kk"];
		$hub_kel = $_POST["hub_kel"];

		// Update data dengan prepared statement
		$updateStmt = $mysqli->prepare("UPDATE pasien SET nm_pasien=?, j_kel=?, agama=?, alamat=?, tgl_lhr=?, usia=?, no_tlp=?, nm_kk=?, hub_kel=? WHERE no_pasien=?");
		$updateStmt->bind_param("sssssissss", $nama, $jk, $agama, $alamat, $tgl, $usia, $nomor, $kk, $hub_kel, $no_pasien);
		$updateStmt->execute();

		if ($updateStmt->affected_rows > 0) {
			echo "<meta http-equiv='refresh' content='0; url=?menu=pasien'>";
			echo "<center><div class='alert alert-success alert-dismissable'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<b>Berhasil mengedit data!!</b>
					</div></center>";
		} else {
			echo "<div class='alert alert-warning'>Tidak ada perubahan data atau gagal mengupdate.</div>";
		}

		$updateStmt->close();
	}

	// Fungsi bantu untuk set selected option
	function selected($value, $option)
	{
		return $value === $option ? "selected" : "";
	}
?>

	<div class="span9">
		<div class="well" style="fixed:center;">
			<b>SIRS - Guthul Developer</b>
			<p style="margin-top:10px;">
			<form action="" method="post" class="form-horizontal">
				<div class="form-group">
					<label class="control-label col-lg-4">Nama Pasien</label>
					<div class="col-lg-4">
						<input type="text" name="nama" value="<?php echo htmlspecialchars($editDb["nm_pasien"]); ?>" required class="form-control" />
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4">Jenis Kelamin</label>
					<div class="col-lg-2">
						<select name="jk" class="form-control" required>
							<option value="Pria" <?php echo selected($editDb["j_kel"], "Pria"); ?>>Pria</option>
							<option value="Wanita" <?php echo selected($editDb["j_kel"], "Wanita"); ?>>Wanita</option>
						</select>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4">Agama</label>
					<div class="col-lg-2">
						<select name="agama" class="form-control" required>
							<option value="Islam" <?php echo selected($editDb["agama"], "Islam"); ?>>Islam</option>
							<option value="Kristen" <?php echo selected($editDb["agama"], "Kristen"); ?>>Kristen</option>
							<option value="Hindu" <?php echo selected($editDb["agama"], "Hindu"); ?>>Hindu</option>
							<option value="Budha" <?php echo selected($editDb["agama"], "Budha"); ?>>Budha</option>
						</select>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4">Alamat</label>
					<div class="col-lg-4">
						<input type="text" name="alamat" value="<?php echo htmlspecialchars($editDb["alamat"]); ?>" required class="form-control" />
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4" for="dp1">Tanggal Lahir</label>
					<div class="col-lg-4">
						<input type="date" name="tgl" value="<?php echo htmlspecialchars($editDb["tgl_lhr"]); ?>" required class="form-control" />
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4">Usia</label>
					<div class="col-lg-4">
						<input type="number" name="usia" value="<?php echo htmlspecialchars($editDb["usia"]); ?>" required class="form-control" />
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4">Nomor Telepon</label>
					<div class="col-lg-4">
						<input type="tel" name="nomor" value="<?php echo htmlspecialchars($editDb["no_tlp"]); ?>" required class="form-control" />
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4">Nama Kepala Keluarga</label>
					<div class="col-lg-4">
						<input type="text" name="kk" value="<?php echo htmlspecialchars($editDb["nm_kk"]); ?>" required class="form-control" />
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4">Hubungan Keluarga</label>
					<div class="col-lg-2">
						<select name="hub_kel" class="form-control" required>
							<option value="Anak Kandung" <?php echo selected($editDb["hub_kel"], "Anak Kandung"); ?>>Anak Kandung</option>
							<option value="Lainnya" <?php echo selected($editDb["hub_kel"], "Lainnya"); ?>>Lainnya</option>
						</select>
					</div>
				</div>
				<div class="form-actions no-margin-bottom" style="text-align:center;">
					<input type="submit" name="pasien" value="Simpan" class="btn btn-primary" />
				</div>
			</form>
		</div>
	</div>

<?php
	$mysqli->close();
} else {
	echo "<div class='alert alert-danger'>Parameter tidak lengkap.</div>";
}
?>