<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rute & Jadwal - Sumedang TransLive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 font-sans flex min-h-screen">

    <aside class="w-64 bg-white border-r border-gray-200 fixed h-full flex flex-col z-10">
        <div class="p-6 flex items-center gap-2 font-bold text-lg text-slate-800 border-b border-gray-100">
            <div class="bg-blue-600 text-white p-1.5 rounded-lg"><i data-lucide="bus-front" class="w-5 h-5"></i></div>
            TransLive
        </div>
        <div class="p-4 mt-2">
            <p class="text-xs font-bold text-gray-400 mb-4 px-2">MENU UTAMA</p>
            <nav class="space-y-1">
                <a href="<?php echo site_url('beranda'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-gray-600 hover:bg-gray-50 transition-colors"><i data-lucide="layout-dashboard" class="w-5 h-5"></i> Beranda</a>
                <a href="<?php echo site_url('tracking'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-gray-600 hover:bg-gray-50 transition-colors"><i data-lucide="layout-dashboard" class="w-5 h-5"></i> Live Tracking</a>
                <a href="<?php echo site_url('rute'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium bg-blue-50 text-blue-600 transition-colors"><i data-lucide="map" class="w-5 h-5"></i> Rute & Jadwal</a>
                <a href="<?php echo site_url('tiket'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-gray-600 hover:bg-gray-50 transition-colors"><i data-lucide="ticket" class="w-5 h-5"></i> Tiket Saya</a>
            </nav>
        </div>
    </aside>

    <main class="ml-64 flex-1 flex flex-col w-full">
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-end px-8 gap-6 sticky top-0 z-10">
            <div class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full">
                <div class="w-7 h-7 bg-blue-600 text-white flex items-center justify-center font-bold rounded-full text-xs">
                    <?php echo substr($this->session->userdata('nama_user'), 0, 1); ?>
                </div>
                <span class="text-sm font-semibold text-slate-700">Halo, <?php echo $this->session->userdata('nama_user'); ?></span>
            </div>
            <a href="<?php echo site_url('auth'); ?>" class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors" title="Keluar"><i data-lucide="log-out" class="w-5 h-5"></i></a>
            
        </header>

        <div class="p-8 flex-1">
            <h2 class="text-2xl font-bold text-slate-800 mb-2">Pilih Rute & Jadwal Bus 🗺️</h2>
            <p class="text-gray-500 mb-8">Pilih rute yang tersedia di bawah ini untuk memesan tiket.</p>

            <div class="space-y-4">
                
                <?php foreach($jadwal_bus as $rute): ?>
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center hover:border-blue-500 transition-colors">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center">
                            <i data-lucide="bus" class="text-blue-600 w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-lg">
                                <?php echo $rute->titik_asal; ?> <i data-lucide="arrow-right" class="inline w-4 h-4 text-gray-400"></i> <?php echo $rute->titik_tujuan; ?>
                            </h4>
                            <p class="text-sm text-gray-500 font-medium">Harga: <span class="text-orange-500 font-bold">Rp <?php echo number_format($rute->harga, 0, ',', '.'); ?></span></p>
                        </div>
                    </div>
                    <div class="text-center">
                        <h4 class="font-bold text-slate-800"><?php echo substr($rute->jam_berangkat, 0, 5); ?> ~ <?php echo substr($rute->jam_tiba, 0, 5); ?></h4>
                        <p class="text-sm text-gray-500"><?php echo $rute->kuota_kursi; ?> Kursi Tersedia</p>
                    </div>
                    <a href="<?php echo site_url('tiket/pesan/'.$rute->id); ?>" class="bg-[#1e293b] hover:bg-slate-800 text-white font-semibold py-2.5 px-6 rounded-lg transition-colors text-center inline-block">
                        Pesan Tiket
                    </a>
                </div>
                <?php endforeach; ?>
                </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>