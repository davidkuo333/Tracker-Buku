<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'rating_high':
                $query->orderBy('rating', 'desc');
                break;
            case 'rating_low':
                $query->orderBy('rating', 'asc');
                break;
            case 'title_asc':
                $query->orderBy('judul', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('judul', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $bukus = $query->get();

        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'cover' => 'nullable|image',
            'rating' => 'nullable|integer|min:1|max:5',
            'description' => 'nullable',
            'status' => 'required'
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($data);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }
    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }
    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'cover' => 'nullable|image',
            'rating' => 'nullable|integer|min:1|max:5',
            'description' => 'nullable',
            'status' => 'required'
        ]);

        if ($request->hasFile('cover')) {

            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }

            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diupdate');
    }

    public function updateStatus(Request $request, Buku $buku)
    {
        $buku->update([
            'status' => $request->status
        ]);

        return back();
    }

    public function destroy(Buku $buku)
    {
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}