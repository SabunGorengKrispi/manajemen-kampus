<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRATION — BRUTAL EVENTKAMPUS</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@800&family=Space+Grotesk:wght@500;700;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Space Grotesk', sans-serif; 
            background-color: #00ffcc; 
            background-image: linear-gradient(rgba(0,0,0,0.15) 2px, transparent 2px), linear-gradient(90deg, rgba(0,0,0,0.15) 2px, transparent 2px); 
            background-size: 40px 40px; 
        }
        .font-syne { font-family: 'Syne', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-black selection:text-[#ffde4d]">

    <div class="w-full max-w-md bg-[#ffde4d] border-4 border-black p-5 sm:p-8 shadow-[6px_6px_0px_0px_#000000] sm:shadow-[12px_12px_0px_0px_#000000] relative transform rotate-1 my-4">
        
        <div class="text-left mb-6 border-b-4 border-black pb-3">
            <h2 class="text-4xl sm:text-5xl font-black text-black uppercase tracking-tighter leading-none font-syne">BUAT AKUN.</h2>
            <p class="text-[10px] sm:text-xs font-bold text-black mt-2 uppercase bg-white inline-block px-2 py-1 border-2 border-black max-w-full truncate">SUNTIK ENTRI PENGGUNA BARU</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-[#ff6b6b] border-4 border-black text-black font-black text-[11px] sm:text-xs space-y-1 shadow-[4px_4px_0px_0px_#000]">
                @foreach($errors->all() as $error)
                    <p class="break-all">🚨 {{ strtoupper($error) }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[10px] sm:text-xs font-black text-black uppercase tracking-widest mb-1">NAMA LENGKAP PENGGUNA:</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="FERRY HIDAYAT"
                    class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none focus:bg-[#ff6b6b] uppercase shadow-[4px_4px_0px_0px_#000]">
            </div>

            <div>
                <label class="block text-[10px] sm:text-xs font-black text-black uppercase tracking-widest mb-1">ALAMAT EMAIL RESMI:</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="FERRY@MAHASISWA.AC.ID"
                    class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none focus:bg-[#ff6b6b] uppercase shadow-[4px_4px_0px_0px_#000]">
            </div>

            <!-- RESPONSIVE GRID FIELDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] sm:text-xs font-black text-black uppercase tracking-widest mb-1">KATA SANDI:</label>
                    <input type="password" name="password" required placeholder="********"
                        class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none focus:bg-[#ff6b6b] shadow-[4px_4px_0px_0px_#000]">
                </div>
                <div>
                    <label class="block text-[10px] sm:text-xs font-black text-black uppercase tracking-widest mb-1">ULANGI SANDI:</label>
                    <input type="password" name="password_confirmation" required placeholder="********"
                        class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none focus:bg-[#ff6b6b] shadow-[4px_4px_0px_0px_#000]">
                </div>
            </div>

            <div>
                <label class="block text-[10px] sm:text-xs font-black text-black uppercase tracking-widest mb-1">TENTUKAN ROLE OTORITAS:</label>
                <select name="role" required class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none shadow-[4px_4px_0px_0px_#000]">
                    <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>MAHASISWA (HAK DAFTAR)</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>ADMINISTRATOR (HAK CRUD)</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-black text-white hover:bg-white hover:text-black font-black py-3.5 px-4 border-4 border-black text-xs uppercase tracking-widest transition-all transform hover:-translate-y-1 hover:shadow-[8px_8px_0px_0px_#000] shadow-[4px_4px_0px_0px_#000] mt-2">
                EKSEKUSI PENDAFTARAN AKUN ↗
            </button>
        </form>

        <div class="text-left mt-6 pt-3 border-t-4 border-black">
            <p class="text-xs font-black text-black uppercase">
                Sudah memiliki token login? 
                <a href="{{ route('login') }}" class="underline font-black hover:text-[#ff6b6b] ml-1">LOG IN DI SINI</a>
            </p>
        </div>
    </div>

</body>
</html>