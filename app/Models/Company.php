<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $table = 'companies';

    protected $fillable = [
        'user_id',
        'company_name',
        'tax_code',
        'business_license',
        'company_website',
        'company_description',
        'company_size',
        'company_industry',
        'company_cover',
        'company_facebook',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
