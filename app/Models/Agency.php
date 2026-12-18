<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail; // Import the interface
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Agency extends Authenticatable implements MustVerifyEmail
{
    use HasFactory;
    use Notifiable;

    protected $primaryKey = 'agencyID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'username', 'agencyType', 'email', 'phoneNum', 'address', 'jurisdiction', 'password',
    ];

    protected $hidden = [
        'remember_token',
    ];

    public function inquiryAssignments()
    {
        return $this->hasMany(InquiryAssignment::class, 'agencyID', 'agencyID');
    }
}
