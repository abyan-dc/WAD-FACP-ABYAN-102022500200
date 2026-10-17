<?php
require 'koneksi.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $query = "DELETE FROM drivers WHERE id = '$id'";

    if ($conn->query($query) === TRUE) {
    echo "<script>
            alert('Data driver berhasil dihapus');
            window.location.href = 'index.php';
            </script>";
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}