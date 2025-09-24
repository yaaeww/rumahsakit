<!-- Sidebar -->
<div id="left" class="bg-light border-end">
    <ul id="menu" class="list-group list-group-flush">
        <li class="list-group-item active"><a href="index.php" class="text-decoration-none"><i class="fas fa-home me-2"></i>Dashboard</a></li>
        <li class="list-group-item"><a href="?menu=pasien" class="text-decoration-none"><i class="fas fa-user-injured me-2"></i>Pasien</a></li>
        <li class="list-group-item"><a href="?menu=laborat" class="text-decoration-none"><i class="fas fa-vials me-2"></i>Laboratorium</a></li>
        <li class="list-group-item"><a href="?menu=tindakan" class="text-decoration-none"><i class="fas fa-notes-medical me-2"></i>Tindakan</a></li>
        <li class="list-group-item"><a href="?menu=obat" class="text-decoration-none"><i class="fas fa-pills me-2"></i>Obat-obatan</a></li>
        <li class="list-group-item"><a href="?menu=kunjungan" class="text-decoration-none"><i class="fas fa-calendar-check me-2"></i>Kunjungan</a></li>
        <li class="list-group-item"><a href="?menu=dokter" class="text-decoration-none"><i class="fas fa-user-md me-2"></i>Dokter</a></li>
        <li class="list-group-item"><a href="?menu=poliklinik" class="text-decoration-none"><i class="fas fa-clinic-medical me-2"></i>Poliklinik</a></li>
        <li class="list-group-item"><a href="?menu=rekam" class="text-decoration-none"><i class="fas fa-file-medical-alt me-2"></i>Rekam Medis</a></li>
        <li class="list-group-item"><a href="?menu=user" class="text-decoration-none"><i class="fas fa-users-cog me-2"></i>Daftar User</a></li>
    </ul>
</div>

<!-- Content -->
<div id="content" class="p-4">
    <div class="inner">
        <div class="row mb-4">
            <div class="col-lg-12">
                <h1 class="display-6 fw-bold">SIRS Admin</h1>
            </div>
        </div>

        <hr />

        <div class="row">
            <div class="col-lg-12">
                <?php
if (isset($_GET["menu"])) {
include_once("load.php");
} else {
echo '
                    <div class="card">
                        <div class="card-header bg-primary text-white">Tentang Aplikasi</div>
                        <div class="card-body">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab">Home</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">Profil</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="messages-tab" data-bs-toggle="tab" data-bs-target="#messages" type="button" role="tab">Pesan</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="kontak-tab" data-bs-toggle="tab" data-bs-target="#kontak" type="button" role="tab">Kontak</button>
                                </li>
                            </ul>

                            <div class="tab-content p-3 border border-top-0">
                                <div class="tab-pane fade show active" id="home" role="tabpanel">
                                    <center><img src="../img/head.png" class="img-fluid" alt="Header SIRS"></center>
                                </div>
                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                    <table class="table">
                                        <tr><td>Nama Aplikasi</td><td>: Aplikasi Sistem Informasi Rumah Sakit</td></tr>
                                        <tr><td>Nama Pembuat</td><td>: Muhammad Ihya Ulumuddin</td></tr>
                                        <tr><td>Alamat</td><td>: Politeknik Negeri indramayu</td></tr>
                                        <tr><td>Blog</td><td>: <a href="http://mafulprayogaarnandi.blogspot.com/" target="_blank">mafulprayogaarnandi.blogspot.com</a></td></tr>
                                    </table>
                                </div>
                                <div class="tab-pane fade" id="messages" role="tabpanel">
                                    <p>Hai.. Assalamu\'alaikum WR.WB</p>
                                    <p>Selamat Datang di SIRS, aplikasi ini dibuat untuk memudahkan pengelolaan rumah sakit.</p>
                                    <p><strong>Jika Anda butuh bantuan atau ingin customize aplikasi ini, silahkan kontak saya melalui menu kontak. Saya siap membantu Anda.</strong></p>
                                    <p>Terimakasih. Wassalamu\'alaikum WR.WB</p>
                                </div>
                                <div class="tab-pane fade" id="kontak" role="tabpanel">
                                    <p>Silahkan beri kritik dan saran melalui:</p>
                                    <ul class="list-unstyled">
                                        <li><a href="http://facebook.com/ogis.katana/" target="_blank"><i class="fab fa-facebook me-2"></i>Maful Prayoga Arnandi</a></li>
                                        <li><a href="http://twitter.com/ogis_katana/" target="_blank"><i class="fab fa-twitter me-2"></i>@mafulprayoga</a></li>
                                        <li><i class="fab fa-whatsapp me-2"></i></li>
                                        <li><i class="fas fa-envelope me-2"></i>muhammadihya11289@gmail.com</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>';
}
?>
            </div>
        </div>
    </div>
</div>
