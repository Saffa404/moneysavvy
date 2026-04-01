<?php
// 1. Panggil penjaga keamanan dan koneksi database
require_once 'includes/auth_check.php';
require_once '../includes/db_connect.php';

// 2. Periksa apakah parameter ID tersedia
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // 3. Buat dan jalankan query DELETE
    $sql = "DELETE FROM articles WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            // 4. Redirect ke halaman kelola berita dengan pesan sukses
            header("Location: kelola_berita.php?status=`--`_success");
            exit();
        } else {
            // Jika gagal eksekusi
            echo "Gagal menghapus artikel: " . $stmt->error;
        }

        $stmt->close();
    } else {
        // Jika gagal prepare
        echo "Query tidak dapat diproses.";
    }
} else {
    // Jika tidak ada ID
    echo "ID artikel tidak ditemukan.";
}

$conn->close();
?>