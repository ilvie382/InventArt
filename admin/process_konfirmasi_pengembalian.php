<?php
include '../config/session.php';
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pengembalian_id = $_POST['pengembalian_id'];
    $action = $_POST['action'];
    $kondisi_alat = $_POST['kondisi_alat'];
    $denda = $_POST['denda'];
    $catatan_admin = $_POST['catatan_admin'];

    // Get peminjaman_id from pengembalian
    $sql_get_peminjaman = "SELECT peminjaman_id FROM pengembalian WHERE id = ?";
    $stmt = $conn->prepare($sql_get_peminjaman);
    $stmt->bind_param("i", $pengembalian_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $peminjaman_id = $row['peminjaman_id'];

    if ($action === 'approve') {
        // Update pengembalian table
        $sql_update_pengembalian = "UPDATE pengembalian SET kondisi = ?, denda = ?, catatan_admin = ?, status = 'Disetujui' WHERE id = ?";
        $stmt = $conn->prepare($sql_update_pengembalian);
        $stmt->bind_param("sisi", $kondisi_alat, $denda, $catatan_admin, $pengembalian_id);
        $stmt->execute();

        // Update peminjaman status to 'Dipinjam' or appropriate status, not 'Dikembalikan'
        // Assuming after return approval, peminjaman status should remain 'Dipinjam' or be set to something else if needed
        // For now, we can leave it as is or set to 'Dipinjam' if it was 'Dikembalikan'
        // But since we're removing 'Dikembalikan' from peminjaman, perhaps no update needed here
        // $sql_update_peminjaman = "UPDATE peminjaman SET status = 'Dipinjam' WHERE id = ?";
        // $stmt = $conn->prepare($sql_update_peminjaman);
        // $stmt->bind_param("i", $peminjaman_id);
        // $stmt->execute();

        // Update alat stock
        $sql_get_jumlah = "SELECT jumlah FROM peminjaman WHERE id = ?";
        $stmt = $conn->prepare($sql_get_jumlah);
        $stmt->bind_param("i", $peminjaman_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $jumlah = $row['jumlah'];

        $sql_update_alat = "UPDATE alat SET stok = stok + ? WHERE id = (SELECT alat_id FROM peminjaman WHERE id = ?)";
        $stmt = $conn->prepare($sql_update_alat);
        $stmt->bind_param("ii", $jumlah, $peminjaman_id);
        $stmt->execute();

        // Check if there are still active loans for this alat
        $sql_check_active = "SELECT COUNT(*) as active_loans FROM peminjaman WHERE alat_id = (SELECT alat_id FROM peminjaman WHERE id = ?) AND status IN ('Disetujui', 'Dipinjam')";
        $stmt_check = $conn->prepare($sql_check_active);
        $stmt_check->bind_param("i", $peminjaman_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $row_check = $result_check->fetch_assoc();
        $active_loans = $row_check['active_loans'];

        // Update status based on active loans
        if ($active_loans > 0) {
            $new_status = 'Dipinjam';
        } else {
            $new_status = 'Tersedia';
        }
        $sql_update_status = "UPDATE alat SET status = ? WHERE id = (SELECT alat_id FROM peminjaman WHERE id = ?)";
        $stmt_status = $conn->prepare($sql_update_status);
        $stmt_status->bind_param("si", $new_status, $peminjaman_id);
        $stmt_status->execute();

        $message = "Pengembalian berhasil dikonfirmasi!";
    } elseif ($action === 'reject') {
        // Update pengembalian status to 'Ditolak'
        $sql_update_pengembalian = "UPDATE pengembalian SET kondisi = ?, denda = ?, catatan_admin = ?, status = 'Ditolak' WHERE id = ?";
        $stmt = $conn->prepare($sql_update_pengembalian);
        $stmt->bind_param("sisi", $kondisi_alat, $denda, $catatan_admin, $pengembalian_id);
        $stmt->execute();

        // Update peminjaman status
        $sql_update_peminjaman = "UPDATE peminjaman SET status = 'Pengembalian Ditolak' WHERE id = ?";
        $stmt = $conn->prepare($sql_update_peminjaman);
        $stmt->bind_param("i", $peminjaman_id);
        $stmt->execute();

        $message = "Pengembalian ditolak!";
    }

    // Redirect back with message
    header("Location: pengembalian.php?message=" . urlencode($message));
    exit();
}
?>
