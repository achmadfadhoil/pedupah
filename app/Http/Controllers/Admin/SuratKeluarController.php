<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SuratKeluar::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                ->orWhere('tujuan', 'like', "%{$search}%")
                ->orWhere('perihal', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $SuratKeluar = $query->latest()->paginate(10);

        return view('admin.surat-keluar.index', compact('SuratKeluar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.surat-keluar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surat_keluar,nomor_surat',
            'tanggal_kirim' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'alamat_tujuan' => 'nullable|string',
            'perihal' => 'required|string',
            'isi_surat' => 'nullable|string',
            'status' => 'required|in:pending,done',
            'penandatangan' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('surat-keluar', 'public');
        }

        SuratKeluar::create($validated);

        return redirect()->route('admin.surat-keluar.index')
            ->with('success', 'Surat keluar berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $SuratKeluar = SuratKeluar::findOrFail($id);
        
        return view('admin.surat-keluar.show', compact('SuratKeluar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $SuratKeluar = SuratKeluar::findOrFail($id);
        
        return view('admin.surat-keluar.edit', compact('SuratKeluar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $SuratKeluar = SuratKeluar::findOrFail($id);

        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surat_keluar,nomor_surat,' . $id,
            'tanggal_kirim' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'alamat_tujuan' => 'nullable|string',
            'perihal' => 'required|string',
            'isi_surat' => 'nullable|string',
            'status' => 'required|in:pending,done',
            'file' => 'nullable|file|mimes:pdf|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($SuratKeluar->file_path) {
                Storage::disk('public')->delete($SuratKeluar->file_path);
            }
            
            $validated['file_path'] = $request->file('file')->store('surat-keluar', 'public');
        }

        $SuratKeluar->update($validated);

        return redirect()->route('admin.surat-keluar.index')
            ->with('success', 'Surat keluar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $SuratKeluar = SuratKeluar::findOrFail($id);

        // Delete file if exists
        if ($SuratKeluar->file_path) {
            Storage::disk('public')->delete($SuratKeluar->file_path);
        }

        $SuratKeluar->delete();

        return redirect()->route('admin.surat-keluar.index')
            ->with('success', 'Surat keluar berhasil dihapus.');
    }

    /**
     * Print the specified resource.
     */
    public function print($id)
    {
        $SuratKeluar = SuratKeluar::findOrFail($id);  
        
        return view('admin.surat-keluar.print', compact('SuratKeluar'));
    }
}