<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyAddress newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyAddress newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyAddress query()
 * @mixin \Eloquent
 */
class CompanyAddress extends Model
{
    protected $table = 'company_addresses';
    protected $fillable =
        [
        'address', 'company_id',
        ];
    protected $casts = [
        'address' => 'string',
    ];
}
