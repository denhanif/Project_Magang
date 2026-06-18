<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil {{ $school->nama_sekolah }} | SIP-SMK Cabdin VII</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], }, colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 900: '#1e3a8a', 950: '#172554', } } } } }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-lg border-b border-slate-200 transition-all duration-300 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo-jateng.png') }}" alt="Logo" class="h-9 w-auto">
                <div class="flex flex-col">
                    <span class="font-bold text-lg tracking-tight text-slate-900 leading-none">SIP-SMK</span>
                    <span class="text-blue-600 font-semibold text-[10px] uppercase tracking-widest leading-tight">Cabdin Wilayah VII</span>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <p class="text-sm font-bold text-slate-900 hidden md:block">{{ Auth::user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="px-5 py-2 text-xs font-bold text-rose-600 bg-white border border-slate-300 rounded-full hover:bg-rose-50 transition-all shadow-sm">Keluar</button></form>
            </div>
        </div>
    </nav>

    <main class="flex-grow pt-28 pb-16 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
        <div class="mb-8 flex flex-col md:flex-row justify-between gap-4">
            <div>
                <a href="{{ auth()->user()->role === 'super_admin' ? route('admin.sekolah.index') : url('/dashboard') }}" class="text-brand-600 font-bold mb-2 block flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
                <h1 class="text-3xl font-black text-slate-900">Update Profil Sekolah</h1>
                <p class="text-brand-700 mt-2 font-bold text-lg bg-brand-50 inline-block px-4 py-1.5 rounded-lg border-2 border-brand-200">{{ $school->nama_sekolah }}</p>
            </div>
            <button type="submit" form="editForm" class="px-8 py-3 bg-brand-600 text-white font-black rounded-xl shadow-md border-2 border-brand-700 hover:bg-brand-700 transition-all hover:-translate-y-0.5">
                Simpan Perubahan
            </button>
        </div>

        @if(session('success')) 
            <div class="mb-6 bg-emerald-50 text-emerald-700 px-5 py-4 rounded-xl border-2 border-emerald-200 font-bold text-sm shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div> 
        @endif

        <form id="editForm" action="{{ route('sekolah.update', $school->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf @method('PUT')

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2 h-full bg-blue-500"></div>
                <h3 class="text-xl font-black text-slate-900 mb-6 border-b-2 border-slate-100 pb-4 flex items-center gap-2">
                    <div class="p-2 bg-blue-50 text-blue-600 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg></div>
                    1. Identitas Utama & Legalitas
                </h3>

                @if(auth()->user()->role !== 'super_admin')
                    <div class="mb-5 text-xs font-bold text-amber-600 bg-amber-50 p-4 rounded-xl border-2 border-amber-200 flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Beberapa data utama dikunci dan hanya dapat diubah oleh Cabdin (Super Admin) untuk menjaga validitas data master.
                    </div>
                @endif
                
                <div class="mb-6 flex gap-5 bg-blue-50/50 p-5 rounded-2xl border-2 border-blue-100 items-center">
                    @if($school->logo) 
                        <img src="{{ asset('storage/' . $school->logo) }}" class="w-24 h-24 object-contain border-2 border-slate-300 rounded-xl p-2 bg-white shadow-sm shrink-0"> 
                    @else 
                        <div class="w-24 h-24 bg-white border-2 border-dashed border-slate-300 rounded-xl flex items-center justify-center text-slate-400 font-bold text-xs text-center shrink-0">Upload<br>Logo</div> 
                    @endif
                    
                    <div class="w-full">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Upload Logo Sekolah Baru</label>
                        <input type="file" name="logo" accept="image/*" class="block w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl text-sm font-bold text-slate-700 cursor-pointer focus:outline-none focus:border-blue-500 shadow-sm transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Sekolah *</label>
                        <input type="text" name="nama_sekolah" value="{{ $school->nama_sekolah }}" {{ auth()->user()->role !== 'super_admin' ? 'readonly' : 'required' }} class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold focus:border-blue-500 focus:outline-none transition-colors {{ auth()->user()->role !== 'super_admin' ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-slate-50 hover:bg-white' }}">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Status *</label>
                        @if(auth()->user()->role !== 'super_admin')
                            <input type="hidden" name="status_sekolah" value="{{ $school->status_sekolah }}">
                            <input type="text" value="{{ $school->status_sekolah }}" readonly class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold bg-slate-100 text-slate-500 cursor-not-allowed focus:outline-none">
                        @else
                            <select name="status_sekolah" required class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold focus:border-blue-500 focus:outline-none bg-slate-50 hover:bg-white transition-colors">
                                <option value="Negeri" {{ $school->status_sekolah == 'Negeri' ? 'selected' : '' }}>Negeri</option>
                                <option value="Swasta" {{ $school->status_sekolah == 'Swasta' ? 'selected' : '' }}>Swasta</option>
                            </select>
                        @endif
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">NPSN *</label>
                        <input type="text" name="npsn" value="{{ $school->npsn }}" {{ auth()->user()->role !== 'super_admin' ? 'readonly' : 'required' }} class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold focus:border-blue-500 focus:outline-none transition-colors {{ auth()->user()->role !== 'super_admin' ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-slate-50 hover:bg-white' }}">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">NSS (Nomor Statistik Sekolah)</label>
                        <input type="text" name="nss" value="{{ $school->nss }}" {{ auth()->user()->role !== 'super_admin' ? 'readonly' : '' }} placeholder="Masukkan NSS" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold focus:border-blue-500 focus:outline-none transition-colors {{ auth()->user()->role !== 'super_admin' ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-slate-50 hover:bg-white' }}">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Akreditasi</label>
                            <input type="text" name="akreditasi" value="{{ $school->akreditasi }}" {{ auth()->user()->role !== 'super_admin' ? 'readonly' : '' }} placeholder="A/B/C" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-black text-center focus:border-blue-500 focus:outline-none transition-colors {{ auth()->user()->role !== 'super_admin' ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-slate-50 hover:bg-white' }}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tahun Berdiri</label>
                            <input type="text" name="tahun_berdiri" value="{{ $school->tahun_berdiri }}" placeholder="Tahun" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold text-center focus:border-blue-500 focus:outline-none bg-slate-50 hover:bg-white transition-colors">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2 h-full bg-emerald-500"></div>
                <h3 class="text-xl font-black text-slate-900 mb-6 border-b-2 border-slate-100 pb-4 flex items-center gap-2">
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
                    2. Kontak & Lokasi
                </h3>
                <div class="space-y-6">
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Alamat Lengkap</label><textarea name="alamat_lengkap" rows="2" placeholder="Nama Jalan, Kelurahan, Kecamatan..." class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-emerald-500 focus:outline-none hover:bg-white transition-colors">{{ $school->alamat_lengkap }}</textarea></div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Telepon Sekolah</label><input type="text" name="telepon" value="{{ $school->telepon }}" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-emerald-500 focus:outline-none hover:bg-white transition-colors"></div>
                        <div><label class="block text-xs font-bold text-emerald-600 uppercase mb-2">WhatsApp Aktif</label><input type="text" name="whatsapp" value="{{ $school->whatsapp }}" class="w-full py-3 px-4 bg-emerald-50 border-2 border-emerald-400 rounded-xl text-emerald-900 font-black focus:border-emerald-500 focus:outline-none hover:bg-white transition-colors"></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email Resmi</label><input type="email" name="email" value="{{ $school->email }}" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-emerald-500 focus:outline-none hover:bg-white transition-colors"></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Website URL</label><input type="text" name="website" value="{{ $school->website }}" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-emerald-500 focus:outline-none hover:bg-white transition-colors"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2 h-full bg-amber-400"></div>
                <h3 class="text-xl font-black text-slate-900 mb-6 border-b-2 border-slate-100 pb-4 flex items-center gap-2">
                    <div class="p-2 bg-amber-50 text-amber-500 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div>
                    3. Struktur Pimpinan & Data SDM
                </h3>
                
                <div class="grid grid-cols-2 gap-5 mb-8 pb-8 border-b-2 border-slate-100">
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kepala Sekolah</label><input type="text" name="nama_kepsek" value="{{ $school->nama_kepsek }}" placeholder="Nama Lengkap & Gelar" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold focus:border-amber-500 focus:outline-none bg-slate-50"></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">NIP Kepala Sekolah</label><input type="text" name="nip_kepsek" value="{{ $school->nip_kepsek }}" placeholder="Nomor NIP" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold focus:border-amber-500 focus:outline-none bg-slate-50"></div>
                </div>

                <h4 class="text-sm font-black text-amber-600 uppercase tracking-widest mb-5">Jajaran Wakil Kepala Sekolah (Wakasek)</h4>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8 pb-8 border-b-2 border-slate-100">
                    <div class="p-6 bg-amber-50/40 border-2 border-amber-200 rounded-2xl shadow-sm">
                        <h5 class="text-xs font-black text-amber-700 uppercase tracking-widest mb-4 pb-3 border-b-2 border-amber-200">Bidang Kurikulum</h5>
                        <input type="text" name="wakasek_kurikulum" value="{{ $school->wakasek_kurikulum }}" placeholder="Nama Lengkap" class="w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl font-bold text-sm mb-3 focus:border-amber-500 focus:outline-none">
                        <input type="text" name="nip_wakasek_kurikulum" value="{{ $school->nip_wakasek_kurikulum }}" placeholder="Nomor NIP" class="w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl font-bold text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div class="p-6 bg-amber-50/40 border-2 border-amber-200 rounded-2xl shadow-sm">
                        <h5 class="text-xs font-black text-amber-700 uppercase tracking-widest mb-4 pb-3 border-b-2 border-amber-200">Bidang Kesiswaan</h5>
                        <input type="text" name="wakasek_kesiswaan" value="{{ $school->wakasek_kesiswaan }}" placeholder="Nama Lengkap" class="w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl font-bold text-sm mb-3 focus:border-amber-500 focus:outline-none">
                        <input type="text" name="nip_wakasek_kesiswaan" value="{{ $school->nip_wakasek_kesiswaan }}" placeholder="Nomor NIP" class="w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl font-bold text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div class="p-6 bg-amber-50/40 border-2 border-amber-200 rounded-2xl shadow-sm">
                        <h5 class="text-xs font-black text-amber-700 uppercase tracking-widest mb-4 pb-3 border-b-2 border-amber-200">Bidang Sarana Prasarana</h5>
                        <input type="text" name="wakasek_sarpras" value="{{ $school->wakasek_sarpras }}" placeholder="Nama Lengkap" class="w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl font-bold text-sm mb-3 focus:border-amber-500 focus:outline-none">
                        <input type="text" name="nip_wakasek_sarpras" value="{{ $school->nip_wakasek_sarpras }}" placeholder="Nomor NIP" class="w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl font-bold text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div class="p-6 bg-amber-50/40 border-2 border-amber-200 rounded-2xl shadow-sm">
                        <h5 class="text-xs font-black text-amber-700 uppercase tracking-widest mb-4 pb-3 border-b-2 border-amber-200">Bidang Humas / Hubin</h5>
                        <input type="text" name="wakasek_humas" value="{{ $school->wakasek_humas }}" placeholder="Nama Lengkap" class="w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl font-bold text-sm mb-3 focus:border-amber-500 focus:outline-none">
                        <input type="text" name="nip_wakasek_humas" value="{{ $school->nip_wakasek_humas }}" placeholder="Nomor NIP" class="w-full py-2.5 px-4 bg-white border-2 border-slate-300 rounded-xl font-bold text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                </div>

                <h4 class="text-sm font-black text-amber-600 uppercase tracking-widest mb-5">Data Operator Sekolah</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8 pb-8 border-b-2 border-slate-100">
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Petugas Operator</label><input type="text" name="nama_operator" value="{{ $school->nama_operator }}" placeholder="Nama Lengkap Operator" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold focus:border-amber-500 focus:outline-none bg-slate-50"></div>
                    <div><label class="block text-xs font-bold text-emerald-600 uppercase mb-2">Kontak Operator (WhatsApp)</label><input type="text" name="kontak_operator" value="{{ $school->kontak_operator }}" placeholder="08xx..." class="w-full py-3 px-4 bg-emerald-50 border-2 border-emerald-400 rounded-xl text-emerald-900 font-black focus:border-emerald-500 focus:outline-none"></div>
                </div>

                <h4 class="text-sm font-black text-amber-600 uppercase tracking-widest mb-5">Statistik Total Keseluruhan</h4>
                <div class="p-6 bg-slate-50 border-2 border-slate-200 rounded-2xl mb-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div><label class="block text-[11px] font-extrabold text-blue-600 uppercase mb-2">Siswa Laki-laki</label><input type="number" id="siswa_l" name="siswa_laki" value="{{ $school->siswa_laki ?? 0 }}" oninput="hitungTotal()" class="w-full py-3 px-4 border-2 border-blue-200 bg-white rounded-xl text-slate-900 font-black text-center text-lg focus:border-blue-500 focus:outline-none"></div>
                        <div><label class="block text-[11px] font-extrabold text-pink-600 uppercase mb-2">Siswa Perempuan</label><input type="number" id="siswa_p" name="siswa_perempuan" value="{{ $school->siswa_perempuan ?? 0 }}" oninput="hitungTotal()" class="w-full py-3 px-4 border-2 border-pink-200 bg-white rounded-xl text-slate-900 font-black text-center text-lg focus:border-pink-500 focus:outline-none"></div>
                        <div><label class="block text-[11px] font-extrabold text-slate-800 uppercase mb-2">TOTAL SISWA KESELURUHAN</label><input type="number" id="total_siswa" name="total_siswa" value="{{ $school->total_siswa ?? 0 }}" readonly class="w-full py-3 px-4 border-2 border-slate-400 bg-slate-200 rounded-xl text-slate-900 font-black text-center text-xl cursor-not-allowed"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-5">
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Jumlah Guru</label><input type="number" name="jumlah_guru" value="{{ $school->jumlah_guru ?? 0 }}" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-black text-center text-xl bg-slate-50 focus:border-amber-500 focus:outline-none"></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tenaga Kependidikan</label><input type="number" name="jumlah_tendik" value="{{ $school->jumlah_tendik ?? 0 }}" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-black text-center text-xl bg-slate-50 focus:border-amber-500 focus:outline-none"></div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2 h-full bg-purple-500"></div>
                <h3 class="text-xl font-black text-slate-900 mb-6 border-b-2 border-slate-100 pb-4 flex items-center gap-2">
                    <div class="p-2 bg-purple-50 text-purple-600 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg></div>
                    4. Profil & Daftar Jurusan
                </h3>
                
                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-5">
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Visi Sekolah</label><textarea name="visi" rows="3" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-purple-500 focus:outline-none">{{ $school->visi }}</textarea></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Misi Sekolah</label><textarea name="misi" rows="3" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-purple-500 focus:outline-none">{{ $school->misi }}</textarea></div>
                    </div>

                    <div class="pt-6 pb-4 border-y-2 border-slate-100">
                        <label class="block text-xs font-black text-purple-700 uppercase tracking-widest mb-4">Pengaturan Kurikulum per Jurusan</label>
                        
                        <div id="jurusan-wrapper" class="space-y-3">
                            @php
                                $daftar_jurusan = is_array($school->jurusan_kurikulum) && count($school->jurusan_kurikulum) > 0 
                                    ? $school->jurusan_kurikulum 
                                    : [['nama' => '', 'kurikulum' => 'Kurikulum Merdeka']];
                            @endphp

                            @foreach($daftar_jurusan as $index => $jur)
                                <div class="jurusan-item flex flex-col md:flex-row items-center gap-3 bg-purple-50/40 p-3 border-2 border-purple-200 rounded-2xl">
                                    <div class="w-full md:w-3/5">
                                        <input type="text" name="jurusan_kurikulum[{{ $index }}][nama]" value="{{ $jur['nama'] ?? '' }}" placeholder="Nama Jurusan (Cth: Akuntansi)" required class="w-full py-2.5 px-4 bg-white border-2 border-slate-200 rounded-xl font-bold text-sm focus:border-purple-500 focus:outline-none">
                                    </div>
                                    <div class="w-full md:w-2/5 flex gap-2">
                                        <select name="jurusan_kurikulum[{{ $index }}][kurikulum]" class="w-full py-2.5 px-4 bg-white border-2 border-slate-200 rounded-xl font-bold text-sm focus:border-purple-500 focus:outline-none">
                                            <option value="Kurikulum Merdeka" {{ ($jur['kurikulum'] ?? '') == 'Kurikulum Merdeka' ? 'selected' : '' }}>Kurikulum Merdeka</option>
                                            <option value="Kurikulum 2013 Rev" {{ ($jur['kurikulum'] ?? '') == 'Kurikulum 2013 Rev' ? 'selected' : '' }}>Kurikulum 2013 Rev</option>
                                            <option value="Kurikulum Industri" {{ ($jur['kurikulum'] ?? '') == 'Kurikulum Industri' ? 'selected' : '' }}>Kurikulum Industri</option>
                                        </select>
                                        @if($index > 0)
                                            <button type="button" class="btn-hapus px-4 py-2 bg-rose-100 text-rose-600 font-bold rounded-xl border-2 border-rose-200 hover:bg-rose-600 hover:text-white transition-colors">X</button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <button type="button" id="btn-tambah-jurusan" class="mt-4 px-5 py-2.5 bg-purple-100 text-purple-700 font-black rounded-xl border-2 border-purple-300 hover:bg-purple-600 hover:text-white transition-colors flex items-center gap-2">
                            <span>+</span> Tambah Jurusan Baru
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-5 pt-2">
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-2">Fasilitas Utama</label><textarea name="fasilitas_utama" rows="3" class="w-full py-3 px-4 border-2 border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-purple-500 focus:outline-none">{{ $school->fasilitas_utama }}</textarea></div>
                        <div><label class="block text-xs font-bold text-amber-600 uppercase mb-2">Prestasi Unggulan</label><textarea name="prestasi" rows="3" class="w-full py-3 px-4 border-2 border-amber-300 bg-amber-50 rounded-xl font-bold focus:border-purple-500 focus:outline-none">{{ $school->prestasi }}</textarea></div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8 pb-12">
                <a href="{{ auth()->user()->role === 'super_admin' ? route('admin.sekolah.index') : url('/dashboard') }}" class="px-8 py-3.5 border-2 border-slate-300 font-bold rounded-xl bg-white hover:bg-slate-50 text-slate-700 shadow-sm transition-colors">Batal</a>
                <button type="submit" class="px-10 py-3.5 bg-brand-600 text-white font-black rounded-xl shadow-md border-2 border-brand-700 hover:-translate-y-0.5 transition-all">SIMPAN PERUBAHAN DATA</button>
            </div>
        </form>
    </main>

    <script>
        function hitungTotal() {
            let l = parseInt(document.getElementById('siswa_l').value) || 0;
            let p = parseInt(document.getElementById('siswa_p').value) || 0;
            document.getElementById('total_siswa').value = l + p;
        }

        let jurusanIndex = {{ isset($daftar_jurusan) ? count($daftar_jurusan) : 1 }};
        const wrapper = document.getElementById('jurusan-wrapper');
        const btnTambah = document.getElementById('btn-tambah-jurusan');

        btnTambah.addEventListener('click', function() {
            const html = `
                <div class="jurusan-item flex flex-col md:flex-row items-center gap-3 bg-purple-50/40 p-3 border-2 border-purple-200 rounded-2xl mt-3">
                    <div class="w-full md:w-3/5">
                        <input type="text" name="jurusan_kurikulum[${jurusanIndex}][nama]" placeholder="Nama Jurusan" required class="w-full py-2.5 px-4 bg-white border-2 border-slate-200 rounded-xl font-bold text-sm focus:border-purple-500 focus:outline-none">
                    </div>
                    <div class="w-full md:w-2/5 flex gap-2">
                        <select name="jurusan_kurikulum[${jurusanIndex}][kurikulum]" class="w-full py-2.5 px-4 bg-white border-2 border-slate-200 rounded-xl font-bold text-sm focus:border-purple-500 focus:outline-none">
                            <option value="Kurikulum Merdeka">Kurikulum Merdeka</option>
                            <option value="Kurikulum 2013 Rev">Kurikulum 2013 Rev</option>
                            <option value="Kurikulum Industri">Kurikulum Industri</option>
                        </select>
                        <button type="button" class="btn-hapus px-4 py-2 bg-rose-100 text-rose-600 font-bold rounded-xl border-2 border-rose-200 hover:bg-rose-600 hover:text-white transition-colors">X</button>
                    </div>
                </div>
            `;
            wrapper.insertAdjacentHTML('beforeend', html);
            jurusanIndex++;
        });

        wrapper.addEventListener('click', function(e) {
            if(e.target.classList.contains('btn-hapus')) {
                e.target.closest('.jurusan-item').remove();
            }
        });
    </script>
</body>
</html>