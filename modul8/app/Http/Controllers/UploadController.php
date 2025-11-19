<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Storage; // Tambahkan use Storage

class UploadController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi File
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048', // Max 2MB (2048 KB)
        ]);

        // 2. Simpan File ke Storage
        // 'uploads' adalah folder di dalam storage/app/public
        $path = $request->file('file')->store('uploads', 'public'); 

        // 3. Simpan Data ke Database
        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => auth()->id(), // Hubungkan ke user yang sedang login
        ]);

        return back()->with('success', 'File berhasil diupload!');
    }

    public function destroy(Upload $upload)
    {
        // Pengecekan Otorisasi: Hanya pemilik file atau admin yang boleh menghapus
        // Kondisi: Jika user_id file BUKAN user login, DAN user login BUKAN admin, maka abort.
        if ($upload->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        // 1. Hapus File dari Storage
        // Menggunakan facade Storage untuk menghapus file
        Storage::delete('public/' . $upload->filepath);
        
        // 2. Hapus Record dari Database
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }
}