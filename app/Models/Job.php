<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'requirements',
        'location',
        'type',
        'salary_min',  // DECIMAL(18,2)
        'salary_max',  // DECIMAL(18,2)
        'deadline',
        'status'
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Scope untuk filter
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('deadline', '<', now());
    }

    public function scopeNotExpired($query)
    {
        return $query->where('deadline', '>=', now());
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    public function scopeWithSalaryRange($query, $minSalary, $maxSalary)
    {
        return $query->when($minSalary, function($q) use ($minSalary) {
            $q->where('salary_max', '>=', $minSalary)
              ->orWhereNull('salary_max');
        })->when($maxSalary, function($q) use ($maxSalary) {
            $q->where('salary_min', '<=', $maxSalary)
              ->orWhereNull('salary_min');
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // Accessors & Mutators
    public function getTypeLabelAttribute()
    {
        $labels = [
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'contract' => 'Kontrak',
            'remote' => 'Remote'
        ];
        
        return $labels[$this->type] ?? $this->type;
    }

    public function getFormattedSalaryMinAttribute()
    {
        if (!$this->salary_min) return null;
        return 'Rp ' . number_format($this->salary_min, 0, ',', '.');
    }

    public function getFormattedSalaryMaxAttribute()
    {
        if (!$this->salary_max) return null;
        return 'Rp ' . number_format($this->salary_max, 0, ',', '.');
    }

    public function getSalaryRangeAttribute()
    {
        if ($this->salary_min && $this->salary_max) {
            return 'Rp ' . number_format($this->salary_min, 0, ',', '.') . 
                   ' - Rp ' . number_format($this->salary_max, 0, ',', '.');
        } elseif ($this->salary_min) {
            return 'Mulai Rp ' . number_format($this->salary_min, 0, ',', '.');
        } elseif ($this->salary_max) {
            return 'Sampai Rp ' . number_format($this->salary_max, 0, ',', '.');
        }
        
        return 'Negosiasi';
    }

    public function getIsExpiredAttribute()
    {
        return $this->deadline < now();
    }

    public function getDaysLeftAttribute()
    {
        if ($this->is_expired) return 0;
        
        return now()->diffInDays($this->deadline, false);
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'active' => 'Aktif',
            'inactive' => 'Nonaktif'
        ];
        
        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => '<span class="badge bg-success">Aktif</span>',
            'inactive' => '<span class="badge bg-secondary">Nonaktif</span>'
        ];
        
        return $badges[$this->status] ?? '<span class="badge bg-light text-dark">' . $this->status . '</span>';
    }

    // Validation rules
    public static function validationRules($forUpdate = false)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'location' => 'required|string|max:255',
            'type' => 'required|in:full_time,part_time,contract,remote',
            'salary_min' => 'nullable|numeric|min:0|max:99999999999999.99',
            'salary_max' => 'nullable|numeric|min:0|max:99999999999999.99',
            'deadline' => 'required|date|after:today',
            'status' => 'required|in:active,inactive'
        ];

        if (!$forUpdate) {
            unset($rules['status']); // Status otomatis 'active' untuk create
        }

        return $rules;
    }

    public static function validationMessages()
    {
        return [
            'salary_min.max' => 'Minimum salary cannot exceed Rp 99,999,999,999,999.99',
            'salary_max.max' => 'Maximum salary cannot exceed Rp 99,999,999,999,999.99',
            'salary_max.gt' => 'Maximum salary must be greater than minimum salary',
            'deadline.after' => 'Deadline must be after today',
        ];
    }

    // Business logic methods
    public function canApply()
    {
        return $this->status === 'active' && !$this->is_expired;
    }

    public function totalApplications()
    {
        return $this->applications()->count();
    }

    public function pendingApplications()
    {
        return $this->applications()->where('status', 'pending')->count();
    }

    public function acceptedApplications()
    {
        return $this->applications()->where('status', 'accepted')->count();
    }

    // Mutator untuk memastikan format decimal
    public function setSalaryMinAttribute($value)
    {
        $this->attributes['salary_min'] = $value ? round($value, 2) : null;
    }

    public function setSalaryMaxAttribute($value)
    {
        $this->attributes['salary_max'] = $value ? round($value, 2) : null;
    }

    // Format deadline untuk display
    public function getFormattedDeadlineAttribute()
    {
        return $this->deadline->format('d M Y');
    }

    public function getFormattedDeadlineFullAttribute()
    {
        return $this->deadline->format('l, d F Y');
    }

    // Check if job belongs to HRD
    public function belongsToHRD($hrdId)
    {
        return $this->user_id == $hrdId;
    }

    // Get similar jobs (based on location or type)
    public function similarJobs($limit = 5)
    {
        return self::where('id', '!=', $this->id)
            ->where('status', 'active')
            ->where(function($query) {
                $query->where('location', 'like', "%{$this->location}%")
                      ->orWhere('type', $this->type);
            })
            ->where('deadline', '>=', now())
            ->limit($limit)
            ->get();
    }
}