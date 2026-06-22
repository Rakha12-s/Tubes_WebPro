<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sumedang TransLive</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl flex w-full max-w-4xl overflow-hidden min-h-[500px]">
            
            <div class="hidden md:flex w-1/2 bg-blue-600 p-12 flex-col justify-center items-center text-white relative overflow-hidden">
                <div class="absolute w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-2xl opacity-70 top-10 right-10"></div>
                <div class="absolute w-64 h-64 bg-cyan-400 rounded-full mix-blend-multiply filter blur-2xl opacity-70 bottom-10 left-10"></div>
                
                <div class="relative z-10 text-center">
                    <h3 class="text-3xl font-bold mb-4">SmartBus TransLive</h3>
                    <p class="text-blue-100 text-lg">Pantau jadwal bus, rute, dan bayar tiket dalam satu genggaman dengan mudah dan cepat.</p>
                </div>
            </div>

            <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                <div class="mb-8">
                    <div class="flex items-center gap-2 font-bold text-xl text-blue-600 mb-2">
                        🚌 Sumedang TransLive
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800">Selamat Datang Kembali! 👋</h2>
                    <p class="text-gray-500 text-sm mt-1">Silakan masuk ke akun Anda untuk melanjutkan perjalanan.</p>
                </div>

                <form action="<?php echo site_url('auth/proses_login'); ?>" method="POST" class="space-y-5">
                    <div>
                        <label class="text-sm font-semibold text-slate-700 block mb-1.5">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors" placeholder="Masukkan email Anda" required>
                    </div>
                    
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-sm font-semibold text-slate-700">Password</label>
                            <a href="#" class="text-xs text-blue-600 font-semibold hover:underline">Lupa Password?</a>
                        </div>
                        <input type="password" name="password" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition-colors mt-2">
                        Masuk
                    </button>
                </form>
                <p class="text-center text-sm text-gray-500 mt-6">
    Belum punya akun? <a href="<?php echo site_url('auth/register'); ?>" class="text-blue-600 font-bold hover:underline">Daftar sekarang</a></p>
            </div>

        </div>
    </div>
</body>
</html>