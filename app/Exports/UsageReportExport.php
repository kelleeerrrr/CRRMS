<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsageReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['reservations']);
    }

    public function headings(): array
    {
        return [
            'Facility',
            'Total Reservations',
            'Approved',
            'Period Start',
            'Period End',
        ];
    }

    public function map($reservation): array
    {
        return [
            $reservation->facility->name ?? 'N/A',
            $reservation->total_reservations,
            $reservation->approved,
            $this->data['period']['start']?->format('M j, Y') ?? 'N/A',
            $this->data['period']['end']?->format('M j, Y') ?? 'N/A',
        ];
    }
}
