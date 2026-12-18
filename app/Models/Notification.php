<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender',
        'senderType',
        'receiver',
        'receiverType',
        'assignmentID',
        'notification_type',
        'message',
    ];

    public function assignment()
    {
        return $this->belongsTo(InquiryAssignment::class, 'assignmentID', 'assignmentID');
    }

    public function scopeForAdmin($query)
{
    return $query->where('receiverType', 'admin');
}
}
