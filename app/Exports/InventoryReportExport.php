<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $inventory;

    public function __construct($inventory)
    {
        $this->inventory = $inventory;
    }

    public function collection()
    {
        return $this->inventory;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Item',
            'Category',
            'Location',
            'Quantity',
            'Min Stock',
            'Status',
        ];
    }

    public function map($item): array
    {
        return [
            $item->id,
            $item->item->name ?? 'N/A',
            $item->item->category ?? 'N/A',
            $item->location->name ?? 'N/A',
            $item->quantity,
            $item->min_stock,
            $item->quantity <= $item->min_stock ? 'Low Stock' : 'In Stock',
        ];
    }
}
