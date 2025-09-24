<?php
include_once("../library/koneksi.php");

// Ganti koneksi lama ke mysqli
$mysqli = new mysqli($host, $user, $pass, $dbname);

if ($mysqli->connect_errno) {
    die("Gagal koneksi ke database: " . $mysqli->connect_error);
}

if (isset($_GET["aksi"]) && $_GET["aksi"] == "hapus" && isset($_GET["nmr"])) {
    $no_pasien = $_GET["nmr"];

    // Siapkan statement hapus
    $stmt = $mysqli->prepare("DELETE FROM pasien WHERE no_pasien = ?");
    $stmt->bind_param("s", $no_pasien);

    if ($stmt->execute()) {
        echo "<meta http-equiv='refresh' content='0; url=?menu=pasien'>";
    } else {
        echo "<center><div class='alert alert-danger alert-dismissable'>
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                <b>Gagal menghapus data: " . htmlspecialchars($stmt->error) . "</b>
            </div></center>";
    }

    $stmt->close();
} else {
    echo "<center><div class='alert alert-warning alert-dismissable'>
            <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
            <b>Data yang ingin dihapus tidak ditemukan atau parameter salah!</b>
        </div></center>";
}

$mysqli->close();
?>
