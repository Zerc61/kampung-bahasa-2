<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Register;
use App\Models\Jadwal;

class AdminController extends Controller
{
    public function dashboard() {
        return response()->json([
            'total_jadwal' => Jadwal::count(),
            'total_peserta' => Jadwal::count(),
            'pending' => Register::where('status', 'pending')->count(),
            'accepted' => Register::where('status', 'accepted')->count(),
            'rejected' => Register::where('status', 'rejected')->count(),
        ]);
    }

    public function jadwal() {
        return response()->json([
            Jadwal::latest()->get()
        ]);
    }

    public function storeJadwal(Request $request) {
        $request->validate([
            'language' => 'required|in:english,japanese,korean',
            'day' => 'required',
            'time' => 'required',
            'level' => 'required',
            'kouta' => 'required|numeric',
        ]);

        jadwal::create($request->all());

        return response()->json([
            'message' => 'jadwal berhasil ditambahkan'
        ]);
    }

    public function updateJadwal(Request $request, $id) {
        $jadwal = Jadwal::findOrFail($id);

        $jadwal->update($request->all());

        return response()->json([
            'message' => 'jadwal berhasil di update'
        ]);
    }

    public function deleteJadwal($id) {
        Jadwal::findOrFail($id);
        return response()->json([
            'message' => 'Jadwal Berhasil dihapus'
        ]);
    }

    public function registers() {
        $data = Register::with('jadwals')->latest()->get();

        return response()->json([
            $data
        ]);
    }

    public function acceptRegister($id) {
        $reg = Register::findOfFail($id);
        $reg->update(['status' => 'accepted']);

        return response()->json([
            'message' => 'Peserta diterima. Pesan telah berhasil dikirim lewat email'
        ]);
    }

    public function rejectRegister($id) {
        $reg = Register::findOrFail($id);
        $reg->update(['status' => 'rejected']);

        return response()->json([
            'message' => 'Peserta ditolak, pesan telah berhasil dikirim lewat email'
        ]);
    }
}
