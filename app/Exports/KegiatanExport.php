<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KegiatanExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data->map(function ($item) {
            return [
                'Nomor Kegiatan'   => $item->nomor_kegiatan,
                'Nama Kegiatan'    => $item->nama_kegiatan,
                'Ketua Kegiatan'   => $item->ketua_kegiatan,
                'Tanggal Kegiatan' => $item->tanggal_kegiatan,
                'Status Global'    => $item->status_global,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nomor Kegiatan',
            'Nama Kegiatan',
            'Ketua Kegiatan',
            'Tanggal Kegiatan',
            'Status Global',
        ];
    }
}
