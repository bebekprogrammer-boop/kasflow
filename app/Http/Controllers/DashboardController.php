<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Saldo;

class DashboardController extends Controller
{


    /**
     * Menampilkan dashboard untuk karyawan/kasir
     */
    public function karyawanDashboard()
    {
        // Ambil data saldo dari model Saldo
        $saldoHariIni = Saldo::getSaldoHariIni();
        $saldoMingguIni = Saldo::getSaldoMingguIni();
        $saldoBulanIni = Saldo::getSaldoBulanIni();

        return view('dashboard.karyawan', compact('saldoHariIni', 'saldoMingguIni', 'saldoBulanIni'));
    }
}
