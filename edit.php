<h1>Edit Buku Tamu</h1>
<?php
    require 'koneksi.php';

    // Pastikan id dikirim lewat URL
    if (!isset($_GET['id'])) {
        echo "ID tidak ditemukan!";
        exit;
    }

    $id = $_GET['id'];
    $sql = "SELECT * FROM tamuu WHERE id = $id";
    $result = $koneksi->query($sql);

    // Jika ID tidak ditemukan di database
    if ($result->num_rows == 0) {
        echo "Data tidak ditemukan!";
        exit;
    }

    $data = $result->fetch_assoc();
?>
    <form action="aksi.php" method="post">

        <!-- Kirim ID secara hidden -->
        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" 
            value="<?= $data['nama'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" 
            value="<?= $data['email'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Komentar</label>
            <textarea class="form-control" name="komentar" rows="4"><?= $data['komentar'] ?></textarea>
        </div>

        <button href="index.php" type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>

    </form>