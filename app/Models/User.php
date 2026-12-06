<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $with = ['company'];

    protected $fillable = [
        'name',
        'fullname',
        'email',
        'password',
        'image',
        'province',
        'district',
        'wards',
        'location_detail',
        'mobile',
        'role',
        'status',
        'is_open_to_work',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_open_to_work' => 'boolean',
    ];

    public function company()
    {
        return $this->hasOne(Company::class, 'user_id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class, 'user_id');
    }

    public function resumes()
    {
        return $this->hasMany(Resume::class, 'user_id');
    }

    public function followedCompanies()
    {
        return $this->belongsToMany(User::class, 'company_followers', 'user_id', 'employer_id')->withTimestamps();
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'company_followers', 'employer_id', 'user_id')->withTimestamps();
    }

    /* Backward-compatible accessors reading from normalized `companies` table */
    public function getCompanyNameAttribute()
    {
        return $this->company?->company_name;
    }

    public function getCompanyWebsiteAttribute()
    {
        return $this->company?->company_website;
    }

    public function getCompanyDescriptionAttribute()
    {
        return $this->company?->company_description;
    }

    public function getCompanySizeAttribute()
    {
        return $this->company?->company_size;
    }

    public function getCompanyIndustryAttribute()
    {
        return $this->company?->company_industry;
    }

    public function getCompanyCoverAttribute()
    {
        return $this->company?->company_cover;
    }

    public function getCompanyFacebookAttribute()
    {
        return $this->company?->company_facebook;
    }

    public function getTaxCodeAttribute()
    {
        return $this->company?->tax_code;
    }

    public function getBusinessLicenseAttribute()
    {
        return $this->company?->business_license;
    }
}
