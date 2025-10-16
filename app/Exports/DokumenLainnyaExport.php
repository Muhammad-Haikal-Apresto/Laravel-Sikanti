<?php

namespace App\Exports;

use App\Models\DokumenLainnya;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
class DokumenLainnyaExport implements FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings ,\Maatwebsite\Excel\Concerns\WithMapping
{
    protected Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query->get();
    }

    public function headings(): array
    {
        return [
            'Nomor Dokumen',
            'Nama Dokumen',
            'Tanggal Dokumen',
            'User'
        ];
    }

    public function map($dokumen): array
    {
        return [
            $dokumen->nomor_dokumen,
            $dokumen->nama_dokumen,
            $dokumen->tanggal_dokumen,
            optional($dokumen->user)->name ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]], // Header baris ke-1 tebal
        ];
    }
}
