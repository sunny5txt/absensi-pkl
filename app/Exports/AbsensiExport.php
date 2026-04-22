<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AbsensiExport implements FromCollection, WithHeadings
{
    protected $tanggal;
    protected $user;

    public function __construct($tanggal = null, $user = null)
    {
        $this->tanggal = $tanggal;
        $this->user = $user;
    }

    public function collection()
    {
        $query = Absensi::with('user');

        // filter tanggal
        if ($this->tanggal) {
            $query->whereDate('tanggal', $this->tanggal);
        }

        // filter user
        if ($this->user) {
            $query->where('user_id', $this->user);
        }

        return $query->get()->map(function ($item) {
            return [
                'nama'        => $item->user->name ?? '-',
                'tanggal'     => $item->tanggal,
                'jam_masuk'   => $item->jam_datang,
                'jam_pulang'  => $item->jam_pulang,
                'status'      => $item->status_datang,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Tanggal',
            'Jam Masuk',
            'Jam Pulang',
            'Status',
        ];
    }
}