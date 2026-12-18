<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyInquiryHistory extends Model
{
    protected $table = 'agency_inquiry_history';
    protected $primaryKey = 'historyID';

    protected $fillable = [
        'agencyID',
        'inquiryID',
        'status',
        'category',
        'statusChangedAt',
        'updatedBy',
        'updateDetails',
        'communicationLog',
        'created_at',
        'updated_at'
    ];

    public $timestamps = true;

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agencyID');
    }

    public function inquiry()
    {
        return $this->belongsTo(Submission::class, 'inquiryID', 'id');
    }
}
