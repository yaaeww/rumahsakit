<?php
include_once("../library/koneksi.php"); // $conn untuk koneksi mysqli

// Fungsi format tanggal (contoh, sesuaikan)
function tanggal($tgl) {
    return date('d-m-Y', strtotime($tgl));
}

// Paging
$row = 20;
$hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 0;

// Hitung total data
$pageSql = "SELECT COUNT(*) AS total FROM dokter";
$pageQry = mysqli_query($conn, $pageSql) or die("error paging: " . mysqli_error($conn));
$data = mysqli_fetch_assoc($pageQry);
$jml = $data['total'];
$max = ceil($jml / $row);
?>

<a href="?menu=dokter_add" class="btn btn-primary btn-rect"><i class='icon icon-white icon-plus'></i> Tambah Dokter</a><p>

<div class="panel panel-default">
    <div class="panel-heading">
        Daftar Dokter
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Kode Dokter</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Nama Dokter</th>
                        <th width="90">Aksi</th>
                    </tr>
                </thead>
                <tbody>
<?php
$kjgSql = "SELECT * FROM dokter ORDER BY kd_dokter DESC LIMIT $hal, $row";
$kjgQry = mysqli_query($conn, $kjgSql) or die("Query Dokter salah: " . mysqli_error($conn));

while ($kjg = mysqli_fetch_assoc($kjgQry)) {
    echo "<tr>
            <td>" . htmlspecialchars($kjg['kd_dokter']) . "</td>
            <td>" . tanggal($kjg['tgl_kunjungan']) . "</td>
            <td>" . htmlspecialchars($kjg['nm_dokter']) . "</td>
            <td>
                <div class='btn-group'>
                    <a href='?menu=dokter_del&aksi=hapus&nmr=" . urlencode($kjg['kd_dokter']) . "' class='btn btn-xs btn-danger tipsy-kiri-atas' title='Hapus Data Ini' onclick=\"return confirm('ANDA YAKIN AKAN MENGHAPUS DATA PENTING INI ... ?')\">
                        <i class='icon-remove icon-white'></i>
                    </a>
                    <a href='?menu=dokter_edit&aksi=edit&nmr=" . urlencode($kjg['kd_dokter']) . "' class='btn btn-xs btn-info tipsy-kiri-atas' title='Edit Data ini'>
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
    echo "<li><a href='?menu=dokter&hal=$offset'>$h</a></li>";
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
