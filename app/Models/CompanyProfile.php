<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'logo',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'currency_symbol',
        'currency_code',
    ];
}
