<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email | Sport Mania Distro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="min-h-full bg-gray-950 text-gray-900 antialiased selection:bg-red-500 selection:text-white flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-md rounded-3xl bg-white shadow-2xl border border-gray-100 overflow-hidden">
        <!-- Header Gelap Sporty -->
        <div class="bg-gray-950 px-6 py-6 text-center relative overflow-hidden">
            <div class="absolute -top-16 -right-16 w-40 h-40 bg-red-600/20 rounded-full blur-2xl pointer-events-none"></div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 justify-center relative z-10">
                <div class="w-9 h-9 p-1 rounded-xl bg-gray-900 border border-gray-800 flex items-center justify-center">
                    <img src="{{ asset('image/LOGO.jpeg') }}" alt="Logo" class="w-full h-full object-contain rounded-lg">
                </div>
                <span class="text-xl font-black tracking-tighter uppercase italic text-white">
                    <span class="text-red-600">SPORT</span><span>MANIA</span>
                </span>
            </a>
        </div>

        <!-- Konten Verifikasi -->
        <div class="p-6 sm:p-8 space-y-5">
            <div class="space-y-1.5 text-center">
                <span class="inline-block bg-red-50 text-red-600 border border-red-200 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full">
                    Verifikasi Akun
                </span>
                <h1 class="text-xl sm:text-2xl font-black text-gray-900 uppercase tracking-tight pt-1">
                    Cek Kotak Masuk Emailmu
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                    Kami telah mengirimkan tautan verifikasi ke <strong class="text-gray-800">{{ Auth::user()->email }}</strong>. Klik tautan tersebut untuk mengaktifkan akses penuh akunmu (termasuk folder <strong>Spam</strong>).
                </p>
            </div>

            @if (session('status') === 'verification-link-sent')
                <div class="p-3.5 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-xs font-bold leading-relaxed">
                    ✅ Tautan verifikasi baru berhasil dikirim ke email <strong>{{ Auth::user()->email }}</strong>. Silakan periksa inbox atau folder Spam.
                </div>
            @elseif (session('status'))
                <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold leading-relaxed">
                    ⚠️ {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold leading-relaxed break-words">
                    ❌ {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                        class="w-full bg-gray-950 hover:bg-red-600 text-white font-black text-xs uppercase tracking-widest py-3.5 rounded-xl transition shadow-lg active:scale-[0.99]">
                    Kirim Ulang Link Verifikasi
                </button>
            </form>

            <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-xs font-bold">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 transition">
                    ← Kembali ke Beranda
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700 underline transition">
                        Keluar Akun
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>