<?php
require_once 'config/database.php';
include 'includes/header.php';

// Ambil data tabel wisuda
try {
    $stmt = $db->query("SELECT * FROM mahasiswa ORDER BY id DESC");
    $list_data = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Gagal mengambil data: " . $e->getMessage();
}

?>



<!-- konten -->
 <div class="flex justify-between item-center">
    <div>
    <h1 class="text-2x1 font-bold">Data Mahasiswa</h1>
    <p class="text-sm">Kelola Data Mahasiswa</p>
    </div>
    <a href="#" class="bg-blue-600 text-white px-4 py-4">Tambah Data</a>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50 text-gray-600 text-sm">
            <tr>
                <th class="p-4">no</th>
                <th class="p-4">nim</th>
                <th class="p-4">nama</th>
                <th class="p-4">prodi</th>
                <th class="p-4">angkatan</th>
                <th class="p-4">email</th>
                <th class="p-4">status</th>
                <th class="p-4">aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm text-gray-700">
            <?php if (!empty($list_data)): ?>
                <?php $no = 1; foreach ($list_data as $row): ?>
                <tr class="border-t">
                    <td class="p-4"><?= $no++ ?></td>
                    <td class="p-4"><?= htmlspecialchars($row['nim']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($row['prodi_id']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($row['angkatan']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($row['email']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($row['status']) ?></td>
                    <td class="p-4">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="text-blue-600">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="text-red-600 ml-2">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="p-4 text-center">Belum ada data</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
include 'includes/footer.php'
?>

