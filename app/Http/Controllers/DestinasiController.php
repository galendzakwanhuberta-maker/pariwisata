<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinasiController extends Controller
{
    private function aturan()
    {
        return [
            'nama_destinasi' => 'required|string',
            'lokasi'         => 'required|string|max:50',
            'deskripsi'      => 'required|string',
            'harga_tiket'    => 'required|numeric|min:0',
            'kategori'       => 'required|in:Alam,Budaya,Buatan',
            'gambar'         => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ];
    }

    public function destinasi(Request $request)
    {
        $batas = 6;

        $query = Destinasi::query();
        if ($request->filled('lokasi') && $request->lokasi !== 'semua') {
            $query->where('lokasi', $request->lokasi);
        }

        $destinasis        = $query->orderByDesc('id')->paginate($batas)->withQueryString();
        $destinasi_terbaru = Destinasi::orderByDesc('id')->take(5)->get();
        $daftar_lokasi     = Destinasi::select('lokasi')->distinct()->pluck('lokasi');
        $total_destinasi   = Destinasi::count();
        $total_harga       = Destinasi::sum('harga_tiket');
        $harga_tertinggi   = Destinasi::max('harga_tiket');
        $harga_terendah    = Destinasi::min('harga_tiket');

        return view('destinasi', compact(
            'destinasis', 'destinasi_terbaru', 'daftar_lokasi',
            'total_destinasi', 'total_harga', 'harga_tertinggi', 'harga_terendah'
        ));
    }

    public function search(Request $request)
    {
        $batas = 5;
        $cari  = $request->kata;

        $data_destinasi = Destinasi::where('nama_destinasi', 'like', '%' . $cari . '%')
            ->orWhere('lokasi', 'like', '%' . $cari . '%')
            ->orderByDesc('id')
            ->paginate($batas)
            ->withQueryString();

        $jumlah_destinasi = $data_destinasi->total();
        $no = $batas * ($data_destinasi->currentPage() - 1);

        return view('destinasi-search', compact('jumlah_destinasi', 'data_destinasi', 'no', 'cari'));
    }

    public function create()
    {
        return view('destinasi-create');
    }

    public function store(Request $request)
    {
        $request->validate($this->aturan());

        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('destinasi', 'public');
        }

        Destinasi::create([
            'nama_destinasi' => $request->nama_destinasi,
            'lokasi'         => $request->lokasi,
            'deskripsi'      => $request->deskripsi,
            'harga_tiket'    => $request->harga_tiket,
            'kategori'       => $request->kategori,
            'gambar'         => $pathGambar,
        ]);

        return redirect('/destinasi')->with('pesan', 'Destinasi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $destinasi = Destinasi::findOrFail($id);
        return view('destinasi-edit', compact('destinasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->aturan());

        $destinasi  = Destinasi::findOrFail($id);
        $pathGambar = $destinasi->gambar;

        if ($request->hasFile('gambar')) {
            if ($pathGambar) {
                Storage::disk('public')->delete($pathGambar);
            }
            $pathGambar = $request->file('gambar')->store('destinasi', 'public');
        }

        $destinasi->update([
            'nama_destinasi' => $request->nama_destinasi,
            'lokasi'         => $request->lokasi,
            'deskripsi'      => $request->deskripsi,
            'harga_tiket'    => $request->harga_tiket,
            'kategori'       => $request->kategori,
            'gambar'         => $pathGambar,
        ]);

        return redirect('/destinasi')->with('pesan', 'Destinasi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $destinasi = Destinasi::findOrFail($id);

        if ($destinasi->gambar) {
            Storage::disk('public')->delete($destinasi->gambar);
        }

        $destinasi->delete();

        return redirect('/destinasi')->with('pesan', 'Destinasi berhasil dihapus');
    }
        public function redirect()
    {
        return Socialite::driver('google')
            ->with([
                'hd'     => 'mail.ugm.ac.id',
                'prompt' => 'select_account',
            ])
            ->redirect();
    }
}