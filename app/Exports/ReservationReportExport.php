<?php

namespace App\Exports;

use App\Models\FacilityReservation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReservationReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $reservations;

    public function __construct($reservations)
    {
        $this->reservations = $reservations;
    }

    public function collection()
    {
        return $this->reservations;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Requester',
            'Facility',
            'Reservation Date',
            'Start Time',
            'End Time',
            'Purpose',
            'Status',
            'Created At',
        ];
    }

    public function map($reservation): array
    {
        return [
            $reservation->id,
            $reservation->user->name ?? 'N/A',
            $reservation->facility->name ?? 'N/A',
            $reservation->start_date?->format('M j, Y') ?? 'N/A',
            $reservation->start_time?->format('g:i A') ?? 'N/A',
            $reservation->end_time?->format('g:i A') ?? 'N/A',
            $reservation->title ?? 'N/A',
            ucfirst($reservation->status),
            $reservation->created_at?->format('M j, Y g:i A') ?? 'N/A',
        ];
    }
}
