<?php
include_once("../library/koneksi.php"); // Pastikan koneksi mysqli disimpan di $conn

// Paging
$row = 20;
$hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 0;

// Hitung total data pasien
$pageSql = "SELECT COUNT(*) AS total FROM pasien";
$pageQry = mysqli_query($conn, $pageSql) or die("error paging: " . mysqli_error($conn));
$data = mysqli_fetch_assoc($pageQry);
$jml = $data['total'];
$max = ceil($jml / $row);
?>

<a href="?menu=tambah_pasien" class="btn btn-primary btn-rect">
    <i class='icon icon-white icon-plus'></i> Tambah Pasien
</a>
<p>

<div class="panel panel-default">
    <div class="panel-heading">
        Daftar Pasien
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Nomor Pasien</th>
                        <th>Nama Pasien</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Nomor Telepone</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
<?php
$pasienSql = "SELECT * FROM pasien ORDER BY no_pasien DESC LIMIT $hal, $row";
$pasienQry = mysqli_query($conn, $pasienSql) or die("Query pasien salah : " . mysqli_error($conn));

$nomor = $hal + 1;
while ($pasien = mysqli_fetch_assoc($pasienQry)) {
    echo "<tr>
            <td>" . htmlspecialchars($nomor) . "</td>
            <td>" . htmlspecialchars($pasien['nm_pasien']) . "</td>
            <td>" . htmlspecialchars($pasien['j_kel']) . "</td>
            <td>" . htmlspecialchars($pasien['alamat']) . "</td>
            <td>" . htmlspecialchars($pasien['no_tlp']) . "</td>
            <td>
                <div class='btn-group'>
                    <a href='?menu=hapus_pasien&aksi=hapus&nmr=" . urlencode($pasien['no_pasien']) . "' class='btn btn-xs btn-danger tipsy-kiri-atas' title='Hapus Data Ini' onclick=\"return confirm('ANDA YAKIN AKAN MENGHAPUS DATA PENTING INI ... ?')\">
                        <i class='icon-remove icon-white'></i>
                    </a> 
                    <a href='?menu=edit_pasien&aksi=edit&nmr=" . urlencode($pasien['no_pasien']) . "' class='btn btn-xs btn-info tipsy-kiri-atas' title='Edit Data ini'> 
                        <i class='icon-edit icon-white'></i> 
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
                        <td colspan="6" align="right">
                            <ul class="pagination pagination-sm" style="margin:0;">
<?php
for ($h = 1; $h <= $max; $h++) {
    $list = $row * ($h - 1);
    echo "<li><a href='?menu=pasien&hal=$list'>$h</a></li>";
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
