<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun - KosManage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased text-slate-800 relative flex flex-col justify-center items-center p-4 sm:p-6"
      style="background-image: url('{{ asset('images/background-kosmanage.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;">

    <!-- Overlay Gelap Tipis agar Form Tetap Kontras & Nyaman Dibaca -->
    <div class="fixed inset-0 bg-slate-950/55 backdrop-blur-[2px] z-0"></div>

    <!-- Centered Login Card -->
    <main class="relative z-10 w-full max-w-md">
        <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-white/40 shadow-2xl p-7 sm:p-9 space-y-6">

            <!-- Brand Logo -->
            <div class="text-center space-y-2">
                <a href="/" class="inline-flex items-center justify-center gap-2 font-bold text-2xl text-slate-900 tracking-tight">
                    <span class="p-2 bg-indigo-600 text-white rounded-xl flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[22px]">apartment</span>
                    </span>
                    <span>Kos<span class="text-indigo-600">Manage</span></span>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">Masuk ke Akun Anda</h1>
                    <p class="text-xs text-slate-500 mt-1">Portal Masuk Pemilik Kos & Penyewa</p>
                </div>
            </div>

            <!-- Error Flash Alert -->
            @if ($errors->any() || session('error'))
                <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-700 space-y-1">
                    <div class="flex items-center gap-2 font-semibold">
                        <span class="material-symbols-outlined text-rose-600 text-[18px]">error</span>
                        <span>Gagal Masuk:</span>
                    </div>
                    <p class="pl-6">
                        {{ session('error') ?? $errors->first() ?? 'Kredensial yang dimasukkan tidak cocok dengan catatan kami.' }}
                    </p>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">mail</span>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="nama@email.com"
                               class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">lock</span>
                        </span>
                        <input type="password" name="password" id="password" required
                               placeholder="••••••••"
                               class="w-full pl-10 pr-10 py-2.5 bg-white border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]" id="eye-icon">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between py-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                        <span class="text-xs text-slate-600 font-medium">Ingat saya selama 30 hari</span>
                    </label>
                    <span class="text-[10px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded font-mono">SSL SECURE</span>
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition-all duration-150 flex items-center justify-center gap-2 group cursor-pointer">
                    <span>Masuk</span>
                    <span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                </button>
            </form>

            <!-- Info Note: Akun dibuat oleh Owner -->
            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 flex items-start gap-2.5">
                <span class="material-symbols-outlined text-indigo-600 text-[18px] shrink-0 mt-0.5">info</span>
                <p class="leading-relaxed">
                    Belum memiliki akun? Akun <strong>Penyewa (Tenant)</strong> dibuat langsung oleh <strong>Pemilik Kos (Owner)</strong>. Silakan hubungi pengelola kos untuk mendapatkan akses masuk Anda.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <p class="mt-6 text-center text-xs text-white/75 drop-shadow">
            &copy; {{ date('Y') }} KosManage. Seluruh hak cipta dilindungi undang-undang.
        </p>
    </main>

    <script>
        function togglePassword() {
            const passInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.textContent = 'visibility_off';
            } else {
                passInput.type = 'password';
                eyeIcon.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>