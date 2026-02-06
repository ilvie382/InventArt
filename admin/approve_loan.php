<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loanId = $_POST['loan_id'];

    // Update status to 'Disetujui'
    $sql = "UPDATE peminjaman SET status = 'Disetujui' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $loanId);

    if ($stmt->execute()) {
        // Get alat_id and jumlah from the loan
        $sql_get = "SELECT alat_id, COUNT(*) as jumlah FROM peminjaman WHERE id = ? GROUP BY alat_id";
        $stmt_get = $conn->prepare($sql_get);
        $stmt_get->bind_param("i", $loanId);
        $stmt_get->execute();
        $result = $stmt_get->get_result();
        $row = $result->fetch_assoc();

        $alatId = $row['alat_id'];
        $jumlah = $row['jumlah'];

        // Decrease stok in alat table
        $sql_update_stok = "UPDATE alat SET stok = stok - ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update_stok);
        $stmt_update->bind_param("ii", $jumlah, $alatId);
        $stmt_update->execute();

        // Update status to 'Dipinjam'
        $sql_update_status = "UPDATE alat SET status = 'Dipinjam' WHERE id = ?";
        $stmt_status = $conn->prepare($sql_update_status);
        $stmt_status->bind_param("i", $alatId);
        $stmt_status->execute();

        echo json_encode(['status' => 'success', 'message' => 'Peminjaman berhasil disetujui!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error updating loan status']);
    }

    $stmt->close();
    $conn->close();
}
?>
