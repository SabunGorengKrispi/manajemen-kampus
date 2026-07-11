<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRUTAL DASHBOARD — EVENTKAMPUS</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@800&family=Space+Grotesk:wght@500;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #f0f0f0; }
        .font-syne { font-family: 'Syne', sans-serif; }
    </style>
</head>
<body class="text-black antialiased min-h-screen pb-20 selection:bg-black selection:text-[#00ffcc]">

    <!-- Navbar Neobrutalism yang Berisik (Fully Responsive) -->
    <nav class="bg-[#00ffcc] border-b-4 sm:border-b-8 border-black sticky top-0 z-50 p-4 sm:p-5">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-stretch md:items-center gap-4">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="bg-black text-white font-black text-2xl sm:text-4xl p-2 sm:p-3 border-2 sm:border-4 border-white shadow-[4px_4px_0px_0px_#000] rotate-[-2deg] shrink-0">
                    E!
                </div>
                <div class="min-w-0">
                    <span class="font-black text-xl sm:text-3xl uppercase tracking-tighter block text-black font-syne truncate">EVENTKAMPUS CORE</span>
                    <span class="text-[9px] sm:text-xs font-bold bg-black text-[#ffde4d] px-2 py-0.5 border border-black inline-block tracking-widest truncate max-w-full">REALTIME MONITOR</span>
                </div>
            </div>
            
            <div class="flex flex-row items-center justify-between md:justify-end gap-3 w-full md:w-auto">
                <div class="bg-white border-2 sm:border-4 border-black px-3 py-1.5 sm:py-2 font-black text-[10px] sm:text-xs uppercase shadow-[3px_3px_0px_0px_#000] truncate max-w-[200px] sm:max-w-xs">
                    {{ auth()->user()->name }}
                </div>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="bg-[#ff6b6b] border-2 sm:border-4 border-black px-3 py-1.5 sm:py-2 text-[10px] sm:text-xs font-black uppercase hover:bg-black hover:text-white transition-all shadow-[2px_2px_0px_0px_#000]">
                        LOGOUT
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Ruang Kerja Utama -->
    <main class="max-w-7xl mx-auto px-4 mt-6 sm:mt-12">
        
        <!-- Jumbotron Pengumuman (Responsive Fonts) -->
        <div class="bg-[#ff6b6b] border-4 border-black p-5 sm:p-8 shadow-[6px_6px_0px_0px_#000] sm:shadow-[10px_10px_0px_0px_#000] mb-8 sm:shadow-black flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 transform -rotate-0.5">
            <div class="w-full">
                <h1 class="text-4xl sm:text-6xl md:text-7xl font-black tracking-tight uppercase leading-none font-syne text-black break-words">
                    DASHBOARD UTAMA
                </h1>
                <p class="text-xs sm:text-sm font-bold mt-4 bg-white border-2 border-black p-3 block max-w-2xl tracking-wide leading-relaxed">
                    Sistem pemantauan agresif untuk manipulasi database event. Cari modul kategori, saring rentang tanggal, dan eksekusi hak registrasi secara instan.
                </p>
            </div>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.events.create') }}" class="bg-[#ffde4d] hover:bg-black hover:text-[#ffde4d] text-black border-4 border-black px-6 py-4 sm:px-8 sm:py-5 text-md sm:text-xl font-black uppercase tracking-tight shadow-[5px_5px_0px_0px_#000] lg:shadow-[8px_8px_0px_0px_#000] transition-all transform hover:-translate-y-1 block text-center w-full lg:w-auto shrink-0">
                    + DEPLOY AGENDA
                </a>
            @endif
        </div>

        @if(session('success'))
            <div class="mb-6 p-3 sm:p-4 bg-[#00ffcc] border-4 border-black text-black font-black text-xs sm:text-sm shadow-[4px_4px_0px_0px_#000]">
                LOG_SUCCESS :: {{ session('success') }}
            </div>
        @endif

        <!-- Grid Metrik Kasar -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:grid-cols-2 lg:gap-6 mb-8 sm:mb-12">
            <div class="bg-white p-4 sm:p-6 border-4 border-black shadow-[6px_6px_0px_0px_#000] md:shadow-[8px_8px_0px_0px_#000]">
                <span class="text-[10px] sm:text-xs font-black uppercase bg-[#00ffcc] px-2 py-0.5 border border-black">TOTAL DATA EVENT</span>
                <span class="block text-5xl sm:text-7xl font-black text-black mt-3 font-mono tracking-tighter">{{ $stats['total_events'] }}</span>
            </div>

            <div class="bg-white p-4 sm:p-6 border-4 border-black shadow-[6px_6px_0px_0px_#000] md:shadow-[8px_8px_0px_0px_#000]">
                <span class="text-[10px] sm:text-xs font-black uppercase bg-[#ffde4d] px-2 py-0.5 border border-black">AKUMULASI PESERTA</span>
                <span class="block text-5xl sm:text-7xl font-black text-black mt-3 font-mono tracking-tighter">{{ $stats['total_participants'] }}</span>
            </div>

            <div class="bg-white p-4 sm:p-6 border-4 border-black shadow-[6px_6px_0px_0px_#000] md:shadow-[8px_8px_0px_0px_#000] sm:col-span-2 md:col-span-1">
                <span class="text-[10px] sm:text-xs font-black uppercase bg-[#ff6b6b] px-2 py-0.5 border border-black">EVENT MENDATANG</span>
                <span class="block text-5xl sm:text-7xl font-black text-black mt-3 font-mono tracking-tighter">{{ $stats['upcoming_events'] }}</span>
            </div>
        </div>

        <!-- Filter Masif Ceroboh (Responsive Inputs Layout) -->
        <div class="bg-[#ffde4d] border-4 border-black p-4 sm:p-6 shadow-[6px_6px_0px_0px_#000] lg:shadow-[8px_8px_0px_0px_#000] mb-8 sm:mb-12">
            <form action="{{ route('dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 sm:gap-4">
                <div class="md:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="INPUT KATA KUNCI QUERY..." 
                        class="w-full bg-white border-4 border-black p-3 text-xs text-black font-black placeholder:text-gray-500 focus:outline-none focus:bg-[#00ffcc]">
                </div>

                <div>
                    <select name="category" class="w-full bg-white border-4 border-black p-3 text-xs font-black text-black focus:outline-none">
                        <option value="">-- SEMUA KATEGORI --</option>
                        <option value="Akademik" {{ request('category') == 'Akademik' ? 'selected' : '' }}>AKADEMIK</option>
                        <option value="Seni" {{ request('category') == 'Seni' ? 'selected' : '' }}>SENI</option>
                        <option value="Olahraga" {{ request('category') == 'Olahraga' ? 'selected' : '' }}>OLAHRAGA</option>
                    </select>
                </div>

                <div class="flex gap-2 w-full">
                    <button type="submit" class="flex-1 bg-black text-white hover:bg-white hover:text-black border-4 border-black py-3 text-xs font-black uppercase tracking-wider">
                        FILTER !!
                    </button>
                    @if(request()->anyFilled(['search', 'category']))
                        <a href="{{ route('dashboard') }}" class="p-3 bg-white border-4 border-black font-black text-xs flex items-center justify-center hover:bg-black hover:text-white transition-colors">RESET</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Blok List Modul Grid -->
        <div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 border-b-4 border-black pb-3 gap-2">
                <h2 class="text-2xl sm:text-3xl font-black uppercase font-syne tracking-tight">LIST MODUL EVENT</h2>
                <span class="text-xs font-black bg-black text-white px-3 py-1 border-2 border-black tracking-widest">{{ $events->total() }} DATA</span>
            </div>

            @if($events->isEmpty())
                <div class="bg-white border-4 border-black p-10 sm:p-16 text-center shadow-[6px_6px_0px_0px_#000]">
                    <span class="text-5xl sm:text-7xl block mb-4">💥</span>
                    <h3 class="text-2xl sm:text-3xl font-black uppercase font-syne">DATA EVENT KOSONG!</h3>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($events as $event)
                        <div class="bg-white border-4 border-black flex flex-col justify-between shadow-[6px_6px_0px_0px_#000] hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[10px_10px_0px_0px_#000] transition-all">
                            
                            <div class="bg-black text-white p-3 font-black text-[10px] sm:text-xs uppercase flex justify-between items-center tracking-wider">
                                <span class="truncate pr-2">KATEGORI // {{ $event->category }}</span>
                                @if($event->status === 'aktif')
                                    <span class="bg-[#00ffcc] text-black px-1.5 py-0.5 border border-white text-[9px] font-black shrink-0">AKTIF</span>
                                @else
                                    <span class="bg-[#ff6b6b] text-white px-1.5 py-0.5 border border-white text-[9px] font-black shrink-0">{{ strtoupper($event->status) }}</span>
                                @endif
                            </div>

                            <div class="p-4 sm:p-6 flex-1">
                                <h3 class="text-xl sm:text-2xl font-black text-black uppercase tracking-tight leading-tight border-b-4 border-black pb-2 font-syne break-words">
                                    {{ $event->title }}
                                </h3>
                                <p class="text-xs font-bold text-black mt-3 bg-slate-100 p-3 border-2 border-black leading-relaxed break-words">
                                    {{ $event->description }}
                                </p>

                                <div class="mt-4 space-y-2 text-[11px] sm:text-xs font-black uppercase">
                                    <div class="bg-[#ffde4d] p-2 border-2 border-black shadow-[2px_2px_0px_0px_#000]">📅 TANGGAL: {{ \Carbon\Carbon::parse($event->date)->translatedFormat('d M Y') }}</div>
                                    <div class="bg-[#00ffcc] p-2 border-2 border-black shadow-[2px_2px_0px_0px_#000] truncate">📍 TEMPAT: {{ $event->location }}</div>
                                </div>
                            </div>

                            <div class="p-4 bg-slate-50 border-t-4 border-black flex flex-row items-center justify-between gap-2">
                                <div class="flex flex-col min-w-0">
                                    <span class="text-[8px] sm:text-[9px] font-black text-gray-500 uppercase tracking-wider">SISA SLOT:</span>
                                    <span class="text-sm sm:text-lg font-black text-black font-mono">
                                        {{ max(0, $event->quota - $event->registrations_count) }} / {{ $event->quota }}
                                    </span>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <div class="flex items-center gap-1 shrink-0">
                                        <a href="{{ route('admin.events.edit', $event->id) }}" class="text-[10px] sm:text-xs bg-[#ffde4d] border-2 border-black font-black px-2.5 py-1.5 hover:bg-black hover:text-white shadow-[2px_2px_0px_0px_#000]">EDIT</a>
                                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('HAPUS SECARA PERMANEN?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-[10px] sm:text-xs bg-[#ff6b6b] border-2 border-black font-black px-2.5 py-1.5 hover:bg-black hover:text-white shadow-[2px_2px_0px_0px_#000]">DEL</button>
                                        </form>
                                    </div>
                                @else
                                    @if($event->status !== 'aktif' || ($event->quota - $event->registrations_count) <= 0)
                                        <button disabled class="text-[10px] sm:text-xs bg-gray-300 border-2 border-black text-gray-500 font-black px-3 py-2 cursor-not-allowed uppercase">PENUH</button>
                                    @else
                                        <form action="{{ route('events.register', $event->id) }}" method="POST" class="shrink-0">
                                            @csrf
                                            <button type="submit" class="text-[10px] sm:text-xs bg-black text-white hover:bg-[#00ffcc] hover:text-black border-2 border-black px-3 py-2 font-black uppercase shadow-[2px_2px_0px_0px_#000]">JOIN ↗</button>
                                        </form>
                                    @endif
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </main>

</body>
</html>