<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $query = Kegiatan::query();

        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        $kegiatans = $query->orderByDesc('tanggal')->get();
        $kategoriList = ['Semua', 'Seminar', 'Workshop', 'Lomba', 'Pelatihan'];

        return view('home', compact('kegiatans', 'kategori', 'kategoriList'));
    }

    public function admin()
    {
        if (Session::get('role') !== 'admin') {
            return Redirect::route('login');
        }

        $kegiatans = Kegiatan::orderByDesc('id')->get();

        return view('admin.dashboard', compact('kegiatans'));
    }

    public function store(Request $request)
    {
        if (Session::get('role') !== 'admin') {
            return Redirect::route('login');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:50',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|max:5120',
        ]);

        $imageName = 'default.jpg';

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $imageName);
        }

        Kegiatan::create([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'tanggal' => $validated['tanggal'],
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $imageName,
        ]);

        return Redirect::route('admin.dashboard');
    }

    public function update(Request $request, $id)
    {
        if (Session::get('role') !== 'admin') {
            return Redirect::route('login');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:50',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar_edit' => 'nullable|image|max:5120',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);

        if ($request->hasFile('gambar_edit')) {
            $file = $request->file('gambar_edit');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $imageName);
            $kegiatan->gambar = $imageName;
        }

        $kegiatan->update([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'tanggal' => $validated['tanggal'],
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
        ]);

        return Redirect::route('admin.dashboard');
    }

    public function destroy($id)
    {
        if (Session::get('role') !== 'admin') {
            return Redirect::route('login');
        }

        Kegiatan::findOrFail($id)->delete();

        return Redirect::route('admin.dashboard');
    }

    public function exportCsv()
    {
        if (Session::get('role') !== 'admin') {
            return Redirect::route('login');
        }

        $kegiatans = Kegiatan::orderByDesc('id')->get();
        $filename = 'kegiatan_export_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = ['id','judul','kategori','tanggal','lokasi','deskripsi','gambar','created_at','updated_at'];

        $callback = function() use ($kegiatans, $columns) {
            $FH = fopen('php://output', 'w');
            fputcsv($FH, $columns);
            foreach($kegiatans as $k) {
                $row = [];
                foreach($columns as $c) { $row[] = $k->{$c}; }
                fputcsv($FH, $row);
            }
            fclose($FH);
        };

        return response()->stream($callback, 200, $headers);
    }
}
