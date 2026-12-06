<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePackage extends Model
{
    protected $table = 'service_packages';

    protected $fillable = [
        'code',
        'name',
        'price',
        'duration_days',
        'job_limit',
        'allow_featured',
        'badge_label',
        'description',
        'features_json',
        'is_active',
    ];

    protected $casts = [
        'price' => 'integer',
        'duration_days' => 'integer',
        'job_limit' => 'integer',
        'allow_featured' => 'boolean',
        'features_json' => 'array',
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(EmployerOrder::class, 'package_id');
    }
}
