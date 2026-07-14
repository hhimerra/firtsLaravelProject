<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $time
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyRequest query()
 * @mixin \Eloquent
 */
class CompanyRequest extends Model
{
    protected $table = 'company_requests';
    protected $fillable = [
        'company_id',
        'address_id',
        'entrance',
        'date',
        'time',
        'employee_name',
        'work_type',
        'is_emergency',
        'apartment',
        'project_number',
        'comment',
        'status',
        'created_by',
    ];
    protected $casts = [
        'date' => 'date',
        'employee_name' => 'string',
        'work_type' => 'string',
        'is_emergency' => 'boolean',
        'apartment' => 'string',
        'project_number' => 'string',
        'comment' => 'string',
        'status' => 'string',
    ];
}
