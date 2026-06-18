<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // Library PDF

class SchoolController extends Controller {
    
    public function index(Request $request) {
        $query = School::query();
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_sekolah', 'like', '%' . $search . '%')
                  ->orWhere('npsn', 'like', '%' . $search . '%')
                  ->orWhere('alamat_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('status_sekolah', 'like', '%' . $search . '%');
        }
        $schools = $query->get();
        return view('welcome', compact('schools'));
    }

    public function show($id) {
        $school = School::findOrFail($id);
        return view('detail', compact('school'));
    }

    public function adminIndex(Request $request) {
        if (auth()->user()->role !== 'super_admin') { abort(403); }
        $query = School::query();
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_sekolah', 'like', '%' . $search . '%')
                  ->orWhere('npsn', 'like', '%' . $search . '%')
                  ->orWhere('status_sekolah', 'like', '%' . $search . '%');
        }
        $schools = $query->get();
        return view('admin_schools', compact('schools'));
    }

    public function create() {
        if (auth()->user()->role !== 'super_admin') { abort(403); }
        return view('create_school');
    }

    public function store(Request $request) {
        if (auth()->user()->role !== 'super_admin') { abort(403); }
        
        $data = $request->all();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        School::create($data);
        return redirect()->route('admin.sekolah.index')->with('success', 'Data Sekolah Berhasil Disimpan!');
    }

    public function edit($id) {
        $school = School::findOrFail($id);
        if (auth()->user()->role === 'admin_sekolah' && auth()->user()->school_id != $id) {
            abort(403, 'Akses Ditolak: Anda tidak berwenang mengedit data sekolah lain.');
        }
        return view('edit', compact('school'));
    }

    public function update(Request $request, $id) {
        $school = School::findOrFail($id);
        
        if (auth()->user()->role === 'admin_sekolah' && auth()->user()->school_id != $id) {
            abort(403, 'Akses Ditolak.');
        }

        $data = $request->all();

        if ($request->hasFile('logo')) {
            if ($school->logo) {
                Storage::disk('public')->delete($school->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $school->update($data);

        // Pencatatan Log Aktivitas
        if (auth()->user()->role !== 'super_admin') {
            \App\Models\ActivityLog::create([
                'user_id' => auth()->id(),
                'school_name' => $school->nama_sekolah,
                'action' => 'memperbarui data profil sekolah',
            ]);
        }

        return redirect()->back()->with('success', 'Data Profil Sekolah Berhasil Diperbarui!');
    }

    public function destroySchool($id) {
        if (auth()->user()->role !== 'super_admin') { abort(403); }
        $school = School::findOrFail($id);
        
        if ($school->logo) {
            Storage::disk('public')->delete($school->logo);
        }
        
        $school->delete();
        return redirect()->back()->with('success', 'Data sekolah dihapus.');
    }

    // FUNGSI BARU UNTUK EXPORT PDF
    public function exportPdf() {
        if (auth()->user()->role !== 'super_admin') { abort(403); }
        
        $schools = School::orderBy('nama_sekolah', 'asc')->get();
        $total_sekolah = $schools->count();
        $total_siswa = $schools->sum('total_siswa');
        $total_guru = $schools->sum('jumlah_guru');

        $pdf = Pdf::loadView('pdf_sekolah', compact('schools', 'total_sekolah', 'total_siswa', 'total_guru'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download('Rekap_Data_Sekolah_Cabdin_VII_'.date('Y-m-d').'.pdf');
    }
}