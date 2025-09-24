<?php
session_start();

if (isset($_POST["pasien"])) {
	include_once("../library/koneksi.php");

	// Buat koneksi mysqli
	$mysqli = new mysqli($host, $user, $pass, $dbname);

	if ($mysqli->connect_errno) {
		die("Gagal koneksi ke database: " . $mysqli->connect_error);
	}

	// Ambil data dari POST dan sanitasi sederhana
	$nama = $_POST["nama"];
	$jk = $_POST["jk"];
	$agama = $_POST["agama"];
	$alamat = $_POST["alamat"];
	$tgl = $_POST["tgl"];
	$usia = $_POST["usia"];
	$nomor = $_POST["nomor"];
	$kk = $_POST["kk"];
	$hub_kel = $_POST["hub_kel"];

	// Prepare query insert
	$stmt = $mysqli->prepare("INSERT INTO pasien (nm_pasien, j_kel, agama, alamat, tgl_lhr, usia, no_tlp, nm_kk, hub_kel) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
	$stmt->bind_param("sssssiiss", $nama, $jk, $agama, $alamat, $tgl, $usia, $nomor, $kk, $hub_kel);

	if ($stmt->execute()) {
		echo "<meta http-equiv='refresh' content='0; url=?menu=pasien'>";
		echo "<center><div class='alert alert-success alert-dismissable'>
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                <b>Berhasil menambah ke database!!</b>
            </div></center>";
	} else {
		echo "<center><div class='alert alert-danger alert-dismissable'>
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                <b>Gagal menambah ke database: " . htmlspecialchars($stmt->error) . "</b>
            </div></center>";
	}

	$stmt->close();
	$mysqli->close();
}
?>

<div class="box">
	<header>
		<h5>Tambah Laboratorium</h5>
	</header>
	<div class="body">
		<form action="" method="post" class="form-horizontal">
			<div class="form-group">
				<label class="control-label col-lg-4">Nama Pasien</label>
				<div class="col-lg-4">
					<input type="text" name="nama" autofocus required class="form-control" />
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-lg-4">Jenis Kelamin</label>
				<div class="col-lg-2">
					<select name="jk" class="form-control" required>
						<option value="Pria">Pria</option>
						<option value="Wanita">Wanita</option>
					</select>
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-lg-4">Agama</label>
				<div class="col-lg-2">
					<select name="agama" class="form-control" required>
						<option value="Islam">Islam</option>
						<option value="Kristen">Kristen</option>
						<option value="Hindu">Hindu</option>
						<option value="Budha">Budha</option>
					</select>
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-lg-4">Alamat</label>
				<div class="col-lg-4">
					<input type="text" required name="alamat" class="form-control" />
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-lg-4">Tanggal Lahir</label>
				<div class="col-lg-2">
					<input type="date" name="tgl" class="form-control" required />
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-lg-4">Usia</label>
				<div class="col-lg-4">
					<input type="number" required name="usia" class="form-control" />
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-lg-4">Nomor Telepon</label>
				<div class="col-lg-4">
					<input type="tel" required name="nomor" class="form-control" />
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-lg-4">Nama Kepala Keluarga</label>
				<div class="col-lg-4">
					<input type="text" required name="kk" class="form-control" />
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-lg-4">Hubungan Keluarga</label>
				<div class="col-lg-2">
					<select name="hub_kel" class="form-control" required>
						<option value="Anak Kandung">Anak Kandung</option>
						<option value="Lainnya">Lainnya</option>
					</select>
				</div>
			</div>
			<div class="form-actions no-margin-bottom" style="text-align:center;">
				<input type="submit" name="pasien" value="Simpan" class="btn btn-primary" />
			</div>
		</form>
	</div>
</div>