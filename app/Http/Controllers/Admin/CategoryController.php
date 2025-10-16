<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    
    public function index(Request $request)
{
    
    $search = $request->input('search');
    $perPage = $request->input('perPage', 10);
    $sortBy = $request->input('sortBy', 'nama_kategori');
    $sortDirection = $request->input('sortDirection', 'asc');

    $allowedSorts = ['nama_kategori', 'parent_id', 'created_at'];
    if (!in_array($sortBy, $allowedSorts)) {
        $sortBy = 'nama_kategori';
    }

    $sortDirection = strtolower($sortDirection) === 'desc' ? 'desc' : 'asc';

    $query = Category::query()
        ->when($search, function ($q) use ($search) {
            $q->where('nama_kategori', 'like', '%' . $search . '%');
        })
        ->orderBy($sortBy, $sortDirection);

    $categories = ($perPage === 'all') ? $query->get() : $query->paginate((int) $perPage)->appends($request->all());

    return view('admin.category.index', compact('categories', 'sortBy', 'sortDirection'));
}


    public function create()
    {
        $categories = Category::whereNull('parent_id')->get(); // hanya kategori utama
        return view('admin.category.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        Category::create([
            'nama_kategori' => $request->nama_kategori,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        $categories = Category::whereNull('parent_id')->where('id', '!=', $category->id)->get();
        return view('admin.category.edit', compact('category', 'categories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        if ($request->parent_id == $category->id) {
            return redirect()->back()->withErrors(['parent_id' => 'Kategori induk tidak boleh sama dengan kategori ini.']);
        }

        $category->update([
            'nama_kategori' => $request->nama_kategori,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

   public function destroy($id)
{
    $category = Category::findOrFail($id);

    $isUsedAsCategory = \App\Models\DokumenSurat::where('category_id', $category->id)->exists();
    $isUsedAsSubCategory = \App\Models\DokumenSurat::where('sub_category_id', $category->id)->exists();

    // Jika ini subkategori
    if ($category->parent_id !== null) {
        if ($isUsedAsSubCategory) {
            return redirect()->back()->with('error', 'Subkategori tidak dapat dihapus karena sudah digunakan dalam dokumen surat.');
        }

        $category->delete();
        return redirect()->back()->with('success', 'Subkategori berhasil dihapus.');
    }

    // Jika ini kategori induk
    if ($isUsedAsCategory) {
        return redirect()->back()->with('error', 'Kategori tidak dapat dihapus karena sudah digunakan dalam dokumen surat.');
    }

    // Cek apakah subkategori anak digunakan
    $children = $category->children;
    $usedChildren = $children->filter(function ($child) {
        return \App\Models\DokumenSurat::where('sub_category_id', $child->id)->exists();
    });

    if ($usedChildren->isNotEmpty()) {
        return redirect()->back()->with('error', 'Kategori tidak dapat dihapus karena salah satu subkategorinya digunakan dalam dokumen surat.');
    }

    // Hapus semua subkategori yang tidak digunakan
    foreach ($children as $child) {
        $child->delete();
    }

    // Hapus kategori induknya
    $category->delete();
    return redirect()->back()->with('success', 'Kategori dan seluruh subkategori yang tidak digunakan berhasil dihapus.');
}


}
