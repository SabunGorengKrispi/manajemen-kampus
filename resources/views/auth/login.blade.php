<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGN IN — BRUTAL EVENTKAMPUS</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght=800&family=Space+Grotesk:wght=500;700;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Space Grotesk', sans-serif; 
            background-color: #ffde4d; 
            background-image: radial-gradient(#000000 2px, #ffde4d 2px); 
            background-size: 30px 30px; 
        }
        .font-syne { font-family: 'Syne', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-black selection:text-[#00ffcc]">

    <div class="w-full max-w-md bg-[#ff6b6b] border-4 border-black p-5 sm:p-8 shadow-[6px_6px_0px_0px_#000000] sm:shadow-[10px_10px_0px_0px_#000000] relative transform -rotate-1 my-4">
        
        <div class="absolute -top-5 right-2 sm:-right-4 bg-black text-[#00ffcc] text-[10px] sm:text-xs font-black px-3 py-1 sm:py-1.5 uppercase tracking-widest border-2 border-[#00ffcc] shadow-[3px_3px_0px_0px_#000]">
            AUTH_CORE_v4.0
        </div>

        <div class="text-left mb-6 sm:mb-8 border-b-4 border-black pb-4 mt-2">
            <h2 class="text-4xl sm:text-5xl font-black text-black uppercase tracking-tighter leading-none font-syne">MASUK SINI.</h2>
            <p class="text-[10px] sm:text-xs font-bold text-black mt-2 bg-white inline-block px-2 py-1 border-2 border-black tracking-wide max-w-full truncate">OTORISASI KENDALI MANAJEMEN EVENT</p>
        </div>

        @if(session('success'))
            <div class="mb-5 p-3 bg-[#00ffcc] border-4 border-black text-black font-black text-xs sm:text-sm shadow-[4px_4px_0px_0px_#000]">
                ⚡ STATUS: {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-3 bg-white border-4 border-black text-black font-black text-xs sm:text-sm shadow-[4px_4px_0px_0px_#000]">
                🚨 ERROR: {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4 sm:space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] sm:text-xs font-black text-black uppercase tracking-widest mb-1.5">EMAIL MAHASISWA / ADMIN:</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="FERRY@MAHASISWA.AC.ID"
                    class="w-full bg-white border-4 border-black rounded-none p-3 sm:p-4 text-xs sm:text-sm text-black font-black uppercase placeholder:text-gray-400 focus:outline-none focus:bg-[#00ffcc] transition-colors shadow-[4px_4px_0px_0px_#000]">
            </div>

            <div>
                <label class="block text-[10px] sm:text-xs font-black text-black uppercase tracking-widest mb-1.5">KATA SANDI SISTEM:</label>
                <input type="password" name="password" required placeholder="********"
                    class="w-full bg-white border-4 border-black rounded-none p-3 sm:p-4 text-xs sm:text-sm text-black font-black placeholder:text-gray-400 focus:outline-none focus:bg-[#00ffcc] transition-colors shadow-[4px_4px_0px_0px_#000]">
            </div>

            <button type="submit" class="w-full bg-black text-white hover:bg-white hover:text-black font-black py-3.5 sm:py-4 px-4 border-4 border-black text-xs sm:text-sm uppercase tracking-wider transition-all transform hover:-translate-y-1 hover:shadow-[8px_8px_0px_0px_#000] shadow-[4px_4px_0px_0px_#000] active:translate-y-0">
                MASUK KE DASHBOARD →
            </button>
        </form>

        <div class="text-left mt-6 sm:mt-8 pt-4 border-t-4 border-black">
            <p class="text-[11px] sm:text-xs font-black text-black uppercase leading-relaxed">
                Belum punya hak akses? <br class="sm:hidden">
                <a href="{{ route('register') }}" class="underline bg-white px-2 py-0.5 border-2 border-black hover:bg-black hover:text-white transition-colors">DAFTAR DI SINI</a>
            </p>
        </div>
    </div>

</body>
</html>