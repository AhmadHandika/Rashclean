<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PemasukanPelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::query();

        // Hanya tampilkan transaksi yang sudah diambil/selesai
        $query->whereIn('status', ['selesai', 'diambil']);

        // Filter search nama customer
        if ($request->filled('search')) {
            $query->where('nama_customer', 'like', '%' . $request->search . '%');
        }

        // Filter tanggal
        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $totalPemasukan = (clone $query)->sum('total_harga');
        $totalPelanggan = (clone $query)->count();
        $data           = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('pemasukan.index', compact('data', 'totalPemasukan', 'totalPelanggan'));
    }

    public function exportPdf(Request $request)
    {
        $query = Transaksi::whereIn('status', ['selesai', 'diambil']);

        if ($request->filled('search')) {
            $query->where('nama_customer', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $data           = $query->orderBy('created_at', 'desc')->get();
        $totalPemasukan = $data->sum('total_harga');
        $totalPelanggan = $data->count();

        $pdf = Pdf::loadView('pemasukan.pdf', compact('data', 'totalPemasukan', 'totalPelanggan'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('pemasukan-pelanggan.pdf');
    }
}