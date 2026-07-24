<?php
session_start();
include 'config.php';

// Proteksi Halaman Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori  = $_POST['kategori'];
    $tanggal   = $_POST['tanggal'];
    $lokasi    = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $nama_file = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];

    if ($nama_file != "") {
        $nama_gambar_baru = time() . '_' . $nama_file;
        move_uploaded_file($tmp_name, 'uploads/' . $nama_gambar_baru);
    } else {
        $nama_gambar_baru = 'default.jpg';
    }

    $query_insert = "INSERT INTO kegiatan (judul, kategori, tanggal, lokasi, deskripsi, gambar) VALUES ('$judul', '$kategori', '$tanggal', '$lokasi', '$deskripsi', '$nama_gambar_baru')";
    if (mysqli_query($koneksi, $query_insert)) {
        header("Location: admin.php");
        exit;
    }
}

if (isset($_POST['update'])) {
    $id        = mysqli_real_escape_string($koneksi, $_POST['id']);
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori  = $_POST['kategori'];
    $tanggal   = $_POST['tanggal'];
    $lokasi    = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $nama_file = $_FILES['gambar_edit']['name'];
    $tmp_name  = $_FILES['gambar_edit']['tmp_name'];
    $gambar_sql = '';

    if ($nama_file != "") {
        $nama_gambar_baru = time() . '_' . $nama_file;
        move_uploaded_file($tmp_name, 'uploads/' . $nama_gambar_baru);
        $gambar_sql = ", gambar = '$nama_gambar_baru'";
    }

    $query_update = "UPDATE kegiatan SET judul = '$judul', kategori = '$kategori', tanggal = '$tanggal', lokasi = '$lokasi', deskripsi = '$deskripsi' $gambar_sql WHERE id = '$id'";
    if (mysqli_query($koneksi, $query_update)) {
        header("Location: admin.php");
        exit;
    }
}

