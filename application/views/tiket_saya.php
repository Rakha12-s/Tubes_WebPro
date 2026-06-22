<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - Sumedang TransLive</title>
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
                <a href="<?php echo site_url('rute'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-gray-600 hover:bg-gray-50 transition-colors"><i data-lucide="map" class="w-5 h-5"></i> Rute & Jadwal</a>
                <a href="<?php echo site_url('tiket'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium bg-blue-50 text-blue-600 transition-colors"><i data-lucide="ticket" class="w-5 h-5"></i> Tiket Saya</a>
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
            <a href="<?php echo site_url('auth/logout'); ?>" class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors"><i data-lucide="log-out" class="w-5 h-5"></i></a>
        </header>

        <div class="p-8 flex-1">
            <h2 class="text-2xl font-bold text-slate-800 mb-2">Tiket Perjalanan Saya 🎟️</h2>
            <p class="text-gray-500 mb-8">Tunjukkan QR Code ini kepada petugas saat menaiki bus.</p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <?php if(empty($tiket_saya)): ?>
                    <div class="col-span-2 bg-white p-8 rounded-xl text-center border border-dashed border-gray-300">
                        <i data-lucide="ticket-x" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                        <h3 class="text-lg font-bold text-slate-700">Belum Ada Tiket</h3>
                        <p class="text-gray-500">Anda belum memesan perjalanan apapun.</p>
                    </div>
                <?php else: ?>

                    <?php foreach($tiket_saya as $t): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex overflow-hidden">
                        <div class="flex-1 p-6 border-r border-dashed border-gray-300 relative bg-blue-50/30">
                            <div class="w-6 h-6 bg-slate-50 rounded-full absolute -top-3 -right-3 border-b border-gray-200"></div>
                            <div class="w-6 h-6 bg-slate-50 rounded-full absolute -bottom-3 -right-3 border-t border-gray-200"></div>
                            
                            <div class="flex justify-between items-start mb-4">
                                <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                    <?php echo $t->status_pembayaran; ?>
                                </span>
                                <span class="text-xs text-gray-400 font-medium"><?php echo date('d M Y', strtotime($t->tanggal_transaksi)); ?></span>
                            </div>

                            <div class="flex items-center gap-4 mb-6">
                                <div class="text-center">
                                    <p class="text-xs text-gray-500 mb-1">Berangkat</p>
                                    <h4 class="text-xl font-bold text-slate-800"><?php echo substr($t->jam_berangkat, 0, 5); ?></h4>
                                </div>
                                <div class="flex-1 flex items-center justify-center">
                                    <div class="w-full border-t-2 border-dashed border-gray-300 relative">
                                        <i data-lucide="bus" class="w-5 h-5 text-blue-500 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white px-1"></i>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-gray-500 mb-1">Tiba</p>
                                    <h4 class="text-xl font-bold text-slate-800"><?php echo substr($t->jam_tiba, 0, 5); ?></h4>
                                </div>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-700"><?php echo $t->titik_asal; ?></p>
                                <i data-lucide="arrow-down" class="w-4 h-4 text-gray-300 my-1"></i>
                                <p class="text-sm font-semibold text-slate-700"><?php echo $t->titik_tujuan; ?></p>
                            </div>
                        </div>

                        <div class="w-48 bg-white p-6 flex flex-col items-center justify-center text-center">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=<?php echo $t->kode_qr; ?>" alt="QR Code" class="w-24 h-24 mb-3 rounded-lg">
                            <p class="text-xs text-gray-400 mb-1">Kode Tiket</p>
                            <p class="font-mono font-bold text-slate-800 tracking-wider"><?php echo $t->kode_qr; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>