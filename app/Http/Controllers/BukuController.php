<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\View\View;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['nullable', 'integer', 'exists:kategoris,id'],
        ]);

        $cari = trim((string) ($filter['cari'] ?? ''));
        $kategoriId = $filter['kategori_id'] ?? null;

        $kategoris = Kategori::orderBy('nama')->get();

        $bukus = Buku::with('kategori')
            ->when($cari !== '', fn ($q) =>
                $q->where('judul', 'like', '%'.$cari.'%'))
            ->when($kategoriId, fn ($q, $id) =>
                $q->where('kategori_id', $id))
            ->orderBy('kode')
            ->get();

        return view('buku.index', compact(
            'bukus',
            'kategoris',
            'cari',
            'kategoriId'
        ));
    }

    public function create()
    {
        $kategoris = Kategori::all();

        return view('buku.form', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:bukus,kode',
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
        ], [
            'kode.unique' => 'Kode buku sudah terdaftar. Silakan gunakan kode buku lain.',
        ]);

        Buku::create($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        $kategoris = Kategori::all();

        return view('buku.form', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('bukus', 'kode')->ignore($buku->id),
            ],
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
        ], [
            'kode.unique' => 'Kode buku sudah terdaftar. Silakan gunakan kode buku lain.',
        ]);

        $buku->update($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}
