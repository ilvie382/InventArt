<?php
require 'config/database.php';

echo "Checking peminjaman table:\n";
$result = $conn->query("SELECT status, COUNT(*) as count FROM peminjaman GROUP BY status");
while ($row = $result->fetch_assoc()) {
    echo "Status: {$row['status']} - Count: {$row['count']}\n";
}

echo "\nChecking pengembalian table:\n";
$result = $conn->query("SELECT status, COUNT(*) as count FROM pengembalian GROUP BY status");
while ($row = $result->fetch_assoc()) {
    echo "Status: {$row['status']} - Count: {$row['count']}\n";
}

$conn->close();
?>
