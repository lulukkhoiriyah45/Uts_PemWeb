<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    // Tampil Semua Hobi (Read)
    public function index()
    {
        $data = Ekstrakurikuler::all();
        return view('ekskul.index', compact('data'));
    }

    // Form Tambah Hobi (Create)
    public function create()
    {
        return view('ekskul.create');
    }

    // Simpan Hobi Baru (Store)
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_siswa'     => 'required|min:3',
            'kelas'          => 'required',
            'pilihan_ekskul' => 'required',
            'hari_latihan'   => 'required',
        ]);

        Ekstrakurikuler::create($validatedData);
        return redirect('/ekskul')->with('success', 'Hore! Hobi baru si kecil berhasil dicatat! 🎨✨');
    }

    // Form Edit Hobi (Edit)
    public function edit($id)
    {
        $item = Ekstrakurikuler::findOrFail($id);
        return view('ekskul.edit', compact('item'));
    }

    // Update Hobi (Update)
    public function update(Request $request, $id)
    {
        $item = Ekstrakurikuler::findOrFail($id);
        $validatedData = $request->validate([
            'nama_siswa'     => 'required|min:3',
            'kelas'          => 'required',
            'pilihan_ekskul' => 'required',
            'hari_latihan'   => 'required',
        ]);

        $item->update($validatedData);
        return redirect('/ekskul')->with('success', 'Yippie! Hobinya sudah diperbarui! 🌈');
    }

    // Hapus Hobi (Delete)
    public function destroy($id)
    {
        Ekstrakurikuler::destroy($id);
        return redirect('/ekskul')->with('success', 'Dadahhh! Data hobi sudah dihapus 💨');
    }
}