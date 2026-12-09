<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminKontenController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $query = Konten::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_konten', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        $kontens = $query->orderByDesc('updated_at')->paginate(15)->withQueryString();

        return view('admin.konten.index', compact('kontens', 'search'));
    }

    public function create(): View
    {
        $konten = new Konten();

        return view('admin.konten.create', compact('konten'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_konten' => ['required', 'max:255'],
            'judul' => ['required', 'max:255'],
            'konten' => ['required'],
        ]);

        $konten = Konten::create([
            'nama_konten' => $request->input('nama_konten'),
            'judul' => $request->input('judul'),
            'konten' => $request->input('konten'),
        ]);

        return redirect()->route('admin.konten.index')->with('success', "Konten '{$konten->nama_konten}' berhasil dibuat.");
    }

    public function edit(int $id): View
    {
        $konten = Konten::findOrFail($id);

        return view('admin.konten.edit', compact('konten'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $konten = Konten::findOrFail($id);

        $request->validate([
            'nama_konten' => ['required', 'max:255'],
            'judul' => ['required', 'max:255'],
            'konten' => ['required'],
        ]);

        $konten->update([
            'nama_konten' => $request->input('nama_konten'),
            'judul' => $request->input('judul'),
            'konten' => $request->input('konten'),
        ]);

        return redirect()->route('admin.konten.index')->with('success', "Konten '{$konten->nama_konten}' berhasil diperbarui.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $konten = Konten::findOrFail($id);
        $nama = $konten->nama_konten;
        $konten->delete();

        return redirect()->route('admin.konten.index')->with('success', "Konten '{$nama}' berhasil dihapus.");
    }
}
