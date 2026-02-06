<?php
require 'config/database.php';

$conn->query("UPDATE pengembalian SET status = 'Menunggu Verifikasi Admin' WHERE status = ''");
echo "Updated pengembalian statuses.";

$conn->close();
?>
