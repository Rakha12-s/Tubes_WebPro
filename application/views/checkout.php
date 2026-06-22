<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pembayaran - Sumedang TransLive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-100 font-sans flex min-h-screen items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
        
        <div class="bg-blue-600 p-6 text-white text-center">
            <h2 class="text-2xl font-bold">Selesaikan Pembayaran 💳</h2>
            <p class="text-blue-100 mt-1 text-sm">Cek kembali detail perjalanan Anda sebelum membayar.</p>
        </div>

        <div class="p-8">
            <div class="bg-slate-50 border border-gray-200 rounded-xl p-5 mb-6">
                <h3 class="font-bold text-slate-800 mb-3 border-b border-gray-200 pb-2">Detail Rute Bus</h3>
                
                <div class="flex justify-between text-sm text-gray-600 mb-2">
                    <span>Rute:</span>
                    <span class="font-bold text-slate-800"><?php echo $rute->titik_asal; ?> ➔ <?php echo $rute->titik_tujuan; ?></span>
                </div>
                
                <div class="flex justify-between text-sm text-gray-600 mb-2">
                    <span>Waktu Keberangkatan:</span>
                    <span class="font-bold text-slate-800"><?php echo substr($rute->jam_berangkat, 0, 5); ?> - <?php echo substr($rute->jam_tiba, 0, 5); ?></span>
                </div>

                <div class="flex justify-between text-lg text-slate-800 mt-4 pt-4 border-t border-gray-200 items-center">
                    <span class="font-bold">Total Tagihan:</span>
                    <span class="font-bold text-2xl text-orange-500">Rp <?php echo number_format($rute->harga, 0, ',', '.'); ?></span>
                </div>
            </div>

            <form action="<?php echo site_url('tiket/proses_bayar'); ?>" method="POST">
                
                <input type="hidden" name="rute_id" value="<?php echo $rute->id; ?>">
                
                <h3 class="font-bold text-slate-800 mb-3">Pilih Metode Pembayaran</h3>
                
                <div class="space-y-3 mb-8">
                    <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition group">
                        <input type="radio" name="metode" value="QRIS" class="w-5 h-5 text-blue-600 accent-blue-600" required>
                        <i data-lucide="scan-line" class="w-5 h-5 ml-3 text-gray-400 group-hover:text-blue-600"></i>
                        <span class="ml-2 font-semibold text-slate-700">QRIS / E-Wallet (Gopay, Dana, OVO)</span>
                    </label>

                    <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition group">
                        <input type="radio" name="metode" value="Transfer Bank" class="w-5 h-5 text-blue-600 accent-blue-600">
                        <i data-lucide="landmark" class="w-5 h-5 ml-3 text-gray-400 group-hover:text-blue-600"></i>
                        <span class="ml-2 font-semibold text-slate-700">Transfer Bank / Virtual Account</span>
                    </label>
                </div>

                <div class="flex gap-4">
                    <a href="<?php echo site_url('rute'); ?>" class="w-1/3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 rounded-lg text-center transition flex items-center justify-center">Batal</a>
                    
                    <button type="submit" class="w-2/3 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition flex justify-center items-center gap-2 shadow-md hover:shadow-lg">
                        <i data-lucide="check-circle" class="w-5 h-5"></i> Bayar Sekarang
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>