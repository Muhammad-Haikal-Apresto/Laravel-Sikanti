<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\ValidasiKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Exports\KegiatanExport;
use Maatwebsite\Excel\Facades\Excel;

class KegiatanController extends Controller
{
   public function index(Request $request)
{
    $user = Auth::user();

    $query = Kegiatan::with('validasiKegiatan');
    $query = Kegiatan::where('status_global', '!=', 'arsip_inaktif')->latest();
    
    if ($user->role === 'Pegawai') {
        $query->where('user_id', $user->id);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nomor_kegiatan', 'like', "%{$search}%")
              ->orWhere('nama_kegiatan', 'like', "%{$search}%")
              ->orWhere('ketua_kegiatan', 'like', "%{$search}%");
        });
    }

    if ($request->filled('date_range')) {
        $dates = explode(' - ', $request->date_range);
        if (count($dates) === 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];
            $query->whereBetween('tanggal_kegiatan', [$startDate, $endDate]);
        }
    }

    $perPage = $request->get('perPage', 10);
    if ($perPage === 'all') {
        $allItems = $query->get();
        $page = $request->get('page', 1);
        $perPage = $allItems->count();
        $kegiatan = new LengthAwarePaginator(
            $allItems->forPage($page, $perPage),
            $allItems->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    } else {
        $perPage = intval($perPage) > 0 ? intval($perPage) : 10;
        $kegiatan = $query->paginate($perPage)->appends($request->except('page'));
    }

    return view('dokumen_kegiatan.index', [
    'kegiatan' => $kegiatan,
    'Str' => Str::class,
]);
}

public function exportArsip(Request $request)
{
    $query = Kegiatan::where('status_global', 'arsip_inaktif');

    // Filter search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nomor_kegiatan', 'like', "%{$search}%")
              ->orWhere('nama_kegiatan', 'like', "%{$search}%")
              ->orWhere('ketua_kegiatan', 'like', "%{$search}%");
        });
    }

    // Filter date range
    if ($request->filled('date_range')) {
        $dates = explode(' - ', $request->date_range);
        if (count($dates) === 2) {
            $query->whereBetween('tanggal_kegiatan', [$dates[0], $dates[1]]);
        }
    }

    $data = $query->get();

    return Excel::download(new KegiatanExport($data), 'arsip_inaktif.xlsx');
}


public function exportAktif(Request $request)
{
    $user = Auth::user();

    $query = Kegiatan::where('status_global', '!=', 'arsip_inaktif');

    // Role pegawai hanya datanya sendiri
    if ($user->role === 'Pegawai') {
        $query->where('user_id', $user->id);
    }

    // Filter search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nomor_kegiatan', 'like', "%{$search}%")
              ->orWhere('nama_kegiatan', 'like', "%{$search}%")
              ->orWhere('ketua_kegiatan', 'like', "%{$search}%");
        });
    }

    // Filter date range
    if ($request->filled('date_range')) {
        $dates = explode(' - ', $request->date_range);
        if (count($dates) === 2) {
            $query->whereBetween('tanggal_kegiatan', [$dates[0], $dates[1]]);
        }
    }

    $data = $query->get();

    return Excel::download(new KegiatanExport($data), 'kegiatan_aktif.xlsx');
}


public function arsipkan($id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    if ($kegiatan->status_global !== 'Finalisasi') {
        return redirect()->back()->with('error', 'Kegiatan belum finalisasi dan tidak bisa diarsipkan.');
    }

    $kegiatan->status_global = 'arsip_inaktif';
    $kegiatan->save();

    return redirect()->route('kegiatan.index')->with('success', 'Kegiatan telah dipindahkan ke arsip inaktif.');
}

