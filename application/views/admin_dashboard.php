<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Sumedang TransLive</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Panel Admin: Kelola Rute</h1>
            <div class="flex justify-end-safe gap-4">
                <a href="<?php echo site_url('admin/tambah'); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Rute</a>
                <a href="<?php echo site_url('auth/logout'); ?>" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">Logout</a>
            </div>
        </div>
        
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="p-3 border">Rute</th>
                    <th class="p-3 border">Jam</th>
                    <th class="p-3 border">Harga</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($jadwal as $r): ?>
                <tr>
                    <td class="p-3 border"><?php echo $r->titik_asal . ' -> ' . $r->titik_tujuan; ?></td>
                    <td class="p-3 border"><?php echo $r->jam_berangkat; ?></td>
                    <td class="p-3 border">Rp <?php echo number_format($r->harga); ?></td>
                    <td class="p-3 border">
                        <a href="<?php echo site_url('admin/edit/'.$r->id); ?>" class="text-blue-600 font-bold hover:underline">Edit</a> | 
                        <a href="<?php echo site_url('admin/hapus/'.$r->id); ?>" class="text-red-600 font-bold hover:underline" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>