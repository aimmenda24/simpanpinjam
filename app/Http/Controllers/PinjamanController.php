<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pinjaman;
use App\Models\Tabungan;
use Illuminate\Support\Facades\Auth;

class PinjamanController extends Controller
{
    // HITUNG SALDO
    private function hitungSaldo()
    {
        $tabungan = Tabungan::where('user_id', Auth::id())->get();

        $saldo = 0;

        foreach ($tabungan as $t) {

            if ($t->jenis == 'tabung') {
                $saldo += $t->jumlah;
            } else {
                $saldo -= $t->jumlah;
            }
        }

        return $saldo;
    }

    // HALAMAN PINJAM
    public function halamanPinjam()
    {
        $saldo = $this->hitungSaldo();

        return view('pinjam', compact('saldo'));
    }

    // PROSES PINJAM
    public function store(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1000'
        ]);

        Pinjaman::create([
            'user_id' => Auth::id(),
            'jumlah_pinjaman' => $request->jumlah,
            'sisa_pinjaman' => $request->jumlah,
            'status' => 'Belum Lunas'
        ]);

        return back()->with(
            'success',
            'Pinjaman berhasil dibuat'
        );
    }
}