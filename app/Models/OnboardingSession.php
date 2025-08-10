<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardingSession extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'hashed_password',
        'company_name',
        'subdomain',
        'industry',
        'company_size',
        'logo_path',
        'billing_name',
        'billing_address',
        'country',
        'phone_number',
        'status',
    ];
}
