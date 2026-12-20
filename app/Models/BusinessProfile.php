<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    protected $fillable = [
        'owner_name',
        'company_name',
        'company_logo',
        'company_email',
        'company_phone',
        'company_address',
        'country',
        'currency',
        'business_type',
        'tax_id',
        'vat_id',
        'website',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