$kegiatan = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Universitas Potensi Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #1d4ed8;
            --surface: #ffffff;
            --surface-2: #f8fafc;
            --text-primary: #0f172a;
            --text-muted: #64748b;
        }
        body {
            min-height: 100vh;
            background: #f1f5f9;
            color: var(--text-primary);
        }
        .navbar-admin {
            background: transparent;
            padding: 1rem 0 0;
        }
        .navbar-admin .navbar-inner {
            background: var(--surface);
            border-radius: 1.75rem;
            border: 1px solid rgba(148, 163, 184, 0.16);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
            padding: 1rem 1.5rem;
        }
        .sidebar {
            min-height: calc(100vh - 104px);
            background: var(--surface);
            border-radius: 1.5rem;
            padding: 1.5rem;
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.06);
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: var(--surface-2);
            border-radius: 1.25rem;
        }
        .sidebar-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(59, 130, 246, 0.12);
            color: var(--brand);
            font-size: 1.25rem;
        }
        .sidebar-title {
            margin-bottom: 0.25rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .sidebar-text {
            color: var(--text-muted);
            font-size: 0.94rem;
        }
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-primary);
            border-radius: 1rem;
            padding: 0.9rem 1rem;
            font-weight: 500;
            transition: all 0.17s ease;
            text-decoration: none;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(59, 130, 246, 0.12);
            color: var(--brand);
            text-decoration: none;
        }
        .sidebar-nav .nav-link.text-danger:hover {
            background: rgba(248, 113, 113, 0.12);
            color: #b91c1c;
        }
        .sidebar-nav .nav-link .bi {
            font-size: 1rem;
        }
        .footer-dashboard {
            background: #0f172a;
            color: #e2e8f0;
            padding: 1.25rem 0;
            border-radius: 1rem;
        }
        .footer-dashboard small {
            color: #94a3b8;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-admin">
  <div class="container-fluid navbar-inner">
    <a class="navbar-brand d-flex flex-column" href="admin.php">
      <span class="fw-semibold">Admin Panel</span>
      <small class="text-muted">Universitas Potensi Utama</small>
    </a>
    <div class="d-flex align-items-center gap-2">
      <span class="text-muted small">Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
      <a href="logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
    </div>
  </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-12 col-md-3 col-lg-2 sidebar p-4">
            <div class="sidebar-brand">
                <div class="sidebar-avatar"><i class="bi bi-person-circle"></i></div>
                <div>
                    <p class="sidebar-title mb-1">Administrator</p>
                    <p class="sidebar-text mb-0"><?= htmlspecialchars($_SESSION['username']); ?></p>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="admin.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="index.php" class="nav-link"><i class="bi bi-globe2"></i> Lihat Website</a>
                <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </aside>

        <main class="col-12 col-md-9 col-lg-10 py-4">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1">Kelola Kegiatan Kampus</h4>
                        <p class="text-muted mb-0">Gunakan panel ini untuk menambahkan, mengedit, atau menghapus kegiatan.</p>
                    </div>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Kegiatan</button>
                </div>

                <div class="card shadow-sm p-3 mb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Judul Kegiatan</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while($row = mysqli_fetch_assoc($kegiatan)): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><b><?= htmlspecialchars($row['judul']); ?></b></td>
                                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['kategori']); ?></span></td>
                                    <td><?= htmlspecialchars($row['tanggal']); ?></td>
                                    <td><?= htmlspecialchars($row['lokasi']); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?= $row['id']; ?>" data-judul="<?= htmlspecialchars($row['judul'], ENT_QUOTES); ?>" data-kategori="<?= htmlspecialchars($row['kategori'], ENT_QUOTES); ?>" data-tanggal="<?= htmlspecialchars($row['tanggal'], ENT_QUOTES); ?>" data-lokasi="<?= htmlspecialchars($row['lokasi'], ENT_QUOTES); ?>" data-deskripsi="<?= htmlspecialchars(str_replace(["\r", "\n"], [' ', ' '], $row['deskripsi']), ENT_QUOTES); ?>">Edit</button>
                                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Tambah Kegiatan -->
                <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="tambahModalLabel">Tambah Kegiatan Baru</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Judul Kegiatan</label>
                                        <input type="text" name="judul" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kategori</label>
                                        <select name="kategori" class="form-select" required>
                                            <option value="Seminar">Seminar</option>
                                            <option value="Workshop">Workshop</option>
                                            <option value="Lomba">Lomba</option>
                                            <option value="Pelatihan">Pelatihan</option>
                                        </select>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Tanggal Pelaksanaan</label>
                                            <input type="date" name="tanggal" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Lokasi/Ruangan</label>
                                            <input type="text" name="lokasi" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Gambar Banner Kegiatan</label>
                                        <input type="file" name="gambar" id="gambar-add" class="form-control" accept="image/*">
                                        <img id="preview-image" class="img-fluid rounded mt-3 d-none" style="max-height: 220px;" alt="Preview Gambar">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="submit" class="btn btn-primary btn-sm">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit Kegiatan -->
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Kegiatan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="id" id="edit-id">
                                    <div class="mb-3">
                                        <label class="form-label">Judul Kegiatan</label>
                                        <input type="text" name="judul" id="edit-judul" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kategori</label>
                                        <select name="kategori" id="edit-kategori" class="form-select" required>
                                            <option value="Seminar">Seminar</option>
                                            <option value="Workshop">Workshop</option>
                                            <option value="Lomba">Lomba</option>
                                            <option value="Pelatihan">Pelatihan</option>
                                        </select>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Tanggal Pelaksanaan</label>
                                            <input type="date" name="tanggal" id="edit-tanggal" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Lokasi/Ruangan</label>
                                            <input type="text" name="lokasi" id="edit-lokasi" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Gambar Baru (opsional)</label>
                                        <input type="file" name="gambar_edit" id="gambar-edit" class="form-control" accept="image/*">
                                        <img id="preview-image-edit" class="img-fluid rounded mt-3 d-none" style="max-height: 220px;" alt="Preview Gambar Edit">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" id="edit-deskripsi" class="form-control" rows="4" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <footer class="footer-dashboard text-center rounded-3 shadow-sm">
                    <div class="container">
                        <p class="mb-1">Dashboard Admin Universitas Potensi Utama</p>
                        <small>Hak akses admin untuk mengelola kegiatan kampus.</small>
                    </div>
                </footer>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const judul = button.getAttribute('data-judul');
        const kategori = button.getAttribute('data-kategori');
        const tanggal = button.getAttribute('data-tanggal');
        const lokasi = button.getAttribute('data-lokasi');
        const deskripsi = button.getAttribute('data-deskripsi');

        document.getElementById('edit-id').value = id;
        document.getElementById('edit-judul').value = judul;
        document.getElementById('edit-kategori').value = kategori;
        document.getElementById('edit-tanggal').value = tanggal;
        document.getElementById('edit-lokasi').value = lokasi;
        document.getElementById('edit-deskripsi').value = deskripsi;
        document.getElementById('preview-image-edit').classList.add('d-none');
        document.getElementById('preview-image-edit').src = '';
        document.getElementById('gambar-edit').value = '';
    });

    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '';
            preview.classList.add('d-none');
        }
    }

    document.getElementById('gambar-add').addEventListener('change', function () {
        previewImage(this, 'preview-image');
    });

    document.getElementById('gambar-edit').addEventListener('change', function () {
        previewImage(this, 'preview-image-edit');
    });
</script>
</body>
</html>
