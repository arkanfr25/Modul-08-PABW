<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request; // Import ini mungkin tidak diperlukan karena tidak digunakan, tapi ada di gambar.

class UserController extends Controller
{
    public function destroy(User $user)
    {
        // Pengecekan Otorisasi: Hanya Admin yang Boleh Menghapus User
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus user.');
        }

        // Validasi: Admin tidak boleh menghapus akunnya sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Admin tidak boleh menghapus dirinya sendiri.');
        }

        // Proses Penghapusan
        $user->delete();

        // Redirect dengan pesan sukses
        return back()->with('success', 'User berhasil dihapus!');
    }
}