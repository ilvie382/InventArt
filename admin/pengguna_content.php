<?php
require '../config/database.php';

// Query untuk mendapatkan data pengguna
$sql_users = "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC";
$result_users = $conn->query($sql_users);
?>

<div class="dashboard-header">
    <h1>Manajemen User</h1>
    <p>Tambah, ubah, hapus user dan atur role</p>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama User</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_users->num_rows > 0): ?>
                <?php while ($user = $result_users->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td>Aktif</td>
                    <td>
                        <button class="aksi-btn">Edit</button>
                        <button class="aksi-btn">Hapus</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Tidak ada data pengguna.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
