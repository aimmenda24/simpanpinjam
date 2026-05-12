<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Pinjaman;
use App\Models\Tabungan;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    // HITUNG SALDO
    private function hitungSaldo()
    {
        $tabungan = Tabungan::where(
            'user_id',
            Auth::id()
        )->get();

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

    // HALAMAN PEMBAYARAN
    public function index()
    {
        $saldo = $this->hitungSaldo();

        $pinjaman = Pinjaman::where(
            'user_id',
            Auth::id()
        )->get();

        return view(
            'pembayaran',
            compact('saldo', 'pinjaman')
        );
    }

    // PROSES BAYAR
    public function store(Request $request, $id)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1000'
        ]);

        $pinjaman = Pinjaman::findOrFail($id);

        $jumlahBayar = $request->jumlah_bayar;

        // HITUNG SALDO USER
        $saldo = $this->hitungSaldo();

        // VALIDASI SALDO
        if ($jumlahBayar > $saldo) {

            return back()->with(
                'error',
                'Saldo tidak mencukupi'
            );
        }

        // SIMPAN PEMBAYARAN
        Pembayaran::create([
            'pinjaman_id' => $id,
            'jumlah_bayar' => $jumlahBayar
        ]);

        // KURANGI SALDO
        Tabungan::create([
            'user_id' => Auth::id(),
            'jenis' => 'ambil',
            'jumlah' => $jumlahBayar
        ]);

        // JIKA BAYAR LEBIH BESAR
        if ($jumlahBayar > $pinjaman->sisa_pinjaman) {

            // HITUNG KELEBIHAN
            $kelebihan =
                $jumlahBayar -
                $pinjaman->sisa_pinjaman;

            // PINJAMAN LUNAS
            $pinjaman->sisa_pinjaman = 0;
            $pinjaman->status = 'Lunas';

            // MASUKKAN KELEBIHAN KE SALDO
            Tabungan::create([
                'user_id' => Auth::id(),
                'jenis' => 'tabung',
                'jumlah' => $kelebihan
            ]);

        } else {

            // KURANGI SISA PINJAMAN
            $pinjaman->sisa_pinjaman -=
                $jumlahBayar;

            // CEK LUNAS
            if ($pinjaman->sisa_pinjaman <= 0) {

                $pinjaman->sisa_pinjaman = 0;
                $pinjaman->status = 'Lunas';
            }
        }

        $pinjaman->save();

        return back()->with(
            'success',
            'Pembayaran berhasil'
        );
    }
}