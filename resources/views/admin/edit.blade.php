<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODIFY EVENT DATA — BRUTAL ADMIN</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@800&family=Space+Grotesk:wght@700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #ffde4d; }
        .font-syne { font-family: 'Syne', sans-serif; }
    </style>
</head>
<body class="text-black antialiased min-h-screen py-6 sm:py-12 px-4 selection:bg-black selection:text-[#00ffcc]">

    <div class="max-w-2xl mx-auto bg-white border-4 sm:border-8 border-black p-5 sm:p-8 shadow-[6px_6px_0px_0px_#000000] sm:shadow-[12px_12px_0px_0px_#000000]">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b-4 border-black pb-4 mb-6 gap-4">
            <div>
                <h2 class="text-3xl sm:text-4xl font-black uppercase font-syne tracking-tighter">MODIFIKASI ACARA</h2>
                <p class="text-[10px] sm:text-xs font-bold text-gray-500 uppercase mt-1">Perbarui parameter sub-sistem CRUD</p>
            </div>
            <a href="{{ route('dashboard') }}" class="w-full sm:w-auto text-center text-xs font-black bg-black text-white border-2 border-black px-4 py-2 hover:bg-gray-200 hover:text-black transition-colors uppercase shadow-[3px_3px_0px_0px_#000]">← KEMBALI</a>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3 bg-black border-4 border-black text-white font-bold text-xs space-y-1">
                @foreach($errors->all() as $error) <p>🚨 ERROR:: {{ strtoupper($error) }}</p> @endforeach
            </div>
        @endif

        <form action="{{ route('admin.events.update', $event->id) }}" method="POST" class="space-y-4 sm:space-y-5">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest mb-1">JUDUL PUBLIKASI:</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                    class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black uppercase focus:outline-none focus:bg-[#00ffcc] shadow-[4px_4px_0px_0px_#000]">
            </div>

            <div>
                <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest mb-1">URAIAN DESKRIPSI:</label>
                <textarea name="description" rows="4" required
                    class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none focus:bg-[#00ffcc] shadow-[4px_4px_0px_0px_#000]">{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest mb-1">KATEGORI DATA:</label>
                    <select name="category" required class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none shadow-[4px_4px_0px_0px_#000]">
                        <option value="Akademik" {{ $event->category == 'Akademik' ? 'selected' : '' }}>AKADEMIK</option>
                        <option value="Seni" {{ $event->category == 'Seni' ? 'selected' : '' }}>SENI</option>
                        <option value="Olahraga" {{ $event->category == 'Olahraga' ? 'selected' : '' }}>OLAHRAGA</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest mb-1">LIMIT KUOTA:</label>
                    <input type="number" name="quota" value="{{ old('quota', $event->quota) }}" required min="1"
                        class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none shadow-[4px_4px_0px_0px_#000]">
                </div>
                <div>
                    <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest mb-1">STATUS ALUR:</label>
                    <select name="status" required class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none shadow-[4px_4px_0px_0px_#000]">
                        <option value="aktif" {{ $event->status == 'aktif' ? 'selected' : '' }}>AKTIF</option>
                        <option value="selesai" {{ $event->status == 'selesai' ? 'selected' : '' }}>SELESAI</option>
                        <option value="dibatalkan" {{ $event->status == 'dibatalkan' ? 'selected' : '' }}>DIBATALKAN</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest mb-1">TANGGAL ACARA:</label>
                    <input type="date" name="date" value="{{ old('date', $event->date) }}" required
                        class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none shadow-[4px_4px_0px_0px_#000]">
                </div>
                <div>
                    <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest mb-1">JAM OPERASIONAL:</label>
                    <input type="time" name="time" value="{{ old('time', \Carbon\Carbon::parse($event->time)->format('H:i')) }}" required
                        class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none shadow-[4px_4px_0px_0px_#000]">
                </div>
            </div>

            <div>
                <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest mb-1">LOKASI FISIK:</label>
                <input type="text" name="location" value="{{ old('location', $event->location) }}" required
                    class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black focus:outline-none focus:bg-[#00ffcc] shadow-[4px_4px_0px_0px_#000]">
            </div>

            <button type="submit" class="w-full bg-black text-white hover:bg-[#ff6b6b] hover:text-black font-black py-3.5 px-4 border-4 border-black text-xs sm:text-sm uppercase tracking-wider shadow-[4px_4px_0px_0px_#000] sm:shadow-[6px_6px_0px_0px_#000] active:translate-y-1">
                COMMIT DATA KEDALAM DATABASE !!
            </button>
        </form>
    </div>

</body>
</html>