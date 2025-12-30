<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kursus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php include 'koneksi.php'; ?>
    
    <h2>Tambah Kursus Baru</h2>
    
    <div class="nav-links">
        <a href="index.php">Data Pendaftaran</a>
        <a href="tambah_pendaftaran.php">Daftar Kursus (Relasi)</a>
        <a href="tambah_siswa.php">Siswa Baru</a>
        <a href="tambah_kursus.php" class="active">Kursus Baru</a>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Nama Kursus:</label>
            <input type="text" name="nama_kursus" placeholder="Contoh: Web Development" required>
        </div>
        <div class="form-group">
            <label>Durasi (Jam):</label>
            <input type="number" name="durasi" placeholder="Total Jam Kursus" required>
        </div>
        <button type="submit" name="add_kursus">Simpan Kursus</button>
    </form>

    <?php
    if(isset($_POST['add_kursus'])){
        $nama = $_POST['nama_kursus'];
        $durasi = $_POST['durasi'];
        
        $query = "INSERT INTO kursus (nama_kursus, durasi) VALUES ('$nama', '$durasi')";
        
        if(mysqli_query($conn, $query)){
           echo "<script>alert('Kursus berhasil ditambahkan!'); window.location.href='tambah_pendaftaran.php';</script>";
        } else {
            echo "<p style='color:red; text-align:center;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</div>

</body>
</html>
