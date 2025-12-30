<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php
    include 'koneksi.php';
    $siswa = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama_siswa ASC");
    $kursus = mysqli_query($conn, "SELECT * FROM kursus ORDER BY nama_kursus ASC");
    ?>

    <h2>Daftarkan Siswa ke Kursus</h2>
    
    <div class="nav-links">
        <a href="index.php">Data Pendaftaran</a>
        <a href="tambah_pendaftaran.php" class="active">Daftar Kursus (Relasi)</a>
        <a href="tambah_siswa.php">Siswa Baru</a>
        <a href="tambah_kursus.php">Kursus Baru</a>
    </div>

    <form action="" method="POST">
        <div class="form-group">
            <label>Pilih Siswa:</label>
            <select name="siswa_id" required>
                <option value="">-- Pilih Siswa --</option>
                <?php while($s = mysqli_fetch_assoc($siswa)) : ?>
                    <option value="<?= $s['id'] ?>"><?= $s['nama_siswa'] ?> (NIM: <?= $s['nim'] ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Pilih Kursus:</label>
            <select name="kursus_id" required>
                <option value="">-- Pilih Kursus --</option>
                <?php while($k = mysqli_fetch_assoc($kursus)) : ?>
                    <option value="<?= $k['id'] ?>"><?= $k['nama_kursus'] ?> (<?= $k['durasi'] ?> Jam)</option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <button type="submit" name="daftar">Daftarkan Sekarang</button>
    </form>

    <?php
    if(isset($_POST['daftar'])){
        $s_id = $_POST['siswa_id'];
        $k_id = $_POST['kursus_id'];
        $tanggal_daftar = date('Y-m-d'); // Otomatis tanggal hari ini
        
        // Cek apakah sudah pernah daftar
        $check = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE siswa_id='$s_id' AND kursus_id='$k_id'");
        
        if(mysqli_num_rows($check) > 0){
             echo "<script>alert('Siswa ini sudah terdaftar di kursus tersebut!');</script>";
        } else {
            $query = "INSERT INTO pendaftaran (siswa_id, kursus_id, tanggal_daftar) VALUES ('$s_id', '$k_id', '$tanggal_daftar')";
            
            if(mysqli_query($conn, $query)){
                echo "<script>alert('Pendaftaran Berhasil!'); window.location.href='index.php';</script>";
            } else {
                echo "<p style='color:red; text-align:center;'>Error: " . mysqli_error($conn) . "</p>";
            }
        }
    }
    ?>
</div>

</body>
</html>
