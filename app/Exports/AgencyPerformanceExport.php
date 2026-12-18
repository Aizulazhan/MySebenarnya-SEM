<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use App\Invoice;
use Maatwebsite\Excel\Concerns\FromArray;

class AgencyPerformanceExport implements FromArray
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        return [
            ['Agency Name', 'Assigned', 'Resolved', 'Avg Time (days)', 'Pending'], // Header row
            ...$this->data->map(function ($item) {
                return [
                    $item['agency_name'],
                    $item['assigned'],
                    $item['resolved'],
                    $item['avg_resolution_time'],
                    $item['pending'],
                ];
            })->toArray()
        ];
    }
}