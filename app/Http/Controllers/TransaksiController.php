<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Service;
use App\Models\User;          // ← tambahkan ini
use App\Models\PointHistory;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('service')
            ->latest()
            ->paginate(10);

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $services  = Service::all();
        $customers = User::role('customer')->get(); // ← pakai Spatie helper
        return view('transaksi.create', compact('services', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_customer'  => 'required|string|max:255',
            'no_hp'          => 'required|string|max:20',
            'alamat'         => 'nullable|string',
            'service_id'     => 'required|exists:services,id',
            'berat'          => 'required|numeric|min:0.1',
            'harga_per_kilo' => 'required|numeric',
            'total_harga'    => 'required|numeric',
            'status'         => 'required|in:proses,selesai,diambil',
            'keterangan'     => 'nullable|string',
            'user_id'        => 'nullable|exists:users,id', // ← tambahkan validasi
        ]);

        Transaksi::create([
            'user_id'        => $request->user_id ?? null, // ← tambahkan ini
            'kode_transaksi' => 'TRX-' . time(),
            'nama_customer'  => $request->nama_customer,
            'no_hp'          => $request->no_hp,
            'alamat'         => $request->alamat,
            'service_id'     => $request->service_id,
            'berat'          => $request->berat,
            'harga_per_kilo' => $request->harga_per_kilo,
            'total_harga'    => $request->total_harga,
            'status'         => $request->status,
            'keterangan'     => $request->keterangan,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit(Transaksi $transaksi)
    {
        $services  = Service::all();
        $customers = User::role('customer')->get(); // ← tambahkan untuk dropdown edit
        return view('transaksi.edit', compact('transaksi', 'services', 'customers'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'nama_customer' => 'required|string|max:255',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'nullable|string',
            'service_id'    => 'required|exists:services,id',
            'berat'         => 'required|numeric|min:0.1',
            'status'        => 'required|in:proses,selesai,diambil',
            'keterangan'    => 'nullable|string',
            'user_id'       => 'nullable|exists:users,id', // ← tambahkan validasi
        ]);

        $service    = Service::findOrFail($request->service_id);
        $totalHarga = $service->harga_per_kilo * $request->berat;

        $transaksi->update([
            'user_id'        => $request->user_id ?? null, // ← tambahkan ini
            'nama_customer'  => $request->nama_customer,
            'no_hp'          => $request->no_hp,
            'alamat'         => $request->alamat,
            'service_id'     => $service->id,
            'berat'          => $request->berat,
            'harga_per_kilo' => $service->harga_per_kilo,
            'total_harga'    => $totalHarga,
            'status'         => $request->status,
            'keterangan'     => $request->keterangan,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    public function updateStatusSelesai($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['status' => 'selesai']);

        // Beri poin jika transaksi terhubung ke user
        if ($transaksi->user_id) {
            $user         = $transaksi->user;
            $pointsEarned = (int) floor($transaksi->total_harga / 50000);

            if ($pointsEarned > 0) {
                $user->addPoints(
                    $pointsEarned,
                    $transaksi->id,
                    "Transaksi #{$transaksi->kode_transaksi} senilai Rp " . number_format($transaksi->total_harga)
                );
            }
        }

        return redirect()->back()->with('success', 'Transaksi selesai & poin berhasil ditambahkan!');
    }

    public function cetak($id)
    {
        $transaksi = Transaksi::with('service')->findOrFail($id);
        return view('transaksi.cetak', compact('transaksi'));
    }
}