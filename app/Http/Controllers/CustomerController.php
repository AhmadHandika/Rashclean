<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // Import Facade PDF

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $customers = Customer::query()
            ->when($request->search, function ($query, $search){
                $query->where('nama_pelanggan', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|unique:customers|max:14',
            'alamat' => 'nullable|string|unique:customers',
            'foto'       => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);
        if($request->hasFile('foto')){
            $data['foto'] = $request->file('foto')->store('foto-customer', 'public');
        }

        Customer::create($data);

        return redirect()->route('customer.index')->with('succes', 'Data Pelanggan Berhasil Di Tambahkan.');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return view('customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
         $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|unique:customers|max:14',
            'alamat' => 'nullable|string|unique:customers',
            'foto'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            
            // Hapus foto LAMA jika ada
            if ($customer->foto && Storage::disk('public')->exists($customer->foto)) {
                Storage::disk('public')->delete($customer->foto);
            }

            $data['foto'] = $request->file('foto')->store('foto-customer', 'public');
        }
        $customer->update($data);
        return redirect()->route('customer.index')->with('success', 'Data pelanggan berhasil diperbarui.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        if ($customer->foto && Storage::disk('public')->exists($customer->foto)) {
            Storage::disk('public')->delete($customer->foto);
        }

        $customer->delete();

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil dihapus.');
    }

    public function cetakPdf()
    {
        // 1. Ambil semua data customer
        $customers = Customer::all();

        // 2. Load view khusus untuk PDF dan kirim datanya
        // Kita set ukuran kertas A4 dan orientasi landscape agar tabel muat
        $pdf = Pdf::loadView('customer.pdf', compact('customers'))
                  ->setPaper('a4', 'landscape');

        // 3. Stream pdf ke browser (agar bisa dipreview dulu sebelum download)
        return $pdf->stream('laporan-data-customer.pdf');
    }
}
