<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SIP-SMK Cabdin VII</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], }, colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 900: '#1e3a8a', 950: '#172554', } } } } }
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

                <div class="flex items-center gap-4">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-bold text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 font-medium">{{ Auth::user()->role === 'super_admin' ? 'Super Admin' : 'Admin Sekolah' }}</p>
                    </div>
                    <div class="h-8 w-px bg-slate-200 mx-1 hidden md:block"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-red-600 bg-red-50 border border-red-100 rounded-full hover:bg-red-600 hover:text-white transition-all shadow-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Keluar Sistem
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow pt-28 pb-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">

        <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-slate-200 mb-8 relative">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-brand-50 blur-2xl"></div>
            <div class="p-8 md:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
                <div class="flex items-center gap-5">
                    <div class="h-16 w-16 bg-brand-50 rounded-full flex items-center justify-center text-brand-600 shadow-inner shrink-0 border border-brand-100">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900">Selamat datang kembali!</h3>
                        <p class="text-slate-500 mt-1 font-medium">Sistem Informasi Terpadu Profil SMK Cabdin Wilayah VII</p>
                    </div>
                </div>
                <div class="shrink-0">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-brand-50 text-brand-700 border border-brand-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        Akses: {{ Auth::user()->role === 'super_admin' ? 'Super Admin Cabdin' : 'Admin Operator Sekolah' }}
                    </span>
                </div>
            </div>
        </div>

        @if(Auth::user()->role === 'super_admin')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="group bg-white rounded-3xl shadow-sm border border-slate-200 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                    <div class="w-14 h-14 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-600 mb-6 group-hover:scale-110 transition-transform relative z-10"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg></div>
                    <h4 class="text-xl font-bold text-slate-900 mb-2 relative z-10">Data Master Sekolah</h4>
                    <p class="text-sm text-slate-500 mb-8 leading-relaxed relative z-10">Kelola seluruh data identitas, akreditasi, dan tambah profil SMK baru di wilayah kerja Cabdin VII.</p>
                    <a href="{{ route('admin.sekolah.index') }}" class="inline-flex items-center justify-center w-full px-4 py-3 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-xl transition-colors shadow-md group-hover:shadow-lg relative z-10">Kelola Direktori Sekolah &rarr;</a>
                </div>
                
                <div class="group bg-white rounded-3xl shadow-sm border border-slate-200 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-6 group-hover:scale-110 transition-transform relative z-10"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div>
                    <h4 class="text-xl font-bold text-slate-900 mb-2 relative z-10">Manajemen Akun Operator</h4>
                    <p class="text-sm text-slate-500 mb-8 leading-relaxed relative z-10">Buat, pantau, dan atur hak akses akun bagi petugas admin di masing-masing sekolah.</p>
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center w-full px-4 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl transition-colors shadow-md group-hover:shadow-lg relative z-10">Kelola Akun Sekolah &rarr;</a>
                </div>
            </div>

            @php 
                $logs = \App\Models\ActivityLog::with('user')->orderBy('created_at', 'desc')->take(8)->get(); 
                
                $jml_negeri = \App\Models\School::where('status_sekolah', 'Negeri')->count();
                $jml_swasta = \App\Models\School::where('status_sekolah', 'Swasta')->count();
                
                $akred_A = \App\Models\School::where('akreditasi', 'A')->count();
                $akred_B = \App\Models\School::where('akreditasi', 'B')->count();
                $akred_C = \App\Models\School::where('akreditasi', 'C')->count();
                $akred_belum = \App\Models\School::whereNull('akreditasi')->orWhere('akreditasi', '')->orWhere('akreditasi', '-')->count();
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 flex flex-col">
                    <h3 class="text-sm font-black text-slate-900 mb-4 uppercase tracking-widest flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                        Persentase Status Sekolah
                    </h3>
                    <div class="relative flex-grow flex items-center justify-center p-4">
                        <canvas id="statusChart" class="max-h-64"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 flex flex-col">
                    <h3 class="text-sm font-black text-slate-900 mb-4 uppercase tracking-widest flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        Sebaran Akreditasi SMK
                    </h3>
                    <div class="relative flex-grow flex items-center justify-center p-4">
                        <canvas id="akreditasiChart" class="max-h-64"></canvas>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-blue-50/80 px-6 py-4 border-b border-blue-100 flex items-center justify-between">
                    <div class="flex items-center gap-3"><div class="p-2 bg-white text-blue-600 rounded-lg shadow-sm border border-blue-100"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg></div><h3 class="text-sm font-black text-slate-900 uppercase tracking-widest">Aktivitas Terkini</h3></div>
                    <span class="text-[10px] font-bold text-blue-700 bg-white border border-blue-200 px-3 py-1.5 rounded-lg shadow-sm flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span> LIVE LOG</span>
                </div>
                
                <div class="p-6 md:p-8">
                    @if(isset($logs) && count($logs) > 0)
                        <div class="relative border-l-2 border-slate-200 ml-3 md:ml-4 space-y-6">
                            @foreach($logs as $log)
                                <div class="relative pl-6 md:pl-8 group">
                                    <div class="absolute -left-[11px] top-2 flex items-center justify-center w-5 h-5 rounded-full border-4 border-white bg-blue-500 shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                                    <div class="p-4 md:p-5 rounded-2xl border border-slate-100 bg-white shadow-sm hover:shadow-md hover:border-blue-200 transition-all">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3 pb-3 border-b border-slate-50">
                                            <span class="font-black text-sm text-slate-800 flex items-center gap-2"><svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>{{ $log->school_name }}</span>
                                            <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200 whitespace-nowrap">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y - H:i') }} WIB</span>
                                        </div>
                                        <p class="text-xs text-slate-600 font-medium leading-relaxed flex items-center gap-2 flex-wrap">
                                            <span class="inline-flex items-center gap-1.5 font-bold text-blue-700 bg-blue-50 px-2 py-1 rounded-md text-[10px] uppercase tracking-widest border border-blue-100"><svg class="w-3 h-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>{{ $log->user->name ?? 'Sistem' }}</span> baru saja {{ strtolower($log->action) }}.
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-10 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200"><svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg><p class="text-sm font-bold text-slate-400">Belum ada aktivitas perubahan data dari sekolah.</p></div>
                    @endif
                </div>
            </div>

        @else
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-10 text-center max-w-3xl mx-auto relative overflow-hidden">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-40 h-40 rounded-full bg-emerald-50 blur-3xl"></div>
                <div class="relative z-10">
                    <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-500 mx-auto mb-6 border-4 border-emerald-100">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-3">Status Akun Terhubung</h4>
                    <p class="text-slate-500 font-medium mb-6">Anda saat ini terhubung sebagai pengelola data resmi untuk instansi:</p>
                    
                    <div class="inline-block bg-slate-50 border border-slate-200 rounded-2xl px-8 py-6 mb-10 shadow-inner text-center w-full md:w-auto relative">
                        <p class="text-xl font-extrabold text-brand-900">{{ Auth::user()->school->nama_sekolah ?? 'Belum terhubung ke instansi manapun' }}</p>
                        
                        @if(Auth::user()->school_id && Auth::user()->school->updated_at)
                            <div class="mt-4 flex items-center justify-center gap-1.5 text-xs font-bold text-slate-500 bg-white border border-slate-200 py-2 px-5 rounded-full w-max mx-auto shadow-sm">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Update Terakhir: {{ \Carbon\Carbon::parse(Auth::user()->school->updated_at)->format('d M Y - H:i') }} WIB
                            </div>
                        @endif
                    </div>

                    <div>
                        @if(Auth::user()->school_id)
                            <a href="{{ route('sekolah.edit', Auth::user()->school_id) }}" class="inline-flex items-center justify-center px-8 py-4 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-lg rounded-xl transition-colors shadow-md hover:shadow-lg hover:-translate-y-0.5">
                                Lengkapi / Update Profil Sekolah
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        @else
                            <span class="inline-flex items-center px-5 py-3 bg-red-50 text-red-600 font-bold text-sm rounded-xl border border-red-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Silakan hubungi Cabdin untuk menautkan akun Anda.
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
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

    @if(Auth::user()->role === 'super_admin')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        if(document.getElementById('statusChart')) {
            const ctxStatus = document.getElementById('statusChart').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: ['Negeri', 'Swasta'],
                    datasets: [{
                        data: [{{ $jml_negeri ?? 0 }}, {{ $jml_swasta ?? 0 }}],
                        backgroundColor: ['#10b981', '#f59e0b'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '65%',
                    plugins: { legend: { position: 'bottom', labels: { font: { family: "'Plus Jakarta Sans', sans-serif", weight: 'bold' } } } }
                }
            });

            const ctxAkred = document.getElementById('akreditasiChart').getContext('2d');
            new Chart(ctxAkred, {
                type: 'bar',
                data: {
                    labels: ['A', 'B', 'C', 'Belum/TT'],
                    datasets: [{
                        label: 'Jumlah Sekolah',
                        data: [{{ $akred_A ?? 0 }}, {{ $akred_B ?? 0 }}, {{ $akred_C ?? 0 }}, {{ $akred_belum ?? 0 }}],
                        backgroundColor: ['#3b82f6', '#8b5cf6', '#ec4899', '#94a3b8'],
                        borderRadius: 6, borderWidth: 0
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [4, 4] }, ticks: { precision: 0 } },
                        x: { grid: { display: false }, ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", weight: 'bold' } } }
                    }
                }
            });
        }
    </script>
    @endif

</body>
</html>