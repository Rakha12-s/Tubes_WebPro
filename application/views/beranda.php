<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Sumedang TransLive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 font-sans">
    <div class="min-h-screen">
        <div class="bg-gradient-to-r from-blue-600 to-blue-500 pb-32">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center text-white">
                <div class="flex items-center gap-2 font-bold text-xl">
                    <div class="bg-white text-blue-600 p-1.5 rounded-lg"><i data-lucide="bus-front" class="w-6 h-6"></i></div>
                    Sumedang TransLive
                    
                </div>
                <div class="flex items-center gap-6 text-sm font-medium">
                    <a href="#" class="hover:text-blue-200">Promo</a>
                    <a href="#" class="hover:text-blue-200">Pusat Bantuan</a>
                    <a href="#" class="hover:text-blue-200">DashBoard</a>
                    <i data-lucide="bell" class="w-5 h-5 cursor-pointer"></i>
                    <div class="flex items-center gap-2 bg-white/10 px-3 py-1.5 rounded-full cursor-pointer">
                        <div class="w-7 h-7 bg-blue-600 text-white flex items-center justify-center font-bold rounded-full text-xs">R</div>
                        <span>Halo, <span class="text-white capitalize"><?php echo $this->session->userdata('nama_user'); ?></span>!</span>
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        <a href="<?php echo site_url('auth'); ?>" class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors" title="Keluar"><i data-lucide="log-out" class="w-5 h-5"></i></a>
                    </div>
                </div>
                
            </div>

            <div class="container mx-auto px-6 mt-12 text-white">
                <h1 class="text-4xl font-bold mb-2">Welcome to Sumedang TransLive, <span class=" capitalize"><?php echo $this->session->userdata('nama_user'); ?></span>!</h1>
                <p class="text-blue-100 text-lg">Solusi Mobility untuk perjalanan yang lebih cepat, cerdas, dan nyaman.</p>
            </div>
        </div>

        <div class="container mx-auto px-6 -mt-20">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex border-b border-gray-100 mb-6 gap-8 text-sm font-semibold">
    <button class="pb-3 border-b-2 border-blue-600 text-blue-600 flex items-center gap-2"><i data-lucide="ticket" class="w-4 h-4"></i> Tiket Bus</button>
    <a href="<?php echo site_url('tracking'); ?>" class="pb-3 text-gray-400 hover:text-gray-600 flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4"></i> Live Tracking</a>
    
    <a href="<?php echo site_url('rute'); ?>" class="pb-3 text-gray-400 hover:text-gray-600 flex items-center gap-2"><i data-lucide="map" class="w-4 h-4"></i> Rute & Jadwal</a>
    
    <a href="<?php echo site_url('tiket'); ?>" class="pb-3 text-gray-400 hover:text-gray-600 flex items-center gap-2"><i data-lucide="clock" class="w-4 h-4"></i> Riwayat & Pembayaran</a>
</div>

                <div class="flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="text-xs text-gray-500 mb-1 block">Dari</label>
                        <input type="text" value="Halte Merdeka" class="w-full border rounded-lg p-3 outline-none font-medium text-slate-800" readonly>
                    </div>
                    <div class="mb-3 text-gray-400"><i data-lucide="search" class="w-5 h-5"></i></div>
                    <div class="flex-1">
                        <label class="text-xs text-gray-500 mb-1 block">Ke</label>
                        <input type="text" value="Halte Kampus" class="w-full border rounded-lg p-3 outline-none font-medium text-slate-800" readonly>
                    </div>
                    <div class="flex-1">
                        <label class="text-xs text-gray-500 mb-1 block">Tanggal Berangkat</label>
                        <input type="text" value="22 Juni 2026" class="w-full border rounded-lg p-3 outline-none font-medium text-slate-800" readonly>
                    </div>
                    <button onclick="window.location.href='<?php echo site_url('rute'); ?>'" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg flex items-center gap-2">
    <i data-lucide="search" class="w-4 h-4"></i> Cari Tiket
</button>
                </div>
            </div>

            <div class="flex gap-6 mt-8">
                <div class="flex flex-col items-center gap-2 cursor-pointer group">
                    <div class="w-14 h-14 bg-white rounded-full shadow-sm flex items-center justify-center text-slate-800 group-hover:bg-blue-50 group-hover:text-blue-600 transition">
                        <i data-lucide="ticket" class="w-6 h-6"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-600">Promo</span>
                </div>
                <div class="flex flex-col items-center gap-2 cursor-pointer group">
                    <div class="w-14 h-14 bg-white rounded-full shadow-sm flex items-center justify-center text-slate-800 group-hover:bg-blue-50 group-hover:text-blue-600 transition">
                        <i data-lucide="map-pin" class="w-6 h-6"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-600">Halte</span>
                </div>
                <div class="flex flex-col items-center gap-2 cursor-pointer group">
                    <div class="w-14 h-14 bg-white rounded-full shadow-sm flex items-center justify-center text-slate-800 group-hover:bg-blue-50 group-hover:text-blue-600 transition">
                        <i data-lucide="bus-front" class="w-6 h-6"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-600">Tiket Saya</span>
                </div>
            </div>

            <div class="mt-8 mb-12 bg-white rounded-2xl shadow-lg p-6">
                <div class="flex justify-between items-end mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">Promo Menarik Untukmu</h3>
                        <p class="text-sm text-gray-500">Nikmati perjalanan lebih hemat hari ini</p>
                    </div>
                    <button class="text-blue-600 text-sm font-semibold hover:underline">Lihat Semua</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gradient-to-r from-orange-400 to-orange-500 rounded-xl p-5 text-white flex justify-between items-center shadow-sm cursor-pointer hover:shadow-md transition">
                        <div>
                            <p class="text-orange-100 text-sm font-medium mb-1">KODE: TRANSKAMPUS</p>
                            <h4 class="text-lg font-bold">Diskon 50% ke Kampus</h4>
                        </div>
                        <div class="bg-white text-orange-500 rounded-full w-12 h-12 flex items-center justify-center font-bold text-xl">%</div>
                    </div>
                    <div class="bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl p-5 text-white flex justify-between items-center shadow-sm cursor-pointer hover:shadow-md transition">
                        <div>
                            <p class="text-blue-100 text-sm font-medium mb-1">KODE: WEEKENDSERU</p>
                            <h4 class="text-lg font-bold">Cashback Rp 5.000</h4>
                        </div>
                        <div class="bg-white text-blue-500 rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg">Rp</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>