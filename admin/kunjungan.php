<?php
include_once("../library/koneksi.php"); // pastikan koneksi mysqli di $conn

// Paging (pembagian halamanan)
$row = 20;
$hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 0;

// Hitung total data
$pageSql = "SELECT COUNT(*) AS total FROM kunjungan";
$pageQry = mysqli_query($conn, $pageSql) or die("Error paging: " . mysqli_error($conn));
$pageRow = mysqli_fetch_assoc($pageQry);
$jml = $pageRow['total'];

$max = ceil($jml / $row);
?>

<a href="?menu=kunjungan_add" class="btn btn-primary btn-rect"><i class='icon icon-white icon-plus'></i> Tambah Kunjungan</a><p>

<div class="panel panel-default">
    <div class="panel-heading">
        Daftar Kunjungan
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Kode Kunjungan</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Nomor Pasien</th>
                        <th>Kode Poliklinik</th>
                        <th>Jam Kunjungan</th>
                        <th width="90">Aksi</th>
                    </tr>
                </thead>
                <tbody>
<?php
// Ambil data kunjungan dengan limit dan offset
$kjgSql = "SELECT * FROM kunjungan ORDER BY kd_kunjungan DESC LIMIT ?, ?";
$stmt = mysqli_prepare($conn, $kjgSql);
mysqli_stmt_bind_param($stmt, "ii", $hal, $row);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($kjg = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>" . htmlspecialchars($kjg['kd_kunjungan']) . "</td>
            <td>" . htmlspecialchars($kjg['tgl_kunjungan']) . "</td>
            <td>" . htmlspecialchars($kjg['no_pasien']) . "</td>
            <td>" . htmlspecialchars($kjg['kd_poli']) . "</td>
            <td>" . htmlspecialchars($kjg['jam_kunjungan']) . "</td>
            <td>
                <div class='btn-group'>
                    <a href='?menu=kunjungan_del&aksi=hapus&nmr=" . urlencode($kjg['kd_kunjungan']) . "' class='btn btn-xs btn-danger' title='Hapus Data Ini' onclick=\"return confirm('ANDA YAKIN AKAN MENGHAPUS DATA PENTING INI ... ?')\"><i class='icon-remove icon-white'></i></a>
                    <a href='?menu=kunjungan_edit&aksi=edit&nmr=" . urlencode($kjg['kd_kunjungan']) . "' class='btn btn-xs btn-info' title='Edit Data ini'><i class='icon-edit icon-white'></i></a>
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
    echo "<li class='page-item'><a class='page-link' href='?menu=kunjungan&hal=$offset'>$h</a></li>";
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
