<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Akun Operator | SIP-SMK Cabdin VII</title>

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
                        <span class="text-emerald-600 font-bold text-sm leading-tight tracking-wide">Cabdin Wilayah VII</span>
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

        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <a href="{{ url('/dashboard') }}" class="text-emerald-600 hover:text-emerald-800 text-sm font-semibold mb-3 inline-flex items-center transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Dashboard
                </a>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    Manajemen Akun Operator
                </h1>
                <p class="text-slate-500 mt-2 font-medium">Kelola akses login untuk admin masing-masing sekolah.</p>
            </div>
            
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Buatkan Akun Sekolah
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="font-semibold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm border-2 border-slate-300 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-100 border-b-4 border-slate-300 font-sans">
                        <tr>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider border-r-2 border-slate-300 w-1/4">Nama Operator</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider border-r-2 border-slate-300 w-1/4">Email Login</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider border-r-2 border-slate-300 w-1/3">Sekolah yang Dikelola</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-700 uppercase tracking-wider text-center w-auto">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-slate-300">
                        @forelse($users as $user)
                        <tr class="hover:bg-emerald-50/50 transition-colors even:bg-slate-50">
                            <td class="px-6 py-4 border-r-2 border-slate-300">
                                <div class="font-bold text-slate-900 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 text-sm font-black shrink-0 border border-emerald-200 shadow-sm">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="tracking-tight">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 border-r-2 border-slate-300 text-sm font-semibold text-slate-600 italic">
                                {{ $user->email }}
                            </td>
                            <td class="px-6 py-4 border-r-2 border-slate-300">
                                @if($user->school)
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                                        <span class="font-extrabold text-emerald-800 text-sm">{{ $user->school->nama_sekolah }}</span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-rose-50 text-rose-600 border border-rose-100 shadow-sm">
                                        Tidak tertaut
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center items-center">
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mencabut akses dan menghapus akun operator ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-rose-50 text-rose-600 border border-rose-200 rounded-xl text-xs font-bold hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"></path></svg>
                                            Cabut Akses
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-20 text-center bg-white">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 border-2 border-dashed border-slate-300">
                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900">Belum Ada Akun Terdaftar</h3>
                                <p class="text-slate-500 mt-2 max-w-sm mx-auto">Silakan klik tombol "Buatkan Akun Sekolah" di bagian atas untuk memberikan akses kelola profil kepada operator sekolah.</p>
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