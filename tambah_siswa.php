<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php include 'koneksi.php'; ?>
    
    <h2>Tambah Siswa Baru</h2>
    
    <div class="nav-links">
        <a href="index.php">Data Pendaftaran</a>
        <a href="tambah_pendaftaran.php">Daftar Kursus (Relasi)</a>
        <a href="tambah_siswa.php" class="active">Siswa Baru</a>
        <a href="tambah_kursus.php">Kursus Baru</a>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Nama Siswa:</label>
            <input type="text" name="nama_siswa" placeholder="Masukkan Nama Lengkap" required>
        </div>
        <div class="form-group">
            <label>NIM:</label>
            <input type="text" name="nim" placeholder="Masukkan Nomor Induk Mahasiswa" required>
        </div>
        <button type="submit" name="add_siswa">Simpan Siswa</button>
    </form>

    <?php
    if(isset($_POST['add_siswa'])){
        $nama = $_POST['nama_siswa'];
        $nim = $_POST['nim'];
        
        $query = "INSERT INTO siswa (nama_siswa, nim) VALUES ('$nama', '$nim')";
        
        if(mysqli_query($conn, $query)){
            echo "<script>alert('Siswa berhasil ditambahkan!'); window.location.href='tambah_kursus.php';</script>";
        } else {
            echo "<p style='color:red; text-align:center;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</div>

</body>
</html>
