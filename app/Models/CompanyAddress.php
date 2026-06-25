<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyAddress extends Model
{
    protected $table = 'company_address';
    protected $fillable =
        [
        'Address',
        ];
    protected $casts = [
        'Address' => 'string',
    ];
}
