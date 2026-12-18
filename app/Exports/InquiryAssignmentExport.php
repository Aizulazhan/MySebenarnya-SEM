<?php
namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class InquiryAssignmentExport implements FromView
{
    protected $grouped;
    protected $request;

    public function __construct($grouped, $request)
    {
        $this->grouped = $grouped;
        $this->request = $request;
    }

    public function view(): View
    {
        return view('excel.report', [
            'grouped' => $this->grouped,
            'request' => $this->request
        ]);
    }
}