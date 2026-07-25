<aside class="side-panel" id="sidebar">
    <a class="side-brand" href="<?= url(role_home($user['role'])) ?>"><span class="logo-orbit">O</span><span><strong>ORBITA</strong><small>Academic Workspace</small></span></a>
    <nav class="side-nav">
        <?php if ($user['role'] === 'admin'): ?>
            <a href="<?= url('admin/dashboard.php') ?>"><span class="nav-icon">⌂</span><span>Dashboard</span></a>
            <a href="<?= url('admin/tahun_akademik.php') ?>"><span class="nav-icon">◷</span><span>Periode</span></a>
            <a href="<?= url('admin/mata_kuliah.php') ?>"><span class="nav-icon">◇</span><span>Mata Kuliah</span></a>
            <a href="<?= url('admin/mahasiswa.php') ?>"><span class="nav-icon">M</span><span>Mahasiswa</span></a>
            <a href="<?= url('admin/dosen.php') ?>"><span class="nav-icon">D</span><span>Dosen</span></a>
            <a href="<?= url('admin/pengampu.php') ?>"><span class="nav-icon">K</span><span>Pengampu</span></a>
        <?php elseif ($user['role'] === 'dosen'): ?>
            <a href="<?= url('dosen/dashboard.php') ?>"><span class="nav-icon">⌂</span><span>Dashboard</span></a>
            <a href="<?= url('dosen/nilai.php') ?>"><span class="nav-icon">N</span><span>Input Nilai</span></a>
        <?php else: ?>
            <a href="<?= url('mahasiswa/dashboard.php') ?>"><span class="nav-icon">⌂</span><span>Dashboard</span></a>
            <a href="<?= url('mahasiswa/krs.php') ?>"><span class="nav-icon">R</span><span>Isi KRS</span></a>
            <a href="<?= url('mahasiswa/khs.php') ?>"><span class="nav-icon">H</span><span>KHS & IPK</span></a>
            <a href="<?= url('mahasiswa/profil.php') ?>"><span class="nav-icon">P</span><span>Profil</span></a>
        <?php endif; ?>
    </nav>
    <a class="signout-link" href="<?= url('logout.php') ?>"><span>Keluar</span><b>↗</b></a>
</aside>