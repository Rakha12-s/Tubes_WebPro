<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sumedang TransLive</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl flex w-full max-w-4xl overflow-hidden min-h-[500px]">
            
            <div class="hidden md:flex w-1/2 bg-blue-600 p-12 flex-col justify-center items-center text-white relative overflow-hidden">
                <div class="absolute w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-2xl opacity-70 top-10 right-10"></div>
                <div class="absolute w-64 h-64 bg-cyan-400 rounded-full mix-blend-multiply filter blur-2xl opacity-70 bottom-10 left-10"></div>
                
                <div class="relative z-10 text-center">
                    <h3 class="text-3xl font-bold mb-4">Mulai Perjalananmu</h3>
                    <p class="text-blue-100 text-lg">Daftar sekarang dan nikmati kemudahan memesan tiket Sumedang TransLive secara instan.</p>
                </div>
            </div>

            <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-800">Buat Akun Baru 🚀</h2>
                    <p class="text-gray-500 text-sm mt-1">Lengkapi data diri Anda di bawah ini.</p>
                </div>

                <form action="<?php echo site_url('auth/proses_register'); ?>" method="POST" class="space-y-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-700 block mb-1.5">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500 transition-colors" placeholder="Contoh: Rakha" required>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700 block mb-1.5">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500 transition-colors" placeholder="Masukkan email Anda" required>
                    </div>
                    
                    <div>
                        <label class="text-sm font-semibold text-slate-700 block mb-1.5">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500 transition-colors" placeholder="Buat password yang kuat" required>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition-colors mt-4">
                        Daftar Sekarang
                    </button>
                </form>

                <p class="text-center text-sm text-gray-500 mt-6">
                    Sudah punya akun? <a href="<?php echo site_url('auth'); ?>" class="text-blue-600 font-bold hover:underline">Masuk di sini</a>
                </p>
            </div>

        </div>
    </div>
</body>
</html>
