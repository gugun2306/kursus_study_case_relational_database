<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftaran Kursus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php
    include 'koneksi.php';

    $sql = "SELECT pendaftaran.id, 
                   siswa.nama_siswa, 
                   siswa.nim, 
                   kursus.nama_kursus, 
                   kursus.durasi, 
                   pendaftaran.tanggal_daftar
            FROM pendaftaran
            JOIN siswa ON pendaftaran.siswa_id = siswa.id
            JOIN kursus ON pendaftaran.kursus_id = kursus.id
            ORDER BY pendaftaran.id DESC";
            
    $result = mysqli_query($conn, $sql);
    ?>

    <h2>Data Pendaftaran Kursus</h2>

    <div class="nav-links">
        <a href="index.php" class="active">Data Pendaftaran</a>
        <a href="tambah_pendaftaran.php">Daftar Kursus (Relasi)</a>
        <a href="tambah_siswa.php">Siswa Baru</a>
        <a href="tambah_kursus.php">Kursus Baru</a>
    </div>

    <div class="table-responsive">
        <table border="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>NIM</th>
                    <th>Nama Kursus</th>
                    <th>Durasi</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($result)): 
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
                    <td><?= htmlspecialchars($row['nim']); ?></td>
                    <td><?= htmlspecialchars($row['nama_kursus']); ?></td>
                    <td><?= $row['durasi']; ?> Jam</td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal_daftar'])); ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
