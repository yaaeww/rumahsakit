<?php
include_once("../library/koneksi.php"); // $conn

// Fungsi sanitasi input sederhana
function sanitize($data, $conn) {
    return mysqli_real_escape_string($conn, trim($data));
}

// Paging setup
$row = 20;
$hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 0;

// Hitung total data poliklinik
$pageSql = "SELECT COUNT(*) AS total FROM poliklinik";
$pageQry = mysqli_query($conn, $pageSql) or die("error paging: " . mysqli_error($conn));
$data = mysqli_fetch_assoc($pageQry);
$jml = $data['total'];
$max = ceil($jml / $row);

// Proses insert data dari form modal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pol'])) {
    $nama = sanitize($_POST['nama'], $conn);
    $lantai = sanitize($_POST['lnt'], $conn);

    if ($nama != '' && $lantai != '') {
        $insertSql = "INSERT INTO poliklinik (nm_poli, lantai) VALUES ('$nama', '$lantai')";
        if (mysqli_query($conn, $insertSql)) {
            echo "<div class='alert alert-success alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    <b>Berhasil menambah ke database!!</b>
                  </div>";
            echo "<meta http-equiv='refresh' content='2; url=?menu=poliklinik'>";
        } else {
            echo "<div class='alert alert-danger alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    <b>Gagal menambah ke database: " . mysqli_error($conn) . "</b>
                  </div>";
        }
    } else {
        echo "<div class='alert alert-warning alert-dismissable'>
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                <b>Mohon lengkapi semua field!</b>
              </div>";
    }
}

// Fungsi menampilkan data poliklinik (opsional kalau kamu ada di file lain)
// poli();

?>

<!-- Tombol tambah data (buka modal bootstrap) -->
<a href="#myModal" class="btn btn-primary btn-rect" data-toggle="modal"><i class='icon icon-white icon-plus'></i> Tambah Poliklinik</a><p>

<!-- Modal Form Tambah Poliklinik -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog">
  <form method="post" action="">
   <div class="modal-content">
    <div class="modal-header">
     <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
     <h4 class="modal-title" id="myModalLabel">Tambah Poliklinik</h4>
    </div>
    <div class="modal-body">
     <div class="form-group">
      <label>Nama Poliklinik</label>
      <input type="text" name="nama" class="form-control" required>
     </div>
     <div class="form-group">
      <label>Lantai</label>
      <input type="text" name="lnt" class="form-control" required>
     </div>
     <input type="hidden" name="pol" value="1">
    </div>
    <div class="modal-footer">
     <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
     <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
   </div>
  </form>
 </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        Daftar Poliklinik
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="140">Kode Poliklinik</th>
                        <th>Nama Poliklinik</th>
                        <th>Lantai Poliklinik</th>
                        <th width="90">Aksi</th>
                    </tr>
                </thead>
                <tbody>
<?php
$poliSql = "SELECT * FROM poliklinik ORDER BY kd_poli DESC LIMIT $hal, $row";
$poliQry = mysqli_query($conn, $poliSql) or die("Query Poliklinik salah: " . mysqli_error($conn));

while ($poli = mysqli_fetch_assoc($poliQry)) {
    echo "<tr>
            <td>" . htmlspecialchars($poli['kd_poli']) . "</td>
            <td>" . htmlspecialchars($poli['nm_poli']) . "</td>
            <td>" . htmlspecialchars($poli['lantai']) . "</td>
            <td>
                <div class='btn-group'>
                    <a href='?menu=poliklinik_del&aksi=hapus&nmr=" . urlencode($poli['kd_poli']) . "' class='btn btn-xs btn-danger tipsy-kiri-atas' title='Hapus Data Ini' onclick=\"return confirm('ANDA YAKIN AKAN MENGHAPUS DATA PENTING INI ... ?')\">
                        <i class='icon-remove icon-white'></i>
                    </a> 
                    <a href='?menu=poliklinik_edit&aksi=edit&nmr=" . urlencode($poli['kd_poli']) . "' class='btn btn-xs btn-info tipsy-kiri-atas' title='Edit Data ini'>
                        <i class='icon-edit icon-white'></i>
                    </a>
                </div>
            </td>
          </tr>";
}
?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" align="right">
                            <ul class="pagination pagination-sm" style="margin:0;">
<?php
for ($h = 1; $h <= $max; $h++) {
    $offset = $row * ($h - 1);
    echo "<li><a href='?menu=poliklinik&hal=$offset'>$h</a></li>";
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
