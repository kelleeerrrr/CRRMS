<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EquipmentReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $requests;

    public function __construct($requests)
    {
        $this->requests = $requests;
    }

    public function collection()
    {
        return $this->requests;
    }

    public function headings(): array
    {
        return [
            'ID',
            'User',
            'Purpose',
            'Borrow Date',
            'Return Date',
            'Status',
            'Created At',
        ];
    }

    public function map($request): array
    {
        return [
            $request->id,
            $request->user->name ?? 'N/A',
            $request->purpose ?? 'N/A',
            $request->borrow_date?->format('M j, Y') ?? 'N/A',
            $request->return_date?->format('M j, Y') ?? 'N/A',
            ucfirst(str_replace('_', ' ', $request->status)),
            $request->created_at?->format('M j, Y g:i A') ?? 'N/A',
        ];
    }
}
