<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyUser extends Model
{
    protected $table = 'company_users';
    protected $fillable = [
        'login',
        'email',
        'password_hash',
        'role',
    ];
    protected $casts = [
        'login' => 'string',
        'password_hash' => 'string',
        'role' => 'string',
    ];
}
