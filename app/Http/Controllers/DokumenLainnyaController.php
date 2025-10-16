<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DokumenLainnya;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Exports\DokumenLainnyaExport;
use Maatwebsite\Excel\Facades\Excel;

class DokumenLainnyaController extends Controller
{
    private function getFilteredQuery(Request $request)
    {
        $user = Auth::user();
        $query = DokumenLainnya::with('user');

        if ($user->role !== 'Admin' && $user->role !== 'Arsiparis') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_dokumen', 'like', "%{$search}%")
                ->orWhere('nama_dokumen', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('date_range')) {
            $dates = explode(' - ', $request->date_range);
            if (count($dates) === 2) {
                $query->whereBetween('tanggal_dokumen', [$dates[0], $dates[1]]);
            }
        }

        return $query;
    }

    public function exportExcel(Request $request)
    {
        $query = $this->getFilteredQuery($request);

        return Excel::download(new DokumenLainnyaExport($query), 'dokumen_lainnya.xlsx');
    }

    public function index(Request $request)
    {
        $query = $this->getFilteredQuery($request);

        // Sorting
        $sortBy = $request->get('sortBy', 'user_id');
        $sortDirection = strtolower($request->get('sortDirection', 'asc'));

        $allowedSorts = ['nomor_dokumen', 'user_id', 'nama_dokumen', 'tanggal_dokumen'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'user_id';
        }
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        // Sorting by user_id = user.name via join, else langsung kolom dokumen_lainnya
        if ($sortBy === 'user_id') {
            $query->join('users', 'dokumen_lainnya.user_id', '=', 'users.id')
                ->orderBy('users.name', $sortDirection)
                ->select('dokumen_lainnya.*');
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        // Pagination
        $perPage = $request->get('perPage', 10);
        if ($perPage === 'all') {
            $allItems = $query->get();
            $page = $request->get('page', 1);
            $perPage = $allItems->count();
            $dokumen = new LengthAwarePaginator(
                $allItems->forPage($page, $perPage),
                $allItems->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $perPage = intval($perPage) > 0 ? intval($perPage) : 10;
            $dokumen = $query->paginate($perPage)->appends($request->except('page'));
        }

        return view('dokumen_lainnya.index', [
            'dokumen' => $dokumen,
            'sortBy' => $sortBy,
            'sortDirection' => $sortDirection,
            'perPage' => $perPage
        ]);
    }

    public function create()
    {
        return view('dokumen_lainnya.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nomor_dokumen' => 'required|string|max:255',
            'nama_dokumen' => 'required|string|max:255',
            'tanggal_dokumen' => 'required|date',
            'file_dokumen' => 'required|array|max:5',
            'file_dokumen.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $dokumen = DokumenLainnya::create([
            'nomor_dokumen' => $request->nomor_dokumen,
            'nama_dokumen' => $request->nama_dokumen,
            'tanggal_dokumen' => $request->tanggal_dokumen,
            'user_id' => $user->id,
        ]);

        foreach ($request->file('file_dokumen') as $file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('dokumen_lainnya', $fileName, 'public');

            $dokumen->files()->create([
                'path' => $filePath,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        return redirect()->route('dokumen_lainnya.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit($id)
    {
        $dokumen = DokumenLainnya::findOrFail($id);
        return view('dokumen_lainnya.edit', compact('dokumen'));
    }

    public function show($id)
    {
        $dokumen = DokumenLainnya::findOrFail($id);
        return view('dokumen_lainnya.show', compact('dokumen'));
    }

    public function update(Request $request, $id)
    {
        $dokumen = DokumenLainnya::findOrFail($id);

        $request->validate([
            'nomor_dokumen' => 'required|string|max:255',
            'nama_dokumen' => 'required|string|max:255',
            'tanggal_dokumen' => 'required|date',
            'file_dokumen' => 'array|max:5',
            'file_dokumen.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $dokumen->update([
            'nomor_dokumen' => $request->nomor_dokumen,
            'nama_dokumen' => $request->nama_dokumen,
            'tanggal_dokumen' => $request->tanggal_dokumen,
        ]);

        if ($request->hasFile('file_dokumen')) {
            foreach ($request->file('file_dokumen') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('dokumen_lainnya', $fileName, 'public');

                $dokumen->files()->create([
                    'path' => $filePath,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('dokumen_lainnya.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dokumen = DokumenLainnya::findOrFail($id);

        // Hapus semua file terkait (jika relasi tersedia)
        foreach ($dokumen->files as $file) {
            if (Storage::disk('public')->exists($file->path)) {
                Storage::disk('public')->delete($file->path);
            }
            $file->delete();
        }

        $dokumen->delete();

        return redirect()->route('dokumen_lainnya.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}