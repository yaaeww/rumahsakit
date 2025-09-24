<?php
include_once("../library/koneksi.php"); // Pastikan koneksi mysqli tersimpan di $conn

// Paging
$row = 20;
$hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 0;

// Hitung total data user
$pageSql = "SELECT COUNT(*) AS total FROM login";
$pageQry = mysqli_query($conn, $pageSql) or die("error paging: " . mysqli_error($conn));
$data = mysqli_fetch_assoc($pageQry);
$jml = $data['total'];
$max = ceil($jml / $row);

// Proses insert user saat form disubmit
if (isset($_POST["user"])) {
    $username = $_POST["usr"] ?? '';
    $password = $_POST["pas"] ?? '';
    $nama     = $_POST["nma"] ?? '';
    $alamat   = $_POST["alt"] ?? '';

    // Simple sanitasi (lebih baik pakai prepared statement)
    $username = mysqli_real_escape_string($conn, $username);
    $password = md5($password);
    $nama     = mysqli_real_escape_string($conn, $nama);
    $alamat   = mysqli_real_escape_string($conn, $alamat);

    $insertSql = "INSERT INTO login SET username='$username', password='$password', nama='$nama', alamat='$alamat'";
    if (mysqli_query($conn, $insertSql)) {
        echo "<meta http-equiv='refresh' content='0; url=?menu=user'>";
        echo "<center><div class='alert alert-success alert-dismissable'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <b>Berhasil menambah ke database!!</b>
              </div></center>";
    } else {
        echo "<center><div class='alert alert-warning alert-dismissable'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <b>Gagal menambah ke database!! Error: " . mysqli_error($conn) . "</b>
              </div></center>";
    }
}

// Panggil function user jika ada (pastikan fungsi ini ada di file fungsi lain)
// user();

?>
<a href="#myModal" class="btn btn-primary btn-rect" data-toggle="modal"><i class='icon icon-white icon-plus'></i> Tambah User</a><p>

<div class="panel panel-default">
    <div class="panel-heading">
        Daftar User
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Kode User</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Alamat</th>
                        <th width="90">Aksi</th>
                    </tr>
                </thead>
                <tbody>
<?php
$usSql = "SELECT * FROM login ORDER BY kd_user DESC LIMIT $hal, $row";
$usQry = mysqli_query($conn, $usSql) or die("Query User salah: " . mysqli_error($conn));

$nomor = $hal + 1;
while ($us = mysqli_fetch_assoc($usQry)) {
    echo "<tr>
            <td>" . $nomor . "</td>
            <td>" . htmlspecialchars($us['username']) . "</td>
            <td>" . htmlspecialchars($us['nama']) . "</td>
            <td>" . htmlspecialchars($us['alamat']) . "</td>
            <td>
                <div class='btn-group'>
                    <a href='?menu=user_del&aksi=hapus&nmr=" . urlencode($us['kd_user']) . "' class='btn btn-xs btn-danger tipsy-kiri-atas' title='Hapus Data Ini' onclick=\"return confirm('ANDA YAKIN AKAN MENGHAPUS DATA PENTING INI ... ?')\">
                        <i class='icon-remove icon-white'></i>
                    </a>
                </div>
            </td>
          </tr>";
    $nomor++;
}
?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" align="right">
                            <ul class="pagination pagination-sm" style="margin:0;">
<?php
for ($h = 1; $h <= $max; $h++) {
    $offset = $row * ($h - 1);
    echo "<li><a href='?menu=user&hal=$offset'>$h</a></li>";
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
