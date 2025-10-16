<?php

namespace App\Http\Controllers;

use App\Models\DokumenSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Category;
use Carbon\Carbon;
use App\Exports\DokumenSuratExport;
use Maatwebsite\Excel\Facades\Excel;

class DokumenSuratController extends Controller
{
    /**
     * Menampilkan daftar dokumen surat dengan filter, sorting, dan pagination.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = DokumenSurat::with(['user', 'category']);

        // Batasi akses berdasarkan peran
        if (!in_array($user->role, ['Admin', 'Arsiparis'])) {
            $query->where('user_id', $user->id);
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        // Filter berdasarkan tanggal tunggal
        if ($request->filled('tanggal')) {
            try {
                $tanggal = Carbon::parse($request->tanggal)->format('Y-m-d');
                $query->whereDate('tanggal_surat', $tanggal);
            } catch (\Exception $e) {
                // Abaikan jika format tanggal salah
            }
        }

        // Filter rentang tanggal
        if ($request->filled('date_range')) {
            $dates = explode(' - ', $request->date_range);
            if (count($dates) === 2) {
                $query->whereBetween('tanggal_surat', [$dates[0], $dates[1]]);
            }
        }

        // Filter pencarian umum
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('category', fn($cq) => $cq->where('nama_kategori', 'like', "%{$search}%"));
            });
        }

        // Sorting
        $sortBy = $request->get('sortBy', 'tanggal_surat');
        $sortDirection = strtolower($request->get('sortDirection', 'desc'));
        $allowedSorts = ['nomor_surat', 'tanggal_surat', 'perihal', 'category_id', 'user_id'];

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'tanggal_surat';
        }
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        if ($sortBy === 'user_id') {
            $query->join('users', 'dokumen_surat.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortDirection)
                  ->select('dokumen_surat.*');
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        // Pagination
        $perPage = $request->get('perPage', 10);
        if ($perPage === 'all') {
            $allItems = $query->get();
            $page = $request->get('page', 1);
            $perPage = $allItems->count();
            $surats = new LengthAwarePaginator(
                $allItems->forPage($page, $perPage),
                $allItems->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $perPage = is_numeric($perPage) && intval($perPage) > 0 ? intval($perPage) : 10;
            $surats = $query->paginate($perPage)->appends($request->except('page'));
        }

        $categories = Category::all();

        return view('dokumen_surat.index', compact(
            'surats',
            'categories',
            'sortBy',
            'sortDirection',
            'perPage'
        ));
    }

    /**
     * Export dokumen surat ke Excel
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();

        $query = DokumenSurat::with(['user', 'category']);

        // Batasi akses berdasarkan peran
        if (!in_array($user->role, ['Admin', 'Arsiparis'])) {
            $query->where('user_id', $user->id);
        }

        // Terapkan semua filter sama seperti di index
        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->filled('tanggal')) {
            try {
                $tanggal = Carbon::parse($request->tanggal)->format('Y-m-d');
                $query->whereDate('tanggal_surat', $tanggal);
            } catch (\Exception $e) {
                // Abaikan error parsing
            }
        }

        if ($request->filled('date_range')) {
            $dates = explode(' - ', $request->date_range);
            if (count($dates) === 2) {
                $query->whereBetween('tanggal_surat', [$dates[0], $dates[1]]);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('category', fn($cq) => $cq->where('nama_kategori', 'like', "%{$search}%"));
            });
        }

        // Sorting
        $sortBy = $request->get('sortBy', 'tanggal_surat');
        $sortDirection = strtolower($request->get('sortDirection', 'desc'));
        $allowedSorts = ['nomor_surat', 'tanggal_surat', 'perihal', 'category_id', 'user_id'];

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'tanggal_surat';
        }
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        if ($sortBy === 'user_id') {
            $query->join('users', 'dokumen_surat.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortDirection)
                  ->select('dokumen_surat.*');
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        return Excel::download(new DokumenSuratExport($query), 'dokumen_surat.xlsx');
    }

    public function create()
    {
        // Ambil kategori parent beserta anaknya (sub kategori)
        $categories = Category::with('children')->whereNull('parent_id')->get();

        return view('dokumen_surat.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'instansi_pengirim' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'unggah_surat' => 'required|array|max:5',
            'unggah_surat.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $surat = DokumenSurat::create([
            'nomor_surat' => $request->nomor_surat,
            'instansi_pengirim' => $request->instansi_pengirim,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'user_id' => $user->id,
        ]);

        foreach ($request->file('unggah_surat') as $file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('dokumen_surat', $fileName, 'public');

            $surat->files()->create([
                'path' => $filePath,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        return redirect()->route('dokumen_surat.index')->with('success', 'Surat berhasil ditambahkan!');
    }

    public function show($id)
    {
        $surat = DokumenSurat::findOrFail($id);
        return view('dokumen_surat.show', compact('surat'));
    }

    public function edit($id)
    {
        $surat = DokumenSurat::findOrFail($id);
        $categories = Category::with('children')->whereNull('parent_id')->get();
        $allCategories = Category::all(); // Ini berisi semua kategori termasuk subkategori
        return view('dokumen_surat.edit', compact('surat', 'categories', 'allCategories'));
    }

    public function update(Request $request, $id)
    {
        $surat = DokumenSurat::findOrFail($id);

        $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'instansi_pengirim' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'unggah_surat' => 'nullable|array|max:5',
            'unggah_surat.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $surat->update([
            'nomor_surat' => $request->nomor_surat,
            'instansi_pengirim' => $request->instansi_pengirim,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
        ]);

        if ($request->hasFile('unggah_surat')) {
            foreach ($request->file('unggah_surat') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('dokumen_surat', $fileName, 'public');

                $surat->files()->create([
                    'path' => $filePath,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('dokumen_surat.index')->with('success', 'Surat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $surat = DokumenSurat::findOrFail($id);

        // Hapus semua file terkait surat terlebih dahulu
        foreach ($surat->files as $file) {
            if (Storage::disk('public')->exists($file->path)) {
                Storage::disk('public')->delete($file->path);
            }
            $file->delete();
        }

        $surat->delete();

        return redirect()->route('dokumen_surat.index')->with('success', 'Surat berhasil dihapus.');
    }
}
