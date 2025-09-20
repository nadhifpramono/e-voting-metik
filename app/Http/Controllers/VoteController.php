<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kandidat;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    // Halaman voting (hanya untuk user login)
    public function index()
    {
        $kandidat = Kandidat::all();
        $user = Auth::user();

        return view('vote.index', compact('kandidat', 'user'));
    }

    // Proses vote dari user yang login
    public function submit(Request $request)
    {
        $request->validate([
            'kandidat_id' => 'required|exists:kandidats,id',
        ]);

        $user = Auth::user();

        // Cek apakah user sudah pernah vote
        if ($user->vote) {
            return redirect()->back()->with('error', 'Anda sudah memberikan suara.');
        }

        // Simpan vote ke database
        Vote::create([
            'user_id' => $user->id,
            'kandidat_id' => $request->kandidat_id,
        ]);

        return redirect()->route('vote.result')->with('success', 'Vote berhasil dikirim.');
    }

    // Tampilkan hasil voting
    public function result()
    {
        $results = Kandidat::with(['votes.user'])->get();
        return view('hasil.result', compact('results'));
    }
}