public function arsipInaktif(Request $request)
{
    $query = Kegiatan::where('status_global', 'arsip_inaktif');

    // Filter pencarian
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nomor_kegiatan', 'like', "%{$search}%")
              ->orWhere('nama_kegiatan', 'like', "%{$search}%")
              ->orWhere('ketua_kegiatan', 'like', "%{$search}%");
        });
    }

    // Filter tanggal
    if ($request->filled('date_range')) {
        $dates = explode(' - ', $request->date_range);
        if (count($dates) === 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];
            $query->whereBetween('tanggal_kegiatan', [$startDate, $endDate]);
        }
    }

    // Pagination
    $perPage = $request->get('perPage', 10);
    if ($perPage === 'all') {
        $allItems = $query->get();
        $page = $request->get('page', 1);
        $arsip = new LengthAwarePaginator(
            $allItems->forPage($page, $allItems->count()),
            $allItems->count(),
            $allItems->count(),
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    } else {
        $arsip = $query->paginate((int)$perPage)->appends($request->except('page'));
    }

    return view('arsip_inaktif.index', compact('arsip'));
}


public function show($id)
{
    $user = Auth::user();

    // Ambil data kegiatan + relasi jika ada
    $kegiatan = Kegiatan::with('validasiKegiatan') // tambahkan relasi lain jika perlu
                ->findOrFail($id);

    // Jika role Pegawai, pastikan hanya bisa akses miliknya sendiri
    if ($user->role === 'Pegawai' && $kegiatan->user_id !== $user->id) {
        abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
    }

    // Ambil catatan revisi terakhir
    $catatanRevisi = ValidasiKegiatan::where('kegiatan_id', $id)
        ->where('status', 'revisi')
        ->latest()
        ->first();

    // Kirim ke view
    return view('dokumen_kegiatan.show', compact('kegiatan', 'catatanRevisi'));
}

