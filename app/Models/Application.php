<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'user_id',
        'cover_letter',
        'resume',
        'status',
        'notes',
        'interview_stage',
        'interview_scheduled_at',
        'interview_notes',
        'interview_results'
    ];

    protected $casts = [
        'interview_scheduled_at' => 'datetime',
        'interview_results' => 'array'
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute()
    {
        return [
            'pending' => 'Menunggu',
            'reviewed' => 'Ditinjau',
            'shortlisted' => 'Lolos Seleksi',
            'interview' => 'Interview',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak'
        ][$this->status] ?? $this->status;
    }

    public function getInterviewStageLabelAttribute()
    {
        return [
            'applied' => 'Melamar',
            'hr_interview' => 'Interview HR',
            'technical_interview' => 'Interview Teknis',
            'user_interview' => 'Interview User',
            'final_interview' => 'Interview Final',
            'offered' => 'Penawaran'
        ][$this->interview_stage] ?? $this->interview_stage;
    }

    public function getNextStage()
    {
        $stages = [
            'applied' => 'hr_interview',
            'hr_interview' => 'technical_interview',
            'technical_interview' => 'user_interview',
            'user_interview' => 'final_interview',
            'final_interview' => 'offered',
            'offered' => null
        ];

        return $stages[$this->interview_stage] ?? null;
    }

    public function getPreviousStage()
    {
        $stages = [
            'hr_interview' => 'applied',
            'technical_interview' => 'hr_interview',
            'user_interview' => 'technical_interview',
            'final_interview' => 'user_interview',
            'offered' => 'final_interview',
            'applied' => null
        ];

        return $stages[$this->interview_stage] ?? null;
    }
}