<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tabungan;
use Illuminate\Support\Facades\Auth;

class TabunganController extends Controller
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

    // DASHBOARD
   public function dashboard()
{
    $saldo = $this->hitungSaldo();

    $transaksi = collect();

    // TABUNGAN & AMBIL
    $tabungan = \App\Models\Tabungan::where(
        'user_id',
        Auth::id()
    )->get();

    foreach ($tabungan as $t) {

        $transaksi->push([
            'jenis' => $t->jenis == 'tabung'
                ? 'Tabung Uang'
                : 'Ambil Uang',

            'jumlah' => $t->jumlah,

            'tanggal' => $t->created_at,

            'warna' => $t->jenis == 'tabung'
                ? 'green'
                : 'red'
        ]);
    }

    // PINJAMAN
    $pinjaman = \App\Models\Pinjaman::where(
        'user_id',
        Auth::id()
    )->get();

    foreach ($pinjaman as $p) {

        $transaksi->push([
            'jenis' => 'Pinjam Uang',

            'jumlah' => $p->jumlah_pinjaman,

            'tanggal' => $p->created_at,

            'warna' => 'blue'
        ]);
    }

    // PEMBAYARAN
    $pembayaran = \App\Models\Pembayaran::latest()->get();

    foreach ($pembayaran as $pb) {

        $transaksi->push([
            'jenis' => 'Pembayaran Pinjaman',

            'jumlah' => $pb->jumlah_bayar,

            'tanggal' => $pb->created_at,

            'warna' => 'purple'
        ]);
    }

    // SORT TERBARU
    $transaksi = $transaksi
        ->sortByDesc('tanggal');

    return view(
        'dashboard',
        compact(
            'saldo',
            'transaksi'
        )
    );
}
    // HALAMAN TABUNG
    public function halamanTabung()
    {
        $saldo = $this->hitungSaldo();

        return view('tabung', compact('saldo'));
    }

    // HALAMAN AMBIL
    public function halamanAmbil()
    {
        $saldo = $this->hitungSaldo();

        return view('ambil', compact('saldo'));
    }

    // PROSES TABUNG
    public function tabung(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1000'
        ]);

        Tabungan::create([
            'user_id' => Auth::id(),
            'jenis' => 'tabung',
            'jumlah' => $request->jumlah
        ]);

        return back()->with('success', 'Berhasil menabung');
    }

    // PROSES AMBIL
    public function ambil(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1000'
        ]);

        $saldo = $this->hitungSaldo();

        if ($request->jumlah > $saldo) {

            return back()->with(
                'error',
                'Saldo tidak mencukupi'
            );
        }

        Tabungan::create([
            'user_id' => Auth::id(),
            'jenis' => 'ambil',
            'jumlah' => $request->jumlah
        ]);

        return back()->with(
            'success',
            'Berhasil mengambil uang'
        );
    }
}