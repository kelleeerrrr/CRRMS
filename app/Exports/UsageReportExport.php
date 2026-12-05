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
        return collect($this->data['resources']);
    }

    public function headings(): array
    {
        return [
            'Resource ID',
            'Resource Name',
            'Category',
            'Owner',
            'Availability',
            'Usage Count',
            'Last Used',
        ];
    }

    public function map($resource): array
    {
        return [
            $resource->id,
            $resource->name ?? 'N/A',
            ucfirst($resource->category ?? 'N/A'),
            $resource->owner_type === 'school' ? 'School' : ($resource->owner->name ?? 'User'),
            $resource->status === 'available' && $resource->available_quantity > 0 ? 'Available' : 'Unavailable',
            $resource->borrowRequests()->count() ?? 0,
            $resource->borrowRequests()->latest()->first()?->created_at?->format('M j, Y') ?? 'Never',
        ];
    }
}
