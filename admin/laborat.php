<?php
include_once("../library/koneksi.php");

// Asumsikan $conn adalah variabel koneksi dari koneksi.php
// Jika tidak, ganti $conn sesuai nama variabel koneksi di file koneksi.php

$row = 20;
$hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 0;
if ($hal < 0) $hal = 0;

$pageSql = "SELECT * FROM laboratorium";
$pageQry = mysqli_query($conn, $pageSql) or die("Error paging: " . mysqli_error($conn));
$jml = mysqli_num_rows($pageQry);
$max = ceil($jml / $row);
?>
<a href="?menu=laborat_add" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Laboratorium
</a>

<div class="card">
    <div class="card-header bg-primary text-white">
        Laboratorium
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th width="160">Kode Laboratorium</th>
                        <th width="150">No Rekam Medis</th>
                        <th>Hasil Lab</th>
                        <th>Keterangan</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $labSql = "SELECT * FROM laboratorium ORDER BY kd_lab DESC LIMIT $hal, $row";
                    $labQry = mysqli_query($conn, $labSql) or die("Query laboratorium salah: " . mysqli_error($conn));
                    $nomor = $hal + 1; // nomor mulai sesuai offset halaman
                    while ($lab = mysqli_fetch_assoc($labQry)) {
                    ?>
                        <tr>
                            <td><?php echo $nomor++; ?></td>
                            <td><?php echo htmlspecialchars($lab['kd_lab']); ?></td>
                            <td><?php echo htmlspecialchars($lab['no_rm']); ?></td>
                            <td><?php echo htmlspecialchars($lab['hasil_lab']); ?></td>
                            <td><?php echo htmlspecialchars($lab['ket']); ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="?menu=laborat_edit&aksi=edit&nmr=<?php echo urlencode($lab['kd_lab']); ?>" class="btn btn-sm btn-info" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?menu=laborat_del&aksi=hapus&nmr=<?php echo urlencode($lab['kd_lab']); ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6">
                            <nav>
                                <ul class="pagination justify-content-end">
                                    <?php
                                    for ($h = 1; $h <= $max; $h++) {
                                        $list = $row * ($h - 1);
                                        $active = ($hal == $list) ? 'active' : '';
                                        echo "<li class='page-item $active'><a class='page-link' href='?menu=laborat&hal=$list'>$h</a></li>";
                                    }
                                    ?>
                                </ul>
                            </nav>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
