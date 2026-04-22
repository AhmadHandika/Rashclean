<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::paginate(10);
        return view('service.index', compact('services'));
    }

    public function create()
    {
        return view('service.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_service' => 'required',
            'harga_per_kilo' => 'required|numeric',
            'estimasi'      => 'required|string|max:50',

        ]);

        Service::create($request->all());

        return redirect()->route('service.index')->with('success', 'Service berhasil ditambahkan');
    }

    public function edit(Service $service)
    {
        return view('service.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nama_service' => 'required',
            'harga_per_kilo' => 'required|numeric',
            'estimasi'      => 'required|string|max:50',
        ]);

        $service->update($request->all());

        return redirect()->route('service.index')
            ->with('success', 'Service berhasil diperbarui');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('service.index')
            ->with('success', 'Service berhasil dihapus');
    }
}
