<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BM Garage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-900 to-slate-800 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">
        <!-- Logo -->
        <div class="text-center mb-10">
            <div class="mx-auto w-20 h-20 bg-teal-600 rounded-3xl flex items-center justify-center shadow-2xl mb-6">
                <i class="fas fa-wrench text-4xl text-white"></i>
            </div>
            <h1 class="text-4xl font-black tracking-tighter text-white">BM GARAGE</h1>
            <p class="text-slate-400 mt-2">Bengkel Motor Profesional</p>
        </div>

        <div class="bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl p-10 shadow-2xl">
            <h2 class="text-2xl font-semibold text-white text-center mb-8">Selamat Datang Kembali</h2>

            @if(session('error'))
                <div class="bg-red-500/10 border border-red-500/30 text-red-300 px-5 py-3 rounded-2xl mb-6 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-300 mb-2">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" 
                           class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-white placeholder-slate-400 focus:outline-none focus:border-teal-500 transition"
                           placeholder="nama@email.com" required autofocus>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-300 mb-2">Kata Sandi</label>
                    <input type="password" name="password" 
                           class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-white placeholder-slate-400 focus:outline-none focus:border-teal-500 transition"
                           placeholder="••••••••" required>
                </div>

                <div class="flex items-center justify-between mb-8">
                    <label class="flex items-center text-sm text-slate-300 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 accent-teal-500 mr-3">
                        Ingat Saya
                    </label>
                </div>

                <button type="submit" 
                        class="w-full bg-teal-600 hover:bg-teal-500 text-white font-semibold py-4 rounded-2xl transition-all duration-200 text-lg shadow-lg">
                    MASUK KE DASHBOARD
                </button>
            </form>

            <div class="text-center mt-8 text-sm text-slate-400">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-teal-400 hover:text-teal-300 font-medium">Daftar Sekarang</a>
            </div>
        </div>

        <div class="text-center text-slate-500 text-xs mt-8">
            © 2026 BM Garage • Bengkel Motor Profesional
        </div>
    </div>
</div>
</body>
</html>