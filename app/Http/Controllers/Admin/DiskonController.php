<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diskon;
use Illuminate\Http\Request;

class DiskonController extends Controller
{
    public function index()
    {
        $diskons = Diskon::paginate(15);
        return view('admin.diskons.index', compact('diskons'));
    }

    public function create()
    {
        return view('admin.diskons.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_diskon' => 'required|string',
            'persentase_diskon' => 'required|numeric|min:0|max:100',
            'minimum_belanja' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai'
        ]);

        Diskon::create($validated);
        return redirect()->route('admin.diskons.index')->with('success', 'Diskon berhasil ditambahkan.');
    }

    public function edit(Diskon $diskon)
    {
        return view('admin.diskons.edit', compact('diskon'));
    }

    public function update(Request $request, Diskon $diskon)
    {
        $validated = $request->validate([
            'nama_diskon' => 'required|string',
            'persentase_diskon' => 'required|numeric|min:0|max:100',
            'minimum_belanja' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai'
        ]);

        $diskon->update($validated);
        return redirect()->route('admin.diskons.index')->with('success', 'Diskon berhasil diperbarui.');
    }

    public function destroy(Diskon $diskon)
    {
        $diskon->delete();
        return redirect()->route('admin.diskons.index')->with('success', 'Diskon berhasil dihapus.');
    }
}
