<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FotoController extends Controller
{
    public function upload(Request $request)
    {
        // Validasi file harus berupa gambar
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Ambil file dari form
        $file = $request->file('photo');

        // Buat nama file unik
        $filename = time() . '_' . $file->getClientOriginalName();

        // Simpan file ke folder public/images
        $file->move(public_path('images'), $filename);

        // Kirim respon berhasil
        return back()->with('success', 'Foto berhasil diupload!');
    }
}
