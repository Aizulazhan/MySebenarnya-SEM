<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inquiry extends Model
{
    use HasFactory;

    protected $primaryKey = 'inquiryID';
    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $casts = [
        'submissionDate' => 'date',
    ];

    protected $fillable = [
        'userID',
        'title',
        'evidence',
        'submissionDate',
        'inquiryStatus',
        'categoryName',
        'categoryDescription',
    ];

    public function progressLogs()
    {
        return $this->hasMany(InquiryProgress::class, 'inquiryID', 'inquiryID');
    }

    public function assignments()
    {
        return $this->hasMany(InquiryAssignment::class, 'inquiryID', 'inquiryID')
        ->orderByDesc('assignDate')
        ->orderByDesc('assignmentID');
    }
    public function user()
{
    return $this->belongsTo(User::class, 'userID', 'userID');
}
}

