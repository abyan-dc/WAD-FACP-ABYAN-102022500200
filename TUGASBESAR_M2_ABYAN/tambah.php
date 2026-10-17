<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $id_sim = $_POST['nomor_sim'];
    $kontak = $_POST['kontak'];
    $tarif = $_POST['tarif_hari']; 
    $status_aktif = $_POST['status_aktif'];

    $query = "INSERT INTO drivers (nama, id_sim, kontak, tarif, status_aktif) 
              VALUES ('$nama', '$id_sim', '$kontak', '$tarif', '$status_aktif')";

    if ($conn->query($query) === TRUE) {
        echo "<script>
                alert('Data driver berhasil ditambahkan');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styleTambah.css">
    <title>Tambah Data Driver</title>
</head>
<body>

<div class="container">
    <h2>Tambah Driver Baru</h2>
    
    <form action="" method="POST">
        <div class="form-group">
            <label for="nama">Nama Driver</label>
            <input type="text" name="nama" id="nama" required>
        </div>
        
        <div class="form-group">
            <label for="nomor_sim">Nomor SIM</label>
            <input type="text" name="nomor_sim" id="nomor_sim" required>
        </div>
        
        <div class="form-group">
            <label for="kontak">Kontak (No. HP)</label>
            <input type="text" name="kontak" id="kontak" required>
        </div>

        <div class="form-group">
            <label for="tarif_hari">Tarif per Hari (Rp)</label>
            <input type="number" name="tarif_hari" id="tarif_hari" required>
        </div>
        
        <div class="form-group">
            <label for="status_aktif">Status Keaktifan</label>
            <select name="status_aktif" id="status_aktif">
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>
        </div>
        
        <button type="submit" name="submit" class="btn-submit">Simpan Data Driver</button>
        <a href="index.php" class="btn-back">Kembali ke Data Driver</a>
    </form>
</div>

</body>
</html>