<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Master SMK | SIP-SMK Cabdin VII</title>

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

    <!-- NAVBAR -->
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

                <div class="flex items-center gap-4">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-bold text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 font-medium">Super Admin</p>
                    </div>
                    <div class="h-8 w-px bg-slate-200 mx-1 hidden md:block"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-rose-600 bg-rose-50 border border-rose-100 rounded-full hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Keluar Sistem
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow pt-28 pb-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">

        <div class="mb-6">
            <a href="{{ url('/dashboard') }}" class="text-brand-600 hover:text-brand-800 text-sm font-semibold mb-3 inline-flex items-center transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
                <svg class="w-8 h-8 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Data Master Sekolah
            </h1>
            <p class="text-slate-500 mt-1 font-medium">Manajemen profil dan informasi SMK di wilayah kerja Cabdin VII.</p>
        </div>

        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
            <!-- Kolom Pencarian -->
            <div class="w-full md:w-1/2 lg:w-2/5">
                <form action="{{ route('admin.sekolah.index') }}" method="GET" class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400 group-focus-within:text-brand-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama sekolah, NPSN..." class="block w-full pl-10 pr-24 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all text-sm font-medium">
                    <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 px-4 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold rounded-lg text-xs transition-colors shadow-sm">
                        Cari
                    </button>
                </form>
                @if(request()->has('search') && request('search') != '')
                    <div class="mt-2 ml-1 text-xs text-slate-500">
                        Hasil pencarian: <span class="font-bold text-slate-800">"{{ request('search') }}"</span>
                        <a href="{{ route('admin.sekolah.index') }}" class="ml-2 text-rose-500 hover:text-rose-700 font-semibold underline">Reset</a>
                    </div>
                @endif
            </div>

            <!-- TOMBOL AKSI: CETAK PDF & TAMBAH SEKOLAH -->
            <div class="flex items-center gap-3 w-full md:w-auto shrink-0 mt-4 md:mt-0">
                <a href="{{ route('admin.sekolah.export_pdf') }}" target="_blank" class="inline-flex items-center justify-center px-5 py-2.5 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-bold rounded-xl border border-rose-200 shadow-sm hover:shadow-md transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Cetak PDF
                </a>
                
                <a href="{{ route('admin.sekolah.create') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Sekolah
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="font-semibold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-300 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-100 border-b-2 border-slate-300">
                        <tr>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider border-r border-slate-200">Nama Sekolah</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider border-r border-slate-200">NPSN</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider border-r border-slate-200">Status</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider border-r border-slate-200">Terakhir Update</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider text-center">Aksi Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($schools as $school)
                        <tr class="hover:bg-brand-50/60 transition-colors even:bg-slate-50">
                            <td class="px-6 py-4 border-r border-slate-200">
                                <div class="font-bold text-slate-900 text-base">{{ $school->nama_sekolah }}</div>
                                <div class="text-xs text-slate-500 mt-1 truncate max-w-xs" title="{{ $school->alamat_lengkap }}">{{ $school->alamat_lengkap ?? 'Alamat belum diisi' }}</div>
                            </td>
                            <td class="px-6 py-4 font-mono text-sm text-slate-700 font-bold border-r border-slate-200 bg-slate-50/50">
                                {{ $school->npsn }}
                            </td>
                            <td class="px-6 py-4 border-r border-slate-200">
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full border {{ $school->status_sekolah == 'Negeri' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    {{ $school->status_sekolah ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 border-r border-slate-200">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white border border-slate-200 rounded-md shadow-sm">
                                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-xs font-bold text-slate-600">{{ \Carbon\Carbon::parse($school->updated_at)->format('d M Y - H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center items-center gap-2">
                                    <a href="{{ route('sekolah.edit', $school->id) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-600 border border-amber-200 rounded-lg text-xs font-bold hover:bg-amber-100 hover:text-amber-700 transition-colors shadow-sm">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('admin.sekolah.destroy', $school->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data sekolah ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-rose-50 text-rose-600 border border-rose-200 rounded-lg text-xs font-bold hover:bg-rose-100 hover:text-rose-700 transition-colors shadow-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <p class="text-slate-500 font-medium text-lg">Pencarian Tidak Ditemukan</p>
                                <p class="text-sm text-slate-400 mt-1">Kami tidak dapat menemukan sekolah dengan kata kunci tersebut.</p>
                                @if(request('search'))
                                    <a href="{{ route('admin.sekolah.index') }}" class="mt-4 inline-block px-4 py-2 bg-slate-100 text-slate-700 font-semibold rounded-lg hover:bg-slate-200 transition-colors text-sm">Tampilkan Semua Data</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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