<?php
namespace App\Models;

use App\Models\Submission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'service_type_id', // now stores the name
        'category_id',     // now stores the name
        'platform_id',     // now stores the name
        'status',
        'title',
        'description',
        'account_id',
        'content_urls', // add this line
    ];

    // Add this to cast content_urls as array if you use JSON column
    protected $casts = [
        'content_urls' => 'array',
        'screenshot_paths' => 'array',
        'other_paths' => 'array',
    ];

    public function serviceType()
    {
        return $this->belongsTo(ReferenceType::class, 'service_type_id')->where('type', 'service_type');
    }

    public function category()
    {
        return $this->belongsTo(ReferenceType::class, 'category_id')->where('type', 'category');
}

    public function platform()
    {
        return $this->belongsTo(ReferenceType::class, 'platform_id')->where('type', 'platform');
    }

    // Relationship: Get all agency inquiry history records for this submission
    public function agencyInquiryHistories()
    {
        return $this->hasMany(AgencyInquiryHistory::class, 'inquiryID', 'id');
    }
}

