<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Rute - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow">
        <h2 class="text-xl font-bold mb-6"><?php echo isset($rute) ? 'Edit Rute' : 'Tambah Rute'; ?></h2>
        
        <form action="<?php echo isset($rute) ? site_url('admin/update') : site_url('admin/simpan'); ?>" method="POST">
            <?php if(isset($rute)): ?>
                <input type="hidden" name="id" value="<?php echo $rute->id; ?>">
            <?php endif; ?>

            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="titik_asal" placeholder="Titik Asal" value="<?php echo isset($rute) ? $rute->titik_asal : ''; ?>" class="border p-2 rounded w-full" required>
                <input type="text" name="titik_tujuan" placeholder="Titik Tujuan" value="<?php echo isset($rute) ? $rute->titik_tujuan : ''; ?>" class="border p-2 rounded w-full" required>
                <input type="time" name="jam_berangkat" value="<?php echo isset($rute) ? $rute->jam_berangkat : ''; ?>" class="border p-2 rounded w-full" required>
                <input type="time" name="jam_tiba" value="<?php echo isset($rute) ? $rute->jam_tiba : ''; ?>" class="border p-2 rounded w-full" required>
                <input type="number" name="harga" placeholder="Harga" value="<?php echo isset($rute) ? $rute->harga : ''; ?>" class="border p-2 rounded w-full" required>
                <input type="number" name="kuota_kursi" placeholder="Kuota" value="<?php echo isset($rute) ? $rute->kuota_kursi : ''; ?>" class="border p-2 rounded w-full" required>
            </div>
            
            <div class="mt-6">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded">Simpan Data</button>
                <a href="<?php echo site_url('admin'); ?>" class="ml-4 text-gray-500">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>