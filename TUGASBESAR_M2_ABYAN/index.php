<?php
require 'koneksi.php';

$query = "SELECT * FROM drivers ORDER BY id DESC";
$result = $conn->query($query);
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Drivers Profile</title>
</head>
<body>
    <div class="container">
    <h2>Daftar Data Pengemudi</h2>

    <div style="text-align: right;">
        <a href="tambah.php" class="btn btn-add">Tambah Driver Baru +</a>
    </div>
 

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Driver</th>
                <th>Nomor SIM</th>
                <th>Kontak</th>
                <th>Tarif/hari</th>
                <th>Status Keaktifan</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                $no = 1;
                while($row = $result->fetch_assoc()) {
                    $status_class = ($row['status_aktif'] == 'Aktif') ? 'status-aktif' : 'status-nonaktif';
                    
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . ($row['nama']) . "</td>";
                    echo "<td>" . ($row['id_sim']) . "</td>";
                    echo "<td>" . ($row['kontak']) . "</td>"; 
                    echo "<td>" . ($row['tarif']) . "</td>";
                    echo "<td>  <span class='" . $status_class . "'>" . ($row['status_aktif']) . "</span></td>";
                    echo "<td>
                            <a href='edit.php?id=" . $row['id'] . "' class='btn btn-edit'>Edit</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data driver yang terdaftar.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>