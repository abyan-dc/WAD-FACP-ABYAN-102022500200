<?php
require 'koneksi.php';

$id = $_GET['id'];

$query_tampil = "SELECT * FROM drivers WHERE id = $id";
$result = $conn->query($query_tampil);
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $id_sim = $_POST['id_sim'];
    $kontak = $_POST['kontak'];
    $tarif = $_POST['tarif'];
    $status_aktif = $_POST['status_aktif'];

    $query_update = "UPDATE drivers SET 
                        nama = '$nama', 
                        id_sim = '$id_sim', 
                        kontak = '$kontak', 
                        tarif = '$tarif', 
                        status_aktif = '$status_aktif' 
                     WHERE id = $id";

    if ($conn->query($query_update) === TRUE) {
        echo "<script>
                alert('Data driver berhasil diperbarui');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Driver</title>
    <link rel="stylesheet" href="styleEdit.css">
</head>
<body>

<div class="container">
    <h2>Edit Data Driver</h2>
    
    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Driver</label>
            <input type="text" name="nama" value="<?php echo ($row['nama']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Nomor SIM</label>
            <input type="text" name="id_sim" value="<?php echo ($row['id_sim']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Kontak (No. HP)</label>
            <input type="text" name="kontak" value="<?php echo ($row['kontak']); ?>" required>
        </div>

        <div class="form-group">
            <label>Tarif per Hari (Rp)</label>
            <input type="number" name="tarif" value="<?php echo ($row['tarif']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Status Keaktifan</label>
            <select name="status_aktif">
                <option value="Aktif" <?php if($row['status_aktif'] == 'Aktif') echo 'selected'; ?>>Aktif</option>
                <option value="Tidak Aktif" <?php if($row['status_aktif'] == 'Tidak Aktif') echo 'selected'; ?>>Tidak Aktif</option>
            </select>
        </div>
        
        <div class="button-group">
            <button type="submit" name="update" class="btn-update">Update Data</button>
            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete-large" onclick="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus data driver ini secara permanen?')">Hapus Driver</a>
        </div>
        <a href="index.php" class="btn-back">Kembali ke Data Driver</a>
    </form>
</div>

</body>
</html>
