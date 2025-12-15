<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'company_name',        
    'company_description',   
    'company_logo',        
    'phone',               
    'address',                 
    'photo',               
    'resume',              
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ===== ROLE CHECK METHODS =====
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isHRD()
    {
        return $this->role === 'hrd';
    }

    public function isApplicant()
    {
        return $this->role === 'applicant';
    }

    // ===== RELATIONSHIPS =====
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}