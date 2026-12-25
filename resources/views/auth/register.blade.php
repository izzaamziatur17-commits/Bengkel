<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User - BM Garage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-900 to-slate-800 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">
        <div class="text-center mb-10">
            <div class="mx-auto w-20 h-20 bg-teal-600 rounded-3xl flex items-center justify-center shadow-2xl mb-6">
                <i class="fas fa-wrench text-4xl text-white"></i>
            </div>
            <h1 class="text-4xl font-black tracking-tighter text-white">BM GARAGE</h1>
            <p class="text-slate-400 mt-2">Tambah Akun Staff Baru</p>
        </div>

        <div class="bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl p-10 shadow-2xl">
            <h2 class="text-2xl font-semibold text-white text-center mb-8">Tambah Akun Baru</h2>

            @if(session('success'))
                <div class="bg-green-500/10 border border-green-500/30 text-green-300 px-5 py-3 rounded-2xl mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500/10 border border-red-500/30 text-red-300 px-5 py-3 rounded-2xl mb-6 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" 
                               class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-white placeholder-slate-400 focus:outline-none focus:border-teal-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-white placeholder-slate-400 focus:outline-none focus:border-teal-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">No. Telepon</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" 
                               class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-white placeholder-slate-400 focus:outline-none focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Role / Jabatan</label>
                        <select name="role" class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-teal-500" required>
                            <option value="" class="bg-slate-800 text-white">Pilih Role</option>
                            <option value="admin" class="bg-slate-800 text-white">Admin</option>
                            <option value="kasir" class="bg-slate-800 text-white">Kasir</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Kata Sandi</label>
                        <input type="password" name="password" class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-white" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-white" required>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="mt-8 w-full bg-teal-600 hover:bg-teal-500 text-white font-semibold py-4 rounded-2xl transition-all">
                    DAFTAR USER BARU
                </button>

                <!-- Tombol Kembali ke Login -->
                <a href="{{ route('login') }}" class="mt-4 block w-full text-center bg-transparent border border-white/20 hover:border-white/40 hover:bg-white/5 text-slate-300 hover:text-white font-semibold py-4 rounded-2xl transition-all">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Login
                </a>
            </form>
        </div>
    </div>
</body>
</html>