<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil {{ $school->nama_sekolah }} | SIP-SMK Cabdin VII</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], }, colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 900: '#1e3a8a', 950: '#172554', } } } } }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen selection:bg-blue-100 selection:text-blue-900">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-lg border-b border-slate-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo-jateng.png') }}" alt="Logo" class="h-9 w-auto">
                <div class="flex flex-col">
                    <span class="font-bold text-lg tracking-tight text-slate-900 leading-none">SIP-SMK</span>
                    <span class="text-blue-600 font-semibold text-[10px] uppercase tracking-widest leading-tight">Cabdin Wilayah VII</span>
                </div>
            </div>
            <div>
                @auth 
                    <div class="flex items-center gap-4">
                        <p class="text-sm font-bold text-slate-900 hidden md:block">{{ Auth::user()->name }}</p>
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-sm font-semibold text-white bg-slate-900 rounded-full hover:bg-slate-800 transition-all shadow-sm">Dashboard Saya</a>
                    </div>
                @else 
                    <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-full hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">Masuk Portal</a> 
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 pt-32 pb-24 border-b-4 border-blue-500 overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <a href="{{ url('/') }}" class="inline-flex items-center text-slate-400 hover:text-white text-sm font-medium transition-colors mb-8 group">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Direktori
            </a>

            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-8">
                <div class="flex flex-col md:flex-row items-start gap-6 w-full">
                    <div class="w-24 h-24 md:w-32 md:h-32 bg-white rounded-2xl shadow-lg p-2 border border-slate-100 shrink-0 flex items-center justify-center overflow-hidden">
                        @if($school->logo) <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo" class="w-full h-full object-contain">
                        @else <span class="text-slate-300 text-xs font-bold">Tanpa Logo</span> @endif
                    </div>
                    
                    <div class="flex-grow">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest rounded bg-white/10 text-white border border-white/20 backdrop-blur-sm">{{ $school->status_sekolah }}</span>
                        </div>
                        <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-4 leading-tight">{{ $school->nama_sekolah }}</h1>
                        
                        <div class="flex flex-wrap items-center gap-4 text-sm">
                            <div class="flex items-center gap-2 text-slate-300"><span class="font-medium">NPSN</span><span class="font-bold text-white bg-slate-800 px-3 py-1 rounded border border-slate-700">{{ $school->npsn }}</span></div>
                            @if($school->nss)
                                <div class="hidden md:block w-1.5 h-1.5 bg-slate-600 rounded-full"></div>
                                <div class="flex items-center gap-2 text-slate-300"><span class="font-medium">NSS</span><span class="font-bold text-white bg-slate-800 px-3 py-1 rounded border border-slate-700">{{ $school->nss }}</span></div>
                            @endif
                        </div>

                        <!-- BADGE LAST UPDATE -->
                        <div class="mt-5 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-800/50 border border-slate-700 backdrop-blur-sm text-slate-300 text-xs font-medium">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Data Terakhir Diperbarui: <span class="font-bold text-white">{{ \Carbon\Carbon::parse($school->updated_at)->format('d M Y - H:i') }} WIB</span>
                        </div>
                    </div>
                </div>
                
                <div class="shrink-0 flex flex-col items-center md:items-end">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Akreditasi</span>
                    <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl border border-slate-700 bg-slate-800/50 backdrop-blur-md flex items-center justify-center shadow-inner">
                        <span class="text-3xl md:text-5xl font-black text-white">{{ $school->akreditasi ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN LAYOUT -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 lg:grid-cols-12 gap-8 relative z-20 -mt-10">
        <!-- KOLOM KIRI -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 md:p-8">
                    <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-2 border-b-2 border-slate-100 pb-4"><svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>Visi, Misi & Moto</h3>
                    <div class="space-y-6">
                        @if($school->visi) <div><p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2 flex items-center gap-1.5"><div class="w-1.5 h-1.5 bg-blue-500 rounded-full"></div> Visi Sekolah</p><blockquote class="pl-5 border-l-4 border-blue-500 text-slate-800 italic font-bold text-lg md:text-xl leading-relaxed bg-blue-50/40 py-4 pr-4 rounded-r-xl shadow-sm">"{{ $school->visi }}"</blockquote></div> @endif
                        @if($school->misi) <div class="pt-2"><p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2 flex items-center gap-1.5"><div class="w-1.5 h-1.5 bg-slate-500 rounded-full"></div> Misi Sekolah</p><div class="bg-slate-50 border border-slate-200 p-5 rounded-xl shadow-sm"><p class="text-slate-700 text-sm md:text-base leading-relaxed whitespace-pre-line font-medium">{{ $school->misi }}</p></div></div> @endif
                        @if($school->moto) <div class="pt-2"><span class="inline-flex items-center px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-black shadow-md border border-blue-700 transform hover:-translate-y-0.5 transition-transform"># {{ $school->moto }}</span></div> @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 md:p-8">
                    <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-2 border-b-2 border-slate-100 pb-4"><svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>Daftar Jurusan & Kurikulum</h3>
                    @if(is_array($school->jurusan_kurikulum) && count($school->jurusan_kurikulum) > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($school->jurusan_kurikulum as $jur)
                                <div class="p-5 rounded-xl border border-slate-200 bg-white border-l-4 border-l-purple-500 hover:shadow-md transition-all group flex flex-col justify-between h-full">
                                    <h4 class="text-slate-900 font-bold text-base mb-4 group-hover:text-purple-700 transition-colors leading-snug">{{ $jur['nama'] ?? 'Jurusan Tidak Diketahui' }}</h4>
                                    <div class="mt-auto"><span class="inline-flex px-3 py-1 bg-purple-50 text-purple-700 border border-purple-100 rounded-lg text-[10px] font-black uppercase tracking-wider">{{ $jur['kurikulum'] ?? 'Belum Diatur' }}</span></div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-8 px-4 bg-slate-50 text-slate-500 text-sm font-medium text-center rounded-xl border-2 border-dashed border-slate-300">Data program keahlian belum diperbarui.</div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col"><div class="bg-emerald-50 border-b border-emerald-100 p-4 flex items-center gap-2"><div class="p-2 bg-emerald-100 rounded-lg text-emerald-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg></div><h3 class="font-black text-slate-900 uppercase tracking-wide text-sm">Fasilitas Utama</h3></div><div class="p-6 grow"><p class="text-slate-700 text-sm font-medium leading-relaxed whitespace-pre-line">{{ $school->fasilitas_utama ?? 'Belum ada data fasilitas.' }}</p></div></div>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col"><div class="bg-amber-50 border-b border-amber-100 p-4 flex items-center gap-2"><div class="p-2 bg-amber-100 rounded-lg text-amber-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg></div><h3 class="font-black text-slate-900 uppercase tracking-wide text-sm">Prestasi Unggulan</h3></div><div class="p-6 grow"><p class="text-slate-700 text-sm font-medium leading-relaxed whitespace-pre-line">{{ $school->prestasi ?? 'Belum ada data prestasi.' }}</p></div></div>
            </div>
        </div>

        <!-- KOLOM KANAN -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-sm font-black text-slate-900 mb-5 uppercase tracking-widest flex items-center gap-2"><svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>Statistik SDM</h3>
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 text-center mb-4"><p class="text-4xl font-black text-blue-700">{{ number_format($school->total_siswa, 0, ',', '.') }}</p><p class="text-[10px] font-black uppercase tracking-widest text-blue-500 mt-1">Total Siswa</p></div>
                <div class="grid grid-cols-2 gap-3 mb-5"><div class="bg-white border border-slate-200 rounded-xl p-3 text-center shadow-sm"><p class="text-xl font-bold text-slate-800">{{ number_format($school->siswa_laki, 0, ',', '.') }}</p><p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">Laki-laki</p></div><div class="bg-white border border-slate-200 rounded-xl p-3 text-center shadow-sm"><p class="text-xl font-bold text-slate-800">{{ number_format($school->siswa_perempuan, 0, ',', '.') }}</p><p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">Perempuan</p></div></div>
                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-center"><div><p class="text-2xl font-black text-slate-900">{{ number_format($school->jumlah_guru, 0, ',', '.') }}</p><p class="text-[10px] font-bold text-slate-500 uppercase mt-0.5">Guru Pendidik</p></div><div><p class="text-2xl font-black text-slate-900">{{ number_format($school->jumlah_tendik, 0, ',', '.') }}</p><p class="text-[10px] font-bold text-slate-500 uppercase mt-0.5">Tata Usaha</p></div></div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-amber-50 px-6 py-4 border-b border-amber-100 flex items-center gap-2"><div class="p-1.5 bg-amber-200 rounded-md text-amber-700"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div><h3 class="text-sm font-black text-amber-900 uppercase tracking-wider">Struktur Pimpinan</h3></div>
                <div class="p-5 space-y-3">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden"><div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-400"></div><p class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-1">Kepala Sekolah</p><p class="font-bold text-sm text-slate-900">{{ $school->nama_kepsek ?? 'Belum Diisi' }}</p>@if($school->nip_kepsek)<p class="text-[11px] text-slate-500 mt-1 font-mono font-medium">NIP. {{ $school->nip_kepsek }}</p>@endif</div>
                    @if($school->wakasek_kurikulum)<div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow"><p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Waka Kurikulum</p><p class="font-bold text-sm text-slate-800">{{ $school->wakasek_kurikulum }}</p>@if($school->nip_wakasek_kurikulum)<p class="text-[11px] text-slate-500 mt-0.5 font-mono">NIP. {{ $school->nip_wakasek_kurikulum }}</p>@endif</div>@endif
                    @if($school->wakasek_kesiswaan)<div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow"><p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Waka Kesiswaan</p><p class="font-bold text-sm text-slate-800">{{ $school->wakasek_kesiswaan }}</p>@if($school->nip_wakasek_kesiswaan)<p class="text-[11px] text-slate-500 mt-0.5 font-mono">NIP. {{ $school->nip_wakasek_kesiswaan }}</p>@endif</div>@endif
                    @if($school->wakasek_sarpras)<div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow"><p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Waka Sarana Prasarana</p><p class="font-bold text-sm text-slate-800">{{ $school->wakasek_sarpras }}</p>@if($school->nip_wakasek_sarpras)<p class="text-[11px] text-slate-500 mt-0.5 font-mono">NIP. {{ $school->nip_wakasek_sarpras }}</p>@endif</div>@endif
                    @if($school->wakasek_humas)<div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow"><p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Waka Humas / Hubin</p><p class="font-bold text-sm text-slate-800">{{ $school->wakasek_humas }}</p>@if($school->nip_wakasek_humas)<p class="text-[11px] text-slate-500 mt-0.5 font-mono">NIP. {{ $school->nip_wakasek_humas }}</p>@endif</div>@endif
                    @if($school->nama_operator)<div class="bg-slate-50 p-4 rounded-xl border border-slate-200 shadow-sm mt-4 relative overflow-hidden"><p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Operator Dapodik / Sekolah</p><div class="flex items-center justify-between gap-2 mt-2"><p class="font-bold text-sm text-slate-900 truncate">{{ $school->nama_operator }}</p>@if($school->kontak_operator)<a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $school->kontak_operator) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-lg border border-emerald-200 hover:bg-emerald-600 hover:text-white transition-colors shrink-0"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.305-.88-.653-1.473-1.46-1.646-1.758-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.4-.272.322-1.04 1.015-1.04 2.476 0 1.46 1.065 2.872 1.213 3.07.149.198 2.096 3.2 5.077 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>Chat WA</a>@endif</div></div>@endif
                </div>
            </div>

            <div class="bg-slate-900 rounded-2xl shadow-lg border border-slate-800 p-8 text-slate-300 relative overflow-hidden">
                <div class="absolute -right-4 -bottom-4 opacity-10"><svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16.42v3.536a1 1 0 01-.93.998c-7.06.452-13.684-4.992-14.135-12.052a1 1 0 01.998-.93h3.535a1 1 0 01.986.836c.148 1.15.42 2.27.805 3.336a1 1 0 01-.252 1.054l-1.895 1.894a15.485 15.485 0 006.182 6.18l1.894-1.894a1 1 0 011.054-.252c1.067.385 2.186.657 3.336.805a1 1 0 01.836.985z"></path></svg></div>
                <h3 class="text-sm font-black text-white mb-6 uppercase tracking-wider relative z-10">Informasi Kontak</h3>
                <div class="space-y-6 relative z-10">
                    <div class="flex gap-4"><div class="shrink-0 mt-0.5 text-slate-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div><div><p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Alamat Lengkap</p><p class="text-sm text-slate-200 leading-relaxed font-medium">{{ $school->alamat_lengkap ?? '-' }}</p></div></div>
                    <div class="flex gap-4 pt-5 border-t border-slate-800"><div class="shrink-0 mt-0.5 text-slate-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div><div class="w-full"><p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Telepon & Email</p><p class="text-base text-white font-bold mb-1">{{ $school->telepon ?? '-' }}</p><p class="text-xs text-slate-400 truncate w-full">{{ $school->email ?? '-' }}</p></div></div>
                    @if($school->website)<div class="pt-5 mt-2 border-t border-slate-800"><a href="{{ $school->website }}" target="_blank" class="flex items-center justify-center w-full py-3 px-4 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-xl shadow-lg transition-colors gap-2">Kunjungi Website <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg></a></div>@endif
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3"><img src="{{ asset('logo-jateng.png') }}" alt="Logo Jateng" class="h-8 w-auto opacity-70 grayscale"><div><p class="text-sm font-bold text-slate-800">SIP-SMK Cabang Dinas Pendidikan Wilayah VII</p><p class="text-[11px] font-medium text-slate-500 mt-0.5">Dikelola oleh Pemerintah Provinsi Jawa Tengah</p></div></div>
            <div class="text-[11px] text-slate-400 font-medium">&copy; {{ date('Y') }} Hak Cipta Dilindungi.</div>
        </div>
    </footer>
</body>
</html>