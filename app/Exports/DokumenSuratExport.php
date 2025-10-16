<?php

namespace App\Exports;

use App\Models\DokumenSurat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DokumenSuratExport implements FromCollection, WithHeadings
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query->get([
            'id',
            'nomor_surat',
            'perihal',
            'tanggal_surat',
            'category_id',
            'user_id',
            'created_at',
        ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nomor Surat',
            'Perihal',
            'Tanggal Surat',
            'Kategori ID',
            'User ID',
            'Created At',
        ];
    }
}
