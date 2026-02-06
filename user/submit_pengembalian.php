<?php
include '../config/session.php';
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $peminjaman_id = $_POST['peminjaman_id'];
    $tanggal_pengembalian = $_POST['tanggal_pengembalian'];
    $catatan = $_POST['catatan'] ?? '';
    $pernyataan = isset($_POST['pernyataan']) ? 1 : 0;

    // Handle file upload
    $foto_bukti = '';
    if (isset($_FILES['foto_bukti']) && $_FILES['foto_bukti']['error'] == 0) {
        $upload_dir = '../uploads/returns/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $file_name = time() . '_' . basename($_FILES['foto_bukti']['name']);
        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['foto_bukti']['tmp_name'], $target_file)) {
            $foto_bukti = $file_name;
        } else {
            echo "<script>alert('Error uploading file.'); window.location.href='pengembalian.php';</script>";
            exit;
        }
    }

    // Validate inputs
    if (empty($peminjaman_id) || empty($tanggal_pengembalian) || empty($foto_bukti) || !$pernyataan) {
        echo "<script>alert('Harap lengkapi semua field yang diperlukan.'); window.location.href='pengembalian.php';</script>";
        exit;
    }

    // Check if return already exists
    $check_sql = "SELECT id FROM pengembalian WHERE peminjaman_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $peminjaman_id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        echo "<script>alert('Pengembalian sudah diajukan untuk peminjaman ini.'); window.location.href='pengembalian.php';</script>";
        exit;
    }

    // Insert into pengembalian table
    $insert_sql = "INSERT INTO pengembalian (peminjaman_id, tanggal_pengembalian, kondisi, catatan, foto_bukti, status, created_at) VALUES (?, ?, 'Baik', ?, ?, 'Menunggu Verifikasi Admin', NOW())";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("isss", $peminjaman_id, $tanggal_pengembalian, $catatan, $foto_bukti);

    if ($insert_stmt->execute()) {
        echo "<script>alert('Pengajuan pengembalian berhasil dikirim.'); window.location.href='pengembalian.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat mengajukan pengembalian.'); window.location.href='pengembalian.php';</script>";
    }
} else {
    header('Location: pengembalian.php');
    exit;
}
?>
