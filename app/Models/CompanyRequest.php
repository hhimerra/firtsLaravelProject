<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'status',
    ];
    protected $casts = [
        'date' => 'date',
        'time' => 'time',
        'employee_name' => 'string',
        'work_type' => 'string',
        'is_emergency' => 'boolean',
        'apartment' => 'string',
        'project_number' => 'string',
        'status' => 'string',
    ];
}
