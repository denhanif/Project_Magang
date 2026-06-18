<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori SMK | Cabdin Wilayah VII</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], },
                    colors: {
                        brand: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a', 950: '#172554', }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo-jateng.png') }}" alt="Logo Provinsi Jawa Tengah" class="h-10 w-auto drop-shadow-sm">
                    <div class="flex flex-col">
                        <span class="font-extrabold text-xl tracking-tight text-slate-900 leading-none">SIP-SMK</span>
                        <span class="text-brand-600 font-bold text-sm leading-tight tracking-wide">Cabdin Wilayah VII</span>
                    </div>
                </div>
                <div>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-slate-900 rounded-full hover:bg-slate-800 transition-colors shadow-sm">Dashboard Saya &rarr;</a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-full hover:bg-slate-50 hover:text-brand-600 transition-all shadow-sm">Masuk Portal</a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="relative bg-brand-950 overflow-hidden pt-32 pb-20 lg:pt-40 lg:pb-28">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-1/2 -right-1/4 w-96 h-96 bg-brand-600 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
            <div class="absolute -bottom-1/2 -left-1/4 w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHBhdGggZD0iTTAgMGg0MHY0MEgweiIgZmlsbD0ibm9uZSIvPjxwYXRoIGQ9Ik0wIDM5LjVoNDBNMzkuNSAwdi00MCIgc3Ryb2tlPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMDUpIiBzdHJva2Utd2lkdGg9IjEiLz48L3N2Zz4=')] opacity-30"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <span class="inline-block py-1 px-3 rounded-full bg-brand-800/50 border border-brand-700 text-brand-100 text-xs font-bold tracking-wider uppercase mb-6 backdrop-blur-sm">
                Direktori Resmi
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight mb-6 leading-tight">
                Pusat Informasi SMK <br class="hidden md:block" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">Surakarta & Sukoharjo</span>
            </h1>
            <p class="mt-4 max-w-2xl text-lg text-brand-100 mx-auto font-medium mb-10">
                Sistem Informasi Terpadu Profil Sekolah Menengah Kejuruan di bawah naungan Cabang Dinas Pendidikan Wilayah VII Provinsi Jawa Tengah.
            </p>

            <div class="max-w-3xl mx-auto">
                <form action="{{ url('/') }}" method="GET" class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-6 w-6 text-slate-400 group-focus-within:text-brand-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama sekolah, NPSN, atau wilayah..." class="block w-full pl-12 pr-32 py-4 bg-white/95 backdrop-blur-sm border-2 border-transparent rounded-full text-slate-900 placeholder-slate-500 focus:outline-none focus:border-brand-400 focus:ring-4 focus:ring-brand-500/20 shadow-xl transition-all sm:text-lg font-semibold">
                    <button type="submit" class="absolute right-2 top-2 bottom-2 px-6 md:px-8 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-full transition-all shadow-md">
                        Cari Data
                    </button>
                </form>
                
                @if(request()->has('search') && request('search') != '')
                    <div class="mt-4 text-sm text-brand-100 bg-slate-900/50 inline-block px-4 py-2 rounded-full backdrop-blur-md border border-slate-700">
                        Menampilkan hasil untuk: <span class="font-bold text-white">"{{ request('search') }}"</span>
                        <a href="{{ url('/') }}" class="ml-2 text-emerald-400 hover:text-emerald-300 font-bold underline decoration-emerald-400/30 underline-offset-2">Reset Ulang</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @forelse ($schools as $school)
                <div class="group bg-white rounded-3xl shadow-md hover:shadow-2xl border-2 border-slate-200 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1.5 relative">
                    
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-500 to-emerald-400"></div>

                    <div class="p-6 md:p-8 flex-grow mt-2">
                        <div class="flex justify-between items-start mb-6 gap-4">
                            <h3 class="text-2xl font-extrabold text-slate-900 group-hover:text-brand-600 transition-colors leading-tight">
                                {{ $school->nama_sekolah }}
                            </h3>
                            <span class="shrink-0 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest rounded-lg border-2 
                                {{ $school->status_sekolah == 'Negeri' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                {{ $school->status_sekolah }}
                            </span>
                        </div>
                        
                        <ul class="space-y-4">
                            <li class="flex items-start text-sm">
                                <div class="p-1.5 bg-brand-50 rounded-md text-brand-600 mr-3 shrink-0 border border-brand-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                </div>
                                <div class="mt-1"><span class="font-extrabold text-slate-800">NPSN:</span> <span class="font-semibold text-slate-600">{{ $school->npsn }}</span></div>
                            </li>
                            <li class="flex items-start text-sm">
                                <div class="p-1.5 bg-brand-50 rounded-md text-brand-600 mr-3 shrink-0 border border-brand-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                </div>
                                <div class="mt-1"><span class="font-extrabold text-slate-800">Akreditasi:</span> <span class="font-black text-brand-600 ml-1 text-base">{{ $school->akreditasi ?? '-' }}</span></div>
                            </li>
                            <li class="flex items-start text-sm">
                                <div class="p-1.5 bg-brand-50 rounded-md text-brand-600 mr-3 shrink-0 border border-brand-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div class="line-clamp-2 mt-1 text-slate-600 font-medium leading-relaxed" title="{{ $school->alamat_lengkap }}">{{ $school->alamat_lengkap ?? 'Data alamat belum tersedia' }}</div>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="px-6 py-5 bg-slate-50 border-t-2 border-slate-100 flex justify-between items-center mt-auto">
                        <div class="flex items-center gap-5">
                            <div class="flex items-center text-sm font-extrabold text-slate-700" title="Total Siswa">
                                <svg class="w-5 h-5 mr-1.5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                {{ number_format($school->total_siswa, 0, ',', '.') }}
                            </div>
                            <div class="flex items-center text-sm font-extrabold text-slate-700" title="Jumlah Guru">
                                <svg class="w-5 h-5 mr-1.5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                {{ number_format($school->jumlah_guru, 0, ',', '.') }}
                            </div>
                        </div>
                        
                        <a href="{{ route('sekolah.show', $school->id) }}" class="inline-flex items-center px-4 py-2 bg-brand-600 text-white text-sm font-bold rounded-xl hover:bg-brand-700 shadow-md transition-all group-hover:shadow-lg">
                            Lihat Profil 
                            <svg class="w-4 h-4 ml-1.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 px-6 text-center bg-white rounded-3xl border-2 border-dashed border-slate-300">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-100 mb-5 border border-slate-200">
                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-extrabold text-slate-900 mb-2">Belum Ada Data Sekolah</h3>
                    <p class="text-slate-500 font-medium max-w-md mx-auto">Sistem direktori masih kosong. Silakan masuk sebagai Super Admin (Cabdin) untuk mendaftarkan data master SMK baru.</p>
                </div>
            @endforelse

        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-center md:text-left flex items-center gap-3">
                <img src="{{ asset('logo-jateng.png') }}" alt="Logo Jateng" class="h-8 w-auto opacity-80 grayscale">
                <div>
                    <p class="text-sm font-semibold text-slate-900">SIP-SMK Cabang Dinas Pendidikan Wilayah VII</p>
                    <p class="text-xs text-slate-500 mt-0.5">Dikelola oleh Pemerintah Provinsi Jawa Tengah</p>
                </div>
            </div>
            <div class="text-sm text-slate-400 font-medium">
                &copy; {{ date('Y') }} Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

</body>
</html>