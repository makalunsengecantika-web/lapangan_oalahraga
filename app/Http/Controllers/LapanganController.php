<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LapanganController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_lapangan'   => 'required|string|max:100',
            'jenis_olahraga'  => 'required|string|max:50',
            'jenis_permukaan' => ['required', Rule::in(Lapangan::PERMUKAAN)],
            'panjang'         => 'required|numeric|gt:0',
            'lebar'           => 'required|numeric|gt:0',
            'status_fisik'    => ['required', Rule::in(Lapangan::STATUS)],
            'keterangan'      => 'nullable|string',
        ];
    }

    public function index(Request $request)
    {
        $cari = $request->query('cari', '');

        $lapangans = Lapangan::when($cari, function ($q) use ($cari) {
                $q->where('nama_lapangan', 'like', "%$cari%")
                  ->orWhere('jenis_olahraga', 'like', "%$cari%");
            })
            ->orderByDesc('id')
            ->get();

        return view('lapangan.index', compact('lapangans', 'cari'));
    }

    public function create()
    {
        $lapangan = new Lapangan([
            'jenis_permukaan' => 'Vinyl',
            'status_fisik'    => 'Baik',
        ]);

        return view('lapangan.create', compact('lapangan'));
    }

    public function store(Request $request)
    {
        Lapangan::create($request->validate($this->aturan()));

        return redirect()->route('lapangan.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Lapangan $lapangan)
    {
        return view('lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $lapangan->update($request->validate($this->aturan()));

        return redirect()->route('lapangan.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Lapangan $lapangan)
    {
        $lapangan->delete();

        return redirect()->route('lapangan.index')->with('success', 'Data berhasil dihapus');
    }
}