<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Register;
use App\Models\Jadwal;

class UserController extends Controller
{
    public function jadwal() {
        return response()->json([
            Jadwal::latest()->get()
        ]);
    }

    public function register(Request $request) {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'umur' => 'requirednumeric',
            'jadwal' => 'required|exists:jadwals,id'
        ]);

        Register::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'umur' => $request->umur,
            'note' => $request->note,
            'jadwal_id' => $request->jadwal_id,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'pendaftaraan berhasil, tunggu konfirmasi admin via email'
        ]);
    }
}
