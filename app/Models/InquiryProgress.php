<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class InquiryProgress extends Model
{
    use HasFactory;

    protected $casts = [
        'updateAt' => 'date',
    ];

    protected $fillable = [
        'assignmentID',
        'inquiryID',
        'userID',
        'updateAt',
        'updateBy',
        'tempStatus',
        'officerName',
        'action',
    ];

    public function inquiry()
    {
    return $this->belongsTo(Inquiry::class, 'inquiryID', 'inquiryID');
    }
}
