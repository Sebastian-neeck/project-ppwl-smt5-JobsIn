<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data dengan cara yang aman
        Application::query()->delete();
        Job::query()->delete();
        User::query()->delete();
        
        // ==================== CREATE USERS ====================
        
        // Create Admin User
        $adminUser = User::create([
            'name' => 'Admin JobStreet',
            'email' => 'admin@jobstreet.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jakarta',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create HRD Users (multiple companies)
        $hrdUsers = [];
        
        $companies = [
            [
                'name' => 'PT Tech Innovation Indonesia',
                'email' => 'hrd@techinnovation.id',
                'phone' => '081234567891',
                'address' => 'Jakarta',
            ],
            [
                'name' => 'Digital Creative Studio',
                'email' => 'hrd@digitalcreative.com',
                'phone' => '081234567892',
                'address' => 'Bandung',
            ],
            [
                'name' => 'PT Startup Sukses',
                'email' => 'hrd@startupsukses.com',
                'phone' => '081234567893',
                'address' => 'Surabaya',
            ],
            [
                'name' => 'Global Remote Solutions',
                'email' => 'hrd@globalremote.com',
                'phone' => '081234567894',
                'address' => 'Remote',
            ],
        ];
        
        foreach ($companies as $index => $company) {
            $hrdUsers[] = User::create([
                'name' => 'HRD ' . $company['name'],
                'email' => $company['email'],
                'password' => Hash::make('password123'),
                'role' => 'hrd',
                'company_name' => $company['name'],
                'phone' => $company['phone'],
                'address' => $company['address'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create Applicant Users (multiple applicants)
        $applicantUsers = [];
        
        $applicants = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '081234567895',
                'address' => 'Jakarta',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'phone' => '081234567896',
                'address' => 'Bandung',
            ],
            [
                'name' => 'Robert Johnson',
                'email' => 'robert@example.com',
                'phone' => '081234567897',
                'address' => 'Surabaya',
            ],
            [
                'name' => 'Lisa Wang',
                'email' => 'lisa@example.com',
                'phone' => '081234567898',
                'address' => 'Medan',
            ],
        ];
        
        foreach ($applicants as $applicant) {
            $applicantUsers[] = User::create([
                'name' => $applicant['name'],
                'email' => $applicant['email'],
                'password' => Hash::make('password123'),
                'role' => 'applicant',
                'phone' => $applicant['phone'],
                'address' => $applicant['address'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==================== CREATE JOBS ====================
        
        $jobTemplates = [
            // Tech Jobs
            [
                'title' => 'Senior PHP Laravel Developer',
                'description' => 'Kami mencari developer senior dengan pengalaman Laravel.',
                'requirements' => 'PHP 8+, Laravel 10+, MySQL, Redis, REST API',
                'location' => 'Jakarta',
                'type' => 'full_time',
                'salary_min' => 15000000.00,
                'salary_max' => 30000000.00,
            ],
            [
                'title' => 'Frontend React Developer',
                'description' => 'Mengembangkan user interface modern dengan React.js.',
                'requirements' => 'React.js, TypeScript, Tailwind CSS',
                'location' => 'Bandung',
                'type' => 'full_time',
                'salary_min' => 12000000.00,
                'salary_max' => 25000000.00,
            ],
            [
                'title' => 'DevOps Engineer',
                'description' => 'Mengelola infrastructure cloud dan CI/CD.',
                'requirements' => 'AWS, Docker, Kubernetes, Linux',
                'location' => 'Remote',
                'type' => 'remote',
                'salary_min' => 18000000.00,
                'salary_max' => 35000000.00,
            ],
        ];

        // Create jobs
        foreach ($hrdUsers as $hrdUser) {
            foreach ($jobTemplates as $template) {
                Job::create([
                    'user_id' => $hrdUser->id,
                    'title' => $template['title'],
                    'description' => $template['description'],
                    'requirements' => $template['requirements'],
                    'location' => $template['location'],
                    'type' => $template['type'],
                    'salary_min' => $template['salary_min'],
                    'salary_max' => $template['salary_max'],
                    'deadline' => now()->addDays(30),
                    'status' => 'active',
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now(),
                ]);
            }
        }

        // ==================== CREATE APPLICATIONS ====================
        
        $jobs = Job::all();
        
        foreach ($applicantUsers as $applicantUser) {
            // Each applicant applies to 2-3 random jobs
            $applicationCount = rand(2, 3);
            $randomJobs = $jobs->random($applicationCount);
            
            foreach ($randomJobs as $job) {
                $statuses = ['pending', 'reviewed', 'shortlisted', 'interview', 'accepted', 'rejected'];
                $weights = [30, 20, 15, 15, 10, 10];
                
                $randomStatus = $this->weightedRandom($statuses, $weights);
                
                // Initialize interview data
                $interviewStage = 'applied';
                $interviewResults = null;
                $interviewScheduledAt = null;
                $interviewNotes = null;
                
                // Set interview stage and results based on status
                if ($randomStatus === 'interview') {
                    $interviewStages = ['hr_interview', 'technical_interview', 'user_interview', 'final_interview'];
                    $interviewStage = $interviewStages[array_rand($interviewStages)];
                    
                    // 50% chance to have scheduled interview
                    if (rand(0, 1)) {
                        $interviewScheduledAt = now()->addDays(rand(1, 14));
                    }
                    
                    // Create interview results with proper structure
                    $interviewResults = [
                        $interviewStage => [
                            'result' => 'pending', // Default to pending
                            'score' => null,
                            'evaluation_notes' => null,
                            'evaluated_at' => null
                        ]
                    ];
                    
                } elseif ($randomStatus === 'accepted') {
                    $interviewStage = 'offered';
                    // Create complete interview results for accepted applications
                    $interviewResults = [
                        'hr_interview' => [
                            'result' => 'passed',
                            'score' => rand(75, 95),
                            'evaluation_notes' => 'Kandidat menunjukkan komunikasi yang baik.',
                            'evaluated_at' => now()->subDays(rand(5, 10))
                        ],
                        'technical_interview' => [
                            'result' => 'passed',
                            'score' => rand(80, 98),
                            'evaluation_notes' => 'Skill teknis sesuai dengan kebutuhan.',
                            'evaluated_at' => now()->subDays(rand(3, 7))
                        ],
                        'final_interview' => [
                            'result' => 'passed',
                            'score' => rand(85, 95),
                            'evaluation_notes' => 'Kandidat cocok dengan budaya perusahaan.',
                            'evaluated_at' => now()->subDays(rand(1, 3))
                        ]
                    ];
                    
                } elseif ($randomStatus === 'reviewed' || $randomStatus === 'shortlisted') {
                    $interviewStage = 'applied';
                }
                
                Application::create([
                    'job_id' => $job->id,
                    'user_id' => $applicantUser->id,
                    'cover_letter' => $this->generateCoverLetter($applicantUser->name, $job->title),
                    'resume' => 'resumes/' . Str::slug($applicantUser->name) . '_cv.pdf',
                    'status' => $randomStatus,
                    'notes' => $randomStatus != 'pending' ? $this->generateNotes($randomStatus) : null,
                    'interview_stage' => $interviewStage,
                    'interview_scheduled_at' => $interviewScheduledAt,
                    'interview_notes' => $interviewNotes,
                    'interview_results' => $interviewResults,
                    'created_at' => now()->subDays(rand(1, 15)),
                    'updated_at' => now(),
                ]);
            }
        }

        // ==================== OUTPUT SUCCESS MESSAGE ====================
        
        $this->command->info('=========================================');
        $this->command->info('Database seeded successfully!');
        $this->command->info('=========================================');
        $this->command->info('Test Credentials:');
        $this->command->info('Admin: admin@jobstreet.com / password123');
        $this->command->info('HRD 1: hrd@techinnovation.id / password123');
        $this->command->info('HRD 2: hrd@digitalcreative.com / password123');
        $this->command->info('Applicant 1: john@example.com / password123');
        $this->command->info('Applicant 2: jane@example.com / password123');
        $this->command->info('=========================================');
        $this->command->info('Statistics:');
        $this->command->info('Total Users: ' . User::count());
        $this->command->info('Total Jobs: ' . Job::count());
        $this->command->info('Total Applications: ' . Application::count());
        
        $interviewApps = Application::where('status', 'interview')->count();
        $this->command->info('Applications in Interview: ' . $interviewApps);
        $this->command->info('=========================================');
    }
    
    /**
     * Generate weighted random selection
     */
    private function weightedRandom($items, $weights)
    {
        $totalWeight = array_sum($weights);
        $random = mt_rand(1, $totalWeight);
        $currentWeight = 0;
        
        foreach ($items as $index => $item) {
            $currentWeight += $weights[$index];
            if ($random <= $currentWeight) {
                return $item;
            }
        }
        
        return $items[0];
    }
    
    /**
     * Generate cover letter text
     */
    private function generateCoverLetter($applicantName, $jobTitle)
    {
        $templates = [
            "Saya sangat tertarik dengan posisi {$jobTitle} yang diumumkan.",
            "Setelah membaca deskripsi pekerjaan untuk {$jobTitle}, saya merasa kualifikasi saya sangat sesuai.",
            "Saya menulis untuk melamar posisi {$jobTitle}.",
            "Dengan antusiasme yang besar, saya mengajukan lamaran untuk posisi {$jobTitle}.",
            "Saya tertarik untuk bergabung sebagai {$jobTitle} di perusahaan Anda."
        ];
        
        return $templates[array_rand($templates)];
    }
    
    /**
     * Generate notes for applications
     */
    private function generateNotes($status)
    {
        $notes = [
            'reviewed' => ['Lamaran sedang dalam proses review oleh tim HRD.'],
            'shortlisted' => ['Kandidat masuk shortlist untuk proses interview.'],
            'interview' => ['Menunggu konfirmasi jadwal interview.'],
            'accepted' => ['Selamat! Anda diterima untuk posisi ini.'],
            'rejected' => ['Terima kasih atas lamarannya, namun posisi sudah terisi.']
        ];
        
        return $notes[$status][array_rand($notes[$status])];
    }
}