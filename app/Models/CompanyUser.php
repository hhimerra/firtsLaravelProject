<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyUser newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyUser newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyUser query()
 * @mixin \Eloquent
 */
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