public function kembalikan($id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    if ($kegiatan->status_global !== 'arsip_inaktif') {
        return redirect()->back()->with('error', 'Kegiatan ini bukan arsip inaktif.');
    }

    // Kembalikan ke status sebelumnya, misalnya 'Finalisasi'
    $kegiatan->status_global = 'Finalisasi';
    $kegiatan->save();

    return redirect()->route('kegiatan.arsip_inaktif')->with('success', 'Kegiatan berhasil dikembalikan ke daftar aktif.');
}



    public function monitoring(Request $request)
{
    $user = Auth::user();

    $query = Kegiatan::with('validasiKegiatan');

    if ($user->role === 'Pegawai') {
        $query->where('user_id', $user->id);
    }

    $perPage = $request->get('perPage', 10);
    $search = $request->get('search');

    if ($search) {
        $query->where('nomor_kegiatan', 'like', "%{$search}%");
    }

    if ($perPage === 'all') {
        $allItems = $query->get();
        $page = $request->get('page', 1);
        $perPage = $allItems->count();

        $kegiatanList = new LengthAwarePaginator(
            $allItems->forPage($page, $perPage),
            $allItems->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    } else {
        $perPage = is_numeric($perPage) && intval($perPage) > 0 ? intval($perPage) : 10;
        $kegiatanList = $query->paginate($perPage)->appends($request->except('page'));
    }

    return view('dokumen_kegiatan.monitoring', compact('kegiatanList'));
}


    public function tahap1()
    {
        return view('dokumen_kegiatan.tahap1.create');
    }

    public function storeTahap1(Request $request)
{
    $user = Auth::user();

    $validated = $request->validate([
        'nomor_kegiatan' => 'required',
        'nama_kegiatan' => 'required',
        'tanggal_kegiatan' => 'required|date',
        'ketua_kegiatan' => 'required',
        'tempat_kegiatan' => 'required',
        'tim_kerja' => 'required',
        'proposal' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'kerangka_acuan_kerja' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'rencana_anggaran_biaya' => 'required|file|mimes:pdf,doc,docx|max:2048',
    ]);

    // Generate unique filename with timestamp
    $proposalName = time().'_'.$request->file('proposal')->getClientOriginalName();
    $kakName = time().'_'.$request->file('kerangka_acuan_kerja')->getClientOriginalName();
    $rabName = time().'_'.$request->file('rencana_anggaran_biaya')->getClientOriginalName();

    Kegiatan::create([
        'user_id' => $user->id,
        'nomor_kegiatan' => $validated['nomor_kegiatan'],
        'nama_kegiatan' => $validated['nama_kegiatan'],
        'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
        'ketua_kegiatan' => $validated['ketua_kegiatan'],
        'tempat_kegiatan' => $validated['tempat_kegiatan'],
        'tim_kerja' => $validated['tim_kerja'],
        'proposal' => $request->file('proposal')->storeAs('proposal', $proposalName),
        'kerangka_acuan_kerja' => $request->file('kerangka_acuan_kerja')->storeAs('kak', $kakName),
        'rencana_anggaran_biaya' => $request->file('rencana_anggaran_biaya')->storeAs('rab', $rabName),
        'status_global' => $request->has('ajukan') ? 'proses' : 'draf',
    ]);

    return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil disimpan.');
}


    public function formRevisiTahap1($id)
    {
        $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

        $catatanRevisi = $kegiatan->validasiKegiatan
            ->where('status', 'revisi')
            ->sortByDesc('created_at')
            ->first();

        return view('dokumen_kegiatan.tahap1.revisi', compact('kegiatan', 'catatanRevisi'));
    }

    public function submitRevisiTahap1(Request $request, $id)
{
    $request->validate([
        'nomor_kegiatan' => 'required|string|max:255',
        'nama_kegiatan' => 'required|string|max:255',
        'tanggal_kegiatan' => 'required|date',
        'ketua_kegiatan' => 'required|string|max:255',
        'tempat_kegiatan' => 'required|string|max:255',
        'tim_kerja' => 'required|string|max:255',
        'proposal' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        'kerangka_acuan_kerja' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        'rencana_anggaran_biaya' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
    ]);

    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $dataUpdate = [
        'nomor_kegiatan' => $request->nomor_kegiatan,
        'nama_kegiatan' => $request->nama_kegiatan,
        'tanggal_kegiatan' => $request->tanggal_kegiatan,
        'ketua_kegiatan' => $request->ketua_kegiatan,
        'tempat_kegiatan' => $request->tempat_kegiatan,
        'tim_kerja' => $request->tim_kerja,
        'status_global' => 'proses',
    ];

    if ($request->hasFile('proposal')) {
        $dataUpdate['proposal'] = $request->file('proposal')->storeAs(
            'proposal',
            time().'_'.$request->file('proposal')->getClientOriginalName()
        );
    }

    if ($request->hasFile('kerangka_acuan_kerja')) {
        $dataUpdate['kerangka_acuan_kerja'] = $request->file('kerangka_acuan_kerja')->storeAs(
            'kak',
            time().'_'.$request->file('kerangka_acuan_kerja')->getClientOriginalName()
        );
    }

    if ($request->hasFile('rencana_anggaran_biaya')) {
        $dataUpdate['rencana_anggaran_biaya'] = $request->file('rencana_anggaran_biaya')->storeAs(
            'rab',
            time().'_'.$request->file('rencana_anggaran_biaya')->getClientOriginalName()
        );
    }

    $kegiatan->update($dataUpdate);

    // Hapus validasi sebelumnya
    $logRevisi = $kegiatan->validasiKegiatan
        ->where('status', 'revisi')
        ->sortByDesc('created_at')
        ->first();

    if ($logRevisi) {
        ValidasiKegiatan::where('kegiatan_id', $kegiatan->id)
            ->where('tahap', $logRevisi->tahap)
            ->where('peran', $logRevisi->peran)
            ->delete();
    }

    return redirect()->route('kegiatan.index')->with('success', 'Dokumen berhasil direvisi dan diajukan ulang.');
}


    public function editTahap1($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if ($kegiatan->status_global !== 'draf') {
            return redirect()->route('kegiatan.index')->with('error', 'Kegiatan tidak bisa diedit karena bukan draf.');
        }

        return view('dokumen_kegiatan.tahap1.edit', compact('kegiatan'));
    }

    public function updateTahap1(Request $request, $id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    $request->validate([
        'nomor_kegiatan' => 'required|string|max:255',
        'nama_kegiatan' => 'required|string|max:255',
        'tanggal_kegiatan' => 'required|date',
        'ketua_kegiatan' => 'required|string|max:255',
        'tempat_kegiatan' => 'required|string|max:255',
        'tim_kerja' => 'required|string|max:255',
        'proposal' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        'kerangka_acuan_kerja' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        'rencana_anggaran_biaya' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
    ]);

    $data = [
        'nomor_kegiatan' => $request->nomor_kegiatan,
        'nama_kegiatan' => $request->nama_kegiatan,
        'tanggal_kegiatan' => $request->tanggal_kegiatan,
        'ketua_kegiatan' => $request->ketua_kegiatan,
        'tempat_kegiatan' => $request->tempat_kegiatan,
        'tim_kerja' => $request->tim_kerja,
        'status_global' => $request->submit === 'ajukan' ? 'proses' : 'draf',
    ];

    if ($request->hasFile('proposal')) {
        $data['proposal'] = $request->file('proposal')->storeAs(
            'proposal',
            time().'_'.$request->file('proposal')->getClientOriginalName()
        );
    }

    if ($request->hasFile('kerangka_acuan_kerja')) {
        $data['kerangka_acuan_kerja'] = $request->file('kerangka_acuan_kerja')->storeAs(
            'kak',
            time().'_'.$request->file('kerangka_acuan_kerja')->getClientOriginalName()
        );
    }

    if ($request->hasFile('rencana_anggaran_biaya')) {
        $data['rencana_anggaran_biaya'] = $request->file('rencana_anggaran_biaya')->storeAs(
            'rab',
            time().'_'.$request->file('rencana_anggaran_biaya')->getClientOriginalName()
        );
    }

    $kegiatan->update($data);

    return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
}



    public function tahap2($id)
    {
         $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

        $v1_kepala = $kegiatan->validasiKegiatan
            ->where('tahap', 1)
            ->where('peran', 'Kepala Balai')
            ->where('status', 'validasi')
            ->first();

        $v1_ppk = $kegiatan->validasiKegiatan
            ->where('tahap', 1)
            ->where('peran', 'Pejabat Pembuat Komitmen')
            ->where('status', 'validasi')
            ->first();

        if (!($v1_kepala && $v1_ppk)) {
            return redirect()->back()->with('error', 'Tahap 2 hanya bisa diakses jika Tahap 1 sudah divalidasi oleh Kepala Balai dan PPK.');
        }

        return view('dokumen_kegiatan.tahap2.create', compact('kegiatan'));
    }

    public function storeTahap2(Request $request, $id)
    {
        $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

        $v1_kepala = $kegiatan->validasiKegiatan
            ->where('tahap', 1)
            ->where('peran', 'Kepala Balai')
            ->where('status', 'validasi')
            ->first();

        $v1_ppk = $kegiatan->validasiKegiatan
            ->where('tahap', 1)
            ->where('peran', 'Pejabat Pembuat Komitmen')
            ->where('status', 'validasi')
            ->first();

        if (!($v1_kepala && $v1_ppk)) {
            return redirect()->back()->with('error', 'Tidak dapat menyimpan, karena Tahap 1 belum divalidasi lengkap.');
        }

        $request->validate([
        'dokumen_pendukung' => 'required|array|max:5',
        'dokumen_pendukung.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
        ]);

        // Simpan semua file ke storage dan catat path-nya
        $paths = [];
        foreach ($request->file('dokumen_pendukung') as $file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('kegiatan', $fileName, 'public');

            // Simpan juga ke tabel relasi jika kamu punya relasi `files()`
            $kegiatan->files()->create([
                'tipe' => 'dokumen_pendukung',
                'path' => $filePath,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        $kegiatan->update([
            'dokumen_pendukung' => $paths,
        ]);

        $kegiatan->status_global = $request->submit === 'ajukan' ? 'proses2' : 'draf2';
        $kegiatan->save();

        return redirect()->route('kegiatan.index')->with('success', 'Dokumen tahap 2 berhasil disimpan.');
    }

    public function editTahap2($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if ($kegiatan->status_global !== 'draf2') {
            return redirect()->route('kegiatan.index')->with('error', 'Dokumen tidak dapat diedit.');
        }

        return view('dokumen_kegiatan.tahap2.edit', compact('kegiatan'));
    }

    public function updateTahap2(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        
        $request->validate([
        'dokumen_pendukung' => 'required|array|max:5',
        'dokumen_pendukung.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
        ]);

        // Simpan semua file ke storage dan catat path-nya
        $paths = [];
        foreach ($request->file('dokumen_pendukung') as $file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('kegiatan', $fileName, 'public');

            // Simpan juga ke tabel relasi jika kamu punya relasi `files()`
            $kegiatan->files()->create([
                'tipe' => 'dokumen_pendukung',
                'path' => $filePath,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        $kegiatan->update([
            'dokumen_pendukung' => $paths,
        ]);

        $kegiatan->status_global = $request->submit === 'ajukan' ? 'proses2' : 'draf2';

        $kegiatan->save();

        return redirect()->route('kegiatan.index')->with('success', 'Dokumen berhasil diperbarui dan diajukan ulang.');
    }
    public function formRevisiTahap2($id)
    {
        $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

        $catatanRevisi = $kegiatan->validasiKegiatan
            ->where('status', 'revisi')
            ->where('tahap', 2)
            ->sortByDesc('created_at')
            ->first();

        return view('dokumen_kegiatan.tahap2.revisi', compact('kegiatan', 'catatanRevisi'));
    }

public function submitRevisiTahap2(Request $request, $id)
{
    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    
        $request->validate([
        'dokumen_pendukung' => 'required|array|max:5',
        'dokumen_pendukung.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
        ]);

        // Simpan semua file ke storage dan catat path-nya
        $paths = [];
        foreach ($request->file('dokumen_pendukung') as $file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('kegiatan', $fileName, 'public');

            // Simpan juga ke tabel relasi jika kamu punya relasi `files()`
            $kegiatan->files()->create([
                'tipe' => 'dokumen_pendukung',
                'path' => $filePath,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        $kegiatan->update([
            'dokumen_pendukung' => $paths,
        ]);

    $kegiatan->status_global = 'proses2';
    $kegiatan->save();

    // Hapus log revisi tahap 2 dari SPI
    $logRevisi = $kegiatan->validasiKegiatan
        ->where('status', 'revisi')
        ->where('tahap', 2)
        ->sortByDesc('created_at')
        ->first();

    if ($logRevisi) {
        ValidasiKegiatan::where('kegiatan_id', $kegiatan->id)
            ->where('tahap', $logRevisi->tahap)
            ->where('peran', $logRevisi->peran)
            ->delete();
    }

    return redirect()->route('kegiatan.index')->with('success', 'Revisi dokumen tahap 2 berhasil diajukan ulang.');
}

public function tahap3($id)
{
    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $v2 = $kegiatan->validasiKegiatan
        ->where('tahap', 2)
        ->where('peran', 'Satuan Pengawas Internal')
        ->where('status', 'validasi')
        ->first();

    if (!$v2) {
        return redirect()->back()->with('error', 'Tahap 3 hanya bisa diakses jika Tahap 2 sudah divalidasi oleh SPI.');
    }


    return view('dokumen_kegiatan.tahap3.create', compact('kegiatan'));
}

public function storeTahap3(Request $request, $id)
{
    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $v2 = $kegiatan->validasiKegiatan
        ->where('tahap', 2)
        ->where('peran', 'Satuan Pengawas Internal')
        ->where('status', 'validasi')
        ->first();

    if (!$v2) {
        return redirect()->back()->with('error', 'Tidak dapat menyimpan, karena Tahap 2 belum divalidasi oleh SPI.');
    }

    $request->validate([
        'materi' => 'required|file',
        'daftar_hadir' => 'required|file',
        'notula' => 'required|file',
        'dokumentasi' => 'required|array|max:5',
        'dokumentasi.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
    ]);

    // Simpan file utama
    $materiPath = $request->file('materi')->storeAs('kegiatan', time().'_'.$request->file('materi')->getClientOriginalName(), 'public');
    $daftarHadirPath = $request->file('daftar_hadir')->storeAs('kegiatan', time().'_'.$request->file('daftar_hadir')->getClientOriginalName(), 'public');
    $notulaPath = $request->file('notula')->storeAs('kegiatan', time().'_'.$request->file('notula')->getClientOriginalName(), 'public');

    $kegiatan->update([
        'materi' => $materiPath,
        'daftar_hadir' => $daftarHadirPath,
        'notula' => $notulaPath,
    ]);

    // Simpan dokumentasi array
    $paths = [];

    foreach ($request->file('dokumentasi') as $file) {
        $fileName = time().'_'.$file->getClientOriginalName();
        $filePath = $file->storeAs('kegiatan', $fileName, 'public');
        $paths[] = $filePath;

        $kegiatan->files()->create([
            'tipe' => 'dokumentasi',
            'tahap' => 3, // opsional jika ada kolom `tahap`
            'path' => $filePath,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    $kegiatan->dokumentasi = $paths;
    $kegiatan->status_global = $request->submit === 'ajukan' ? 'proses3' : 'draf3';
    $kegiatan->save();

    return redirect()->route('kegiatan.index')->with('success', 'Dokumen tahap 3 berhasil disimpan.');
}


public function editTahap3($id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    if ($kegiatan->status_global !== 'draf3') {
        return redirect()->route('kegiatan.index')->with('error', 'Dokumen tidak dapat diedit.');
    }

    return view('dokumen_kegiatan.tahap3.edit', compact('kegiatan'));
}

public function updateTahap3(Request $request, $id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    $request->validate([
        'materi' => 'required|file',
        'daftar_hadir' => 'required|file',
        'notula' => 'required|file',
        'dokumentasi' => 'required|array|max:5',
        'dokumentasi.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
    ]);

    $materiPath = $request->file('materi')->storeAs('kegiatan', time().'_'.$request->file('materi')->getClientOriginalName(), 'public');
    $daftarHadirPath = $request->file('daftar_hadir')->storeAs('kegiatan', time().'_'.$request->file('daftar_hadir')->getClientOriginalName(), 'public');
    $notulaPath = $request->file('notula')->storeAs('kegiatan', time().'_'.$request->file('notula')->getClientOriginalName(), 'public');

    $kegiatan->update([
        'materi' => $materiPath,
        'daftar_hadir' => $daftarHadirPath,
        'notula' => $notulaPath,
    ]);

    $paths = [];

    foreach ($request->file('dokumentasi') as $file) {
        $fileName = time().'_'.$file->getClientOriginalName();
        $filePath = $file->storeAs('kegiatan', $fileName, 'public');
        $paths[] = $filePath;

        $kegiatan->files()->create([
            'tipe' => 'dokumentasi',
            'tahap' => 3,
            'path' => $filePath,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    $kegiatan->dokumentasi = $paths;
    $kegiatan->status_global = $request->submit === 'ajukan' ? 'proses3' : 'draf3';
    $kegiatan->save();

    return redirect()->route('kegiatan.index')->with('success', 'Dokumen tahap 3 berhasil diperbarui.');
}

public function formRevisiTahap3($id)
{
    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $catatanRevisi = $kegiatan->validasiKegiatan
        ->where('status', 'revisi')
        ->where('tahap', 3)
        ->sortByDesc('created_at')
        ->first();

    return view('dokumen_kegiatan.tahap3.revisi', compact('kegiatan', 'catatanRevisi'));
}
public function submitRevisiTahap3(Request $request, $id)
{
    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $request->validate([
        'materi' => 'required|file',
        'daftar_hadir' => 'required|file',
        'notula' => 'required|file',
        'dokumentasi' => 'required|array|max:5',
        'dokumentasi.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
    ]);

    $materiPath = $request->file('materi')->storeAs('kegiatan', time().'_'.$request->file('materi')->getClientOriginalName(), 'public');
    $daftarHadirPath = $request->file('daftar_hadir')->storeAs('kegiatan', time().'_'.$request->file('daftar_hadir')->getClientOriginalName(), 'public');
    $notulaPath = $request->file('notula')->storeAs('kegiatan', time().'_'.$request->file('notula')->getClientOriginalName(), 'public');

    $kegiatan->update([
        'materi' => $materiPath,
        'daftar_hadir' => $daftarHadirPath,
        'notula' => $notulaPath,
    ]);

    $paths = [];

    foreach ($request->file('dokumentasi') as $file) {
        $fileName = time().'_'.$file->getClientOriginalName();
        $filePath = $file->storeAs('kegiatan', $fileName, 'public');
        $paths[] = $filePath;

        $kegiatan->files()->create([
            'tipe' => 'dokumentasi',
            'tahap' => 3,
            'path' => $filePath,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    $kegiatan->dokumentasi = $paths;
    $kegiatan->status_global = 'proses3';
    $kegiatan->save();

    // Hapus validasi revisi lama tahap 3
    $logRevisi = $kegiatan->validasiKegiatan
        ->where('status', 'revisi')
        ->where('tahap', 3)
        ->sortByDesc('created_at')
        ->first();

    if ($logRevisi) {
        ValidasiKegiatan::where('kegiatan_id', $kegiatan->id)
            ->where('tahap', $logRevisi->tahap)
            ->where('peran', $logRevisi->peran)
            ->delete();
    }

    return redirect()->route('kegiatan.index')->with('success', 'Revisi dokumen tahap 3 berhasil diajukan ulang.');
}


public function tahap4($id)
{
   $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $v3 = $kegiatan->validasiKegiatan
        ->where('tahap', 3)
        ->where('peran', 'Satuan Pengawas Internal')
        ->where('status', 'validasi')
        ->first();

    if (!$v3) {
        return redirect()->back()->with('error', 'Tahap 4 hanya bisa diakses jika Tahap 3 sudah divalidasi oleh SPI.');
    }

    return view('dokumen_kegiatan.tahap4.create', compact('kegiatan'));
}

public function storeTahap4(Request $request, $id)
{
    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $v3 = $kegiatan->validasiKegiatan
        ->where('tahap', 3)
        ->where('peran', 'Satuan Pengawas Internal')
        ->where('status', 'validasi')
        ->first();

    if (!$v3) {
        return redirect()->back()->with('error', 'Tidak dapat menyimpan, karena Tahap 3 belum divalidasi oleh SPI.');
    }

    $request->validate([
        'laporan_akhir' => 'required|file|mimes:pdf,doc,docx|max:2048',
    ]);

    if ($request->hasFile('laporan_akhir')) {
        $file = $request->file('laporan_akhir');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('kegiatan', $fileName, 'public');

        $kegiatan->laporan_akhir = $filePath;
    }

    $kegiatan->status_global = $request->submit === 'ajukan' ? 'proses4' : 'draf4';
    $kegiatan->save();

    return redirect()->route('kegiatan.index')->with('success', 'Dokumen tahap 4 berhasil disimpan.');
}

public function editTahap4($id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    if ($kegiatan->status_global !== 'draf4') {
        return redirect()->route('kegiatan.index')->with('error', 'Dokumen tidak dapat diedit.');
    }

    return view('dokumen_kegiatan.tahap4.edit', compact('kegiatan'));
}

public function updateTahap4(Request $request, $id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    $request->validate([
        'laporan_akhir' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
    ]);

    if ($request->hasFile('laporan_akhir')) {
        $file = $request->file('laporan_akhir');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('kegiatan', $fileName, 'public');

        $kegiatan->laporan_akhir = $filePath;
    }

    $kegiatan->status_global = $request->submit === 'ajukan' ? 'proses4' : 'draf4';
    $kegiatan->save();

    return redirect()->route('kegiatan.index')->with('success', 'Dokumen tahap 4 berhasil diperbarui.');
}

public function formRevisiTahap4($id)
{
    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $catatanRevisi = $kegiatan->validasiKegiatan
        ->where('status', 'revisi')
        ->where('tahap', 4)
        ->sortByDesc('created_at')
        ->first();

    return view('dokumen_kegiatan.tahap4.revisi', compact('kegiatan', 'catatanRevisi'));
}

public function submitRevisiTahap4(Request $request, $id)
{
    $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($id);

    $request->validate([
        'laporan_akhir' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
    ]);

    if ($request->hasFile('laporan_akhir')) {
        $file = $request->file('laporan_akhir');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('kegiatan', $fileName, 'public');

        $kegiatan->laporan_akhir = $filePath;
    }

    $kegiatan->status_global = 'proses4';
    $kegiatan->save();

    $logRevisi = $kegiatan->validasiKegiatan
        ->where('status', 'revisi')
        ->where('tahap', 4)
        ->sortByDesc('created_at')
        ->first();

    if ($logRevisi) {
        ValidasiKegiatan::where('kegiatan_id', $kegiatan->id)
            ->where('tahap', $logRevisi->tahap)
            ->where('peran', $logRevisi->peran)
            ->delete();
    }

    return redirect()->route('kegiatan.index')->with('success', 'Revisi dokumen tahap 4 berhasil diajukan ulang.');
}
}
