<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Tracking - Sumedang TransLive</title>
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
                <a href="<?php echo site_url('tracking'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium bg-blue-50 text-blue-600 transition-colors"><i data-lucide="map-pin" class="w-5 h-5"></i> Live Tracking</a>
                <a href="<?php echo site_url('rute'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-gray-600 hover:bg-gray-50 transition-colors"><i data-lucide="map" class="w-5 h-5"></i> Rute & Jadwal</a>
                <a href="<?php echo site_url('tiket'); ?>" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-gray-600 hover:bg-gray-50 transition-colors"><i data-lucide="ticket" class="w-5 h-5"></i> Tiket Saya</a>
            </nav>
        </div>
    </aside>

    <main class="ml-64 flex-1 flex flex-col w-full h-screen">
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-end px-8 gap-6 shrink-0">
            <div class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full">
                <div class="w-7 h-7 bg-blue-600 text-white flex items-center justify-center font-bold rounded-full text-xs">
                    <?php echo substr($this->session->userdata('nama_user'), 0, 1); ?>
                </div>
                <span class="text-sm font-semibold text-slate-700">Halo, <?php echo $this->session->userdata('nama_user'); ?></span>
            </div>
            <a href="<?php echo site_url('auth/logout'); ?>" class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors"><i data-lucide="log-out" class="w-5 h-5"></i></a>
        </header>

        <div class="flex-1 p-6 flex gap-6 overflow-hidden">
            
            <div class="flex-1 bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden relative">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-4 py-2 rounded-lg shadow-md z-10 border border-gray-100 flex items-center gap-2">
                    <span class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
                    <span class="font-bold text-slate-800 text-sm">Live GPS Aktif</span>
                </div>
                <iframe width="100%" height="100%" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31691.23019483003!2d107.91574304641576!3d-6.842101511216234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68d6a1bde4db81%3A0x5f4513588dcbf620!2sTerminal%20Cimalaka!5e0!3m2!1sid!2sid!4v1782050077890!5m2!1sid!2sid" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
            </div>

            <div class="w-80 bg-white rounded-2xl shadow-sm border border-gray-200 p-5 flex flex-col shrink-0 overflow-y-auto">
                <h3 class="font-bold text-lg text-slate-800 mb-4 flex items-center gap-2">
                    <i data-lucide="radar" class="w-5 h-5 text-blue-600"></i> Pantauan Armada
                </h3>

                <div class="space-y-4">
                    <div class="border border-blue-100 bg-blue-50/50 p-4 rounded-xl relative overflow-hidden">
                        <div class="w-1 h-full bg-blue-500 absolute left-0 top-0"></div>
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-bold text-slate-800 text-sm">TransBus 01</h4>
                            <span class="text-[10px] font-bold bg-green-100 text-green-700 px-2 py-0.5 rounded-full">BEROPERASI</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-2">Rute: Sumedang Kota - Bandung</p>
                        <div class="flex items-center gap-2 text-sm font-semibold text-blue-600 bg-white p-2 rounded-lg border border-blue-100 mt-2">
                            <i data-lucide="clock" class="w-4 h-4"></i> Estimasi: 5 Menit tiba
                        </div>
                    </div>

                    <div class="border border-gray-100 p-4 rounded-xl relative overflow-hidden hover:bg-gray-50 transition-colors">
                        <div class="w-1 h-full bg-orange-500 absolute left-0 top-0"></div>
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-bold text-slate-800 text-sm">TransKampus 04</h4>
                            <span class="text-[10px] font-bold bg-green-100 text-green-700 px-2 py-0.5 rounded-full">BEROPERASI</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-2">Rute: Jatinangor - Halte Kampus</p>
                        <div class="flex items-center gap-2 text-sm font-semibold text-orange-600 bg-orange-50 p-2 rounded-lg border border-orange-100 mt-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Posisi: Jl. Raya Jatinangor
                        </div>
                    </div>

                    <div class="border border-gray-100 p-4 rounded-xl relative overflow-hidden opacity-60">
                        <div class="w-1 h-full bg-gray-400 absolute left-0 top-0"></div>
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-bold text-gray-600 text-sm">TransBus 02</h4>
                            <span class="text-[10px] font-bold bg-gray-200 text-gray-600 px-2 py-0.5 rounded-full">ISTIRAHAT</span>
                        </div>
                        <p class="text-xs text-gray-500">Sedang berada di Pool Terminal</p>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>