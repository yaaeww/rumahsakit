<?php
include_once("../library/koneksi.php");

// Paging config
$row = 20;
$hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 0;

// Hitung total data
$pageSql = "SELECT COUNT(*) AS total FROM tindakan";
$result = $conn->query($pageSql);
$rowTotal = $result->fetch_assoc()['total'];
$max = ceil($rowTotal / $row);

// Proses Insert data
if (isset($_POST["tdk"])) {
    $stmt = $conn->prepare("INSERT INTO tindakan (nm_tindakan, ket) VALUES (?, ?)");
    $stmt->bind_param("ss", $_POST["nama"], $_POST["ket"]);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> Data berhasil ditambahkan ke database.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
        echo "<meta http-equiv='refresh' content='2; url=?menu=tindakan'>";
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal!</strong> Terjadi kesalahan saat menyimpan data: ' . htmlspecialchars($stmt->error) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
    $stmt->close();
}
?>

<!-- Tombol tambah data (modal bisa Anda buat terpisah) -->
<a href="#myModal" class="btn btn-primary mb-3" data-bs-toggle="modal">
    <i class="bi bi-plus-circle"></i> Tambah Tindakan
</a>

<div class="card">
  <div class="card-header">
    Daftar Tindakan
  </div>
  <div class="card-body table-responsive">
    <table class="table table-striped table-bordered table-hover">
      <thead>
        <tr>
          <th width="140">Kode Tindakan</th>
          <th>Nama Tindakan</th>
          <th>Keterangan Tindakan</th>
          <th width="90">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $tndSql = "SELECT * FROM tindakan ORDER BY kd_tindakan DESC LIMIT ?, ?";
        $stmt = $conn->prepare($tndSql);
        $stmt->bind_param("ii", $hal, $row);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($tindakan = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($tindakan['kd_tindakan']) . "</td>";
            echo "<td>" . htmlspecialchars($tindakan['nm_tindakan']) . "</td>";
            echo "<td>" . htmlspecialchars($tindakan['ket']) . "</td>";
            echo "<td>
                    <div class='btn-group' role='group'>
                        <a href='?menu=tindakan_del&aksi=hapus&nmr=" . urlencode($tindakan['kd_tindakan']) . "' class='btn btn-sm btn-danger' title='Hapus Data Ini' onclick=\"return confirm('ANDA YAKIN AKAN MENGHAPUS DATA PENTING INI ... ?')\">
                            <i class='bi bi-trash-fill'></i>
                        </a>
                        <a href='?menu=tindakan_edit&aksi=edit&nmr=" . urlencode($tindakan['kd_tindakan']) . "' class='btn btn-sm btn-info' title='Edit Data ini'>
                            <i class='bi bi-pencil-fill'></i>
                        </a>
                    </div>
                </td>";
            echo "</tr>";
        }
        $stmt->close();
        ?>
      </tbody>
    </table>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-end">
        <?php
        for ($h = 1; $h <= $max; $h++) {
            $list = $row * ($h - 1);
            $active = ($hal == $list) ? 'active' : '';
            echo "<li class='page-item $active'><a class='page-link' href='?menu=tindakan&hal=$list'>$h</a></li>";
        }
        ?>
      </ul>
    </nav>
  </div>
</div>
