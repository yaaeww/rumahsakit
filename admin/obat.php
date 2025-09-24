<?php
include_once("../library/koneksi.php"); // pastikan koneksi mysqli disimpan di $conn

// Paging (pembagian halamanan)
$row = 20;
$hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 0;

// Hitung total data obat
$pageSql = "SELECT COUNT(*) AS total FROM obat";
$pageQry = mysqli_query($conn, $pageSql) or die("error paging: " . mysqli_error($conn));
$pageRow = mysqli_fetch_assoc($pageQry);
$jml = $pageRow['total'];
$max = ceil($jml / $row);

// Proses input tambah obat
if (isset($_POST["obt"])) {
    // Ambil dan sanitasi input
    $nama = trim($_POST["nama"]);
    $jmlObat = (int)$_POST["jml"];
    $ukuran = trim($_POST["ukr"]);
    $harga = (float)$_POST["hrg"];

    if ($nama !== "" && $jmlObat > 0 && $ukuran !== "" && $harga > 0) {
        // Prepared statement insert
        $stmt = mysqli_prepare($conn, "INSERT INTO obat (nm_obat, jml_obat, ukuran, harga) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sisd", $nama, $jmlObat, $ukuran, $harga);
        $exec = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($exec) {
            echo "<meta http-equiv='refresh' content='0; url=?menu=obat'>";
            echo "<center><div class='alert alert-success alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    <b>Berhasil menambah ke database!!</b>
                  </div></center>";
        } else {
            echo "<center><div class='alert alert-warning alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    <b>Gagal menambah ke database!!</b>
                  </div></center>";
        }
    } else {
        echo "<center><div class='alert alert-warning alert-dismissable'>
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                <b>Data tidak valid atau ada yang kosong!!</b>
              </div></center>";
    }
}
?>

<a href="#myModal" class="btn btn-primary btn-rect" data-toggle="modal"><i class='icon icon-white icon-plus'></i> Tambah Obat</a><p>

<div class="panel panel-default">
    <div class="panel-heading">
        Daftar Obat
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="140">Kode Obat</th>
                        <th>Nama Obat</th>
                        <th>Jumlah Obat</th>
                        <th>Ukuran</th>
                        <th>Harga (Rp.)</th>
                        <th width="90">Aksi</th>
                    </tr>
                </thead>
                <tbody>
<?php
$obtSql = "SELECT * FROM obat ORDER BY kd_obat DESC LIMIT ?, ?";
$stmt = mysqli_prepare($conn, $obtSql);
mysqli_stmt_bind_param($stmt, "ii", $hal, $row);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($obat = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>" . htmlspecialchars($obat['kd_obat']) . "</td>
            <td>" . htmlspecialchars($obat['nm_obat']) . "</td>
            <td>" . htmlspecialchars($obat['jml_obat']) . "</td>
            <td>" . htmlspecialchars($obat['ukuran']) . "</td>
            <td align='right'>" . number_format($obat['harga'], 0, ',', '.') . "</td>
            <td>
                <div class='btn-group'>
                    <a href='?menu=obat_del&aksi=hapus&nmr=" . urlencode($obat['kd_obat']) . "' class='btn btn-xs btn-danger' title='Hapus Data Ini' onclick=\"return confirm('ANDA YAKIN AKAN MENGHAPUS DATA PENTING INI ... ?')\"><i class='icon-remove icon-white'></i></a>
                    <a href='?menu=obat_edit&aksi=edit&nmr=" . urlencode($obat['kd_obat']) . "' class='btn btn-xs btn-info' title='Edit Data ini'><i class='icon-edit icon-white'></i></a>
                </div>
            </td>
          </tr>";
}
mysqli_stmt_close($stmt);
?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" align="right">
                            <ul class="pagination pagination-sm">
<?php
for ($h = 1; $h <= $max; $h++) {
    $offset = $row * ($h - 1);
    echo "<li class='page-item'><a class='page-link' href='?menu=obat&hal=$offset'>$h</a></li>";
}
?>
                            </ul>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
