<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InquiryAssignment extends Model
{
    use HasFactory;

    protected $primaryKey = 'assignmentID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $casts = [
        'assignDate' => 'date',
    ];

    protected $fillable = [
        'adminID',
        'inquiryID',
        'agencyID',
        'assignDate',
        'comments',
        'assignmentStatus',
        'rejectionReason',
        'note',
        'file_path',
        'explanation',
    ];

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class, 'inquiryID', 'inquiryID');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'assignmentID', 'assignmentID');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agencyID', 'agencyID');
    }
}
