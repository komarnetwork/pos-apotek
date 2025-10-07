<?php
require_once 'config/config.php';
requireRole(['admin', 'gudang']);

require_once 'models/Pasien.php';

$database = new Database();
$db = $database->getConnection();

$pasien = new Pasien($db);

$message = '';
$message_type = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $pasien->nomor_medrec = sanitizeInput($_POST['nomor_medrec']);
                $pasien->nama_pasien = sanitizeInput($_POST['nama_pasien']);
                $jenis_kelamin = sanitizeInput($_POST['jenis_kelamin']);
                $allowed_gender = ['Laki-Laki', 'Perempuan'];
                if (!in_array($jenis_kelamin, $allowed_gender)) {
                    $message = 'Jenis kelamin harus "Laki-Laki" atau "Perempuan".';
                    $message_type = 'error';
                    break;
                }
                $pasien->jenis_kelamin = $jenis_kelamin;
                $pasien->nomor_hp = sanitizeInput($_POST['nomor_hp']);
                $pasien->tanggal_lahir = sanitizeInput($_POST['tanggal_lahir']);
                $pasien->alamat = sanitizeInput($_POST['alamat']);

                if ($pasien->create()) {
                    $message = 'Data pasien berhasil ditambahkan!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menambahkan data pasien!';
                    $message_type = 'error';
                }
                break;

            case 'update':
                $pasien->id = sanitizeInput($_POST['id']);
                $pasien->nomor_medrec = sanitizeInput($_POST['nomor_medrec']);
                $pasien->nama_pasien = sanitizeInput($_POST['nama_pasien']);
                $pasien->jenis_kelamin = sanitizeInput($_POST['jenis_kelamin']);
                $pasien->nomor_hp = sanitizeInput($_POST['nomor_hp']);
                $pasien->tanggal_lahir = sanitizeInput($_POST['tanggal_lahir']);
                $pasien->alamat = sanitizeInput($_POST['alamat']);

                if ($pasien->update()) {
                    $message = 'Data pasien berhasil diperbarui!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal memperbarui data pasien!';
                    $message_type = 'error';
                }
                break;

            case 'delete':
                $pasien->id = sanitizeInput($_POST['id']);
                if ($pasien->delete()) {
                    $message = 'Data pasien berhasil dihapus!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menghapus data pasien!';
                    $message_type = 'error';
                }
                break;
        }
    }
}

// Get all pasien
$stmt = $pasien->readAll();

// Prevent form resubmission on reload
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $message_type === 'success') {
        echo '<script>if(window.history.replaceState){window.history.replaceState(null,null,window.location.href);}</script>';
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2><?php echo APP_NAME; ?></h2>
            </div>
            
            <ul class="sidebar-nav">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i>📊</i> Dashboard
                    </a>
                </li>
                
                <?php if ($_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === 'kasir'): ?>
                <li class="nav-item">
                    <a href="penjualan.php" class="nav-link">
                        <i>🛒</i> Penjualan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporan_penjualan.php" class="nav-link">
                        <i>📈</i> Laporan Penjualan
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if ($_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === 'gudang'): ?>
                <li class="nav-item">
                    <a href="obat.php" class="nav-link">
                        <i>💊</i> Data Obat
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pasien.php" class="nav-link active">
                        <i><img src="assets/icon-document.png" alt="Data Pasien" width="20px"></i> Data Pasien
                    </a>
                </li>
                <li class="nav-item">
                    <a href="dokter.php" class="nav-link">
                        <i><img src="assets/icon-doctor.png" alt="Data Pasien" width="20px"></i> Data Dokter
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pembelian.php" class="nav-link">
                        <i>📦</i> Pembelian
                    </a>
                </li>
                <li class="nav-item">
                    <a href="stok.php" class="nav-link">
                        <i>📋</i> Manajemen Stok
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                <li class="nav-item">
                    <a href="kategori.php" class="nav-link">
                        <i>🏷️</i> Kategori pasien
                    </a>
                </li>
                <li class="nav-item">
                    <a href="supplier.php" class="nav-link">
                        <i>🏢</i> Supplier
                    </a>
                </li>
                <li class="nav-item">
                    <a href="users.php" class="nav-link">
                        <i>👥</i> Manajemen User
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i>🚪</i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <header class="top-nav">
                <h1>Data pasien</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo $_SESSION['nama_lengkap']; ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['user_role']); ?></div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Add Pasien Form -->
                <div class="form-container">
                    <h2>Tambah Pasien Baru</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nomor_medrec">Nomor Medrec</label>
                                <input type="text" id="nomor_medrec" name="nomor_medrec" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_pasien">Nama Pasien</label>
                                <input type="text" id="nama_pasien" name="nama_pasien" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="nomor_hp">Nomor HP</label>
                                <input type="number" id="nomor_hp" name="nomor_hp" required min="0">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah Pasien</button>
                    </form>
                </div>

                <!-- Data Pasien Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar Pasien</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nomor Medrec</th>
                                <th>Nama pasien</th>
                                <th>Jenis Kelamin</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['nomor_medrec']; ?></td>
                                <td><?php echo $row['nama_pasien']; ?></td>
                                <td><?php echo $row['jenis_kelamin']; ?></td>
                                <td><?php echo $row['alamat']; ?></td>
                                <td><?php echo $row['nomor_hp']; ?></td>
                                <td><?php echo $row['tanggal_lahir']; ?></td>
                                <td>
                                    <button onclick="editpasien(<?php echo htmlspecialchars(json_encode($row)); ?>)" 
                                            class="btn btn-warning btn-sm">Edit</button>
                                    <button onclick="deletepasien(<?php echo $row['id']; ?>)" 
                                            class="btn btn-danger btn-sm">Hapus</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 600px; max-height: 90%; overflow-y: auto;">
            <h2>Edit pasien</h2>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_nomor_medrec">Nomor Medrec</label>
                        <input type="text" id="edit_nomor_medrec" name="nomor_medrec" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_nama_pasien">Nama Pasien</label>
                        <input type="text" id="edit_nama_pasien" name="nama_pasien" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_jenis_kelamin">Jenis Kelamin</label>
                        <input type="text" id="edit_jenis_kelamin" name="jenis_kelamin" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_nomor_hp">No HP</label>
                        <input type="text" id="edit_nomor_hp" name="nomor_hp" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_tanggal_lahir">Tanggal Expired</label>
                        <input type="date" id="edit_tanggal_lahir" name="tanggal_lahir">
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_alamat">alamat</label>
                    <textarea id="edit_alamat" name="alamat" rows="3"></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editpasien(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nomor_medrec').value = data.nomor_medrec;
            document.getElementById('edit_nama_pasien').value = data.nama_pasien;
            document.getElementById('edit_jenis_kelamin').value = data.jenis_kelamin;
            document.getElementById('edit_nomor_hp').value = data.nomor_hp;
            document.getElementById('edit_tanggal_lahir').value = data.tanggal_lahir;
            document.getElementById('edit_alamat').value = data.alamat;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deletepasien(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data pasien ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal when clicking outside
        document.getElementById('editModal').onclick = function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>
