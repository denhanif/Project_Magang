<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\School;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    
    // Menampilkan daftar akun sekolah
    public function index() {
        if (auth()->user()->role !== 'super_admin') { abort(403); }
        
        // Mengambil semua user dengan role admin_sekolah beserta relasi sekolahnya
        $users = User::where('role', 'admin_sekolah')->with('school')->get();
        return view('admin_users_index', compact('users'));
    }

    // Menampilkan form pembuatan akun sekolah baru
    public function create() {
        if (auth()->user()->role !== 'super_admin') { abort(403); }
        
        // Mengambil semua sekolah agar Cabdin bisa memilih akun ini milik sekolah mana
        $schools = School::all();
        return view('admin_users_create', compact('schools'));
    }

    // Menyimpan akun sekolah ke database
    public function store(Request $request) {
        if (auth()->user()->role !== 'super_admin') { abort(403); }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'school_id' => 'required|exists:schools,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin_sekolah',
            'school_id' => $request->school_id,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun Pengelola Sekolah Berhasil Dibuat!');
    }

    // Menghapus akun pengelola sekolah
    public function destroy($id) {
        if (auth()->user()->role !== 'super_admin') { abort(403); }
        
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Akun Pengelola Sekolah berhasil dihapus.');
    }
}