<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DepartmentReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['users']);
    }

    public function headings(): array
    {
        return [
            'Department',
            'Total Users',
            'Total Reservations',
        ];
    }

    public function map($item): array
    {
        $reservations = collect($this->data['reservations'])
            ->where('department_id', $item->department_id)
            ->first();

        return [
            $item->department->name ?? 'N/A',
            $item->total_users,
            $reservations->total_reservations ?? 0,
        ];
    }
}
