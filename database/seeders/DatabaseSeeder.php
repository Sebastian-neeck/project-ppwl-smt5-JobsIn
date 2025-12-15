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
                'description' => 'Kami mencari developer senior dengan pengalaman Laravel untuk mengembangkan aplikasi web skala besar. Tanggung jawab termasuk architect system, code review, dan mentoring junior developer.',
                'requirements' => 'PHP 8+, Laravel 10+, MySQL, Redis, REST API, Git, Docker, AWS',
                'location' => 'Jakarta',
                'type' => 'full_time',
                'salary_min' => 15000000,
                'salary_max' => 30000000,
            ],
            [
                'title' => 'Frontend React Developer',
                'description' => 'Mengembangkan user interface modern dengan React.js dan Next.js. Bekerja dalam tim agile untuk membuat aplikasi web yang responsif dan performa tinggi.',
                'requirements' => 'React.js, Next.js, TypeScript, Tailwind CSS, Redux, REST API',
                'location' => 'Bandung',
                'type' => 'full_time',
                'salary_min' => 12000000,
                'salary_max' => 25000000,
            ],
            [
                'title' => 'DevOps Engineer',
                'description' => 'Mengelola infrastructure cloud, CI/CD pipeline, dan implementasi best practices untuk deployment dan monitoring aplikasi.',
                'requirements' => 'AWS, Docker, Kubernetes, Terraform, Jenkins, Linux, Bash',
                'location' => 'Remote',
                'type' => 'remote',
                'salary_min' => 18000000,
                'salary_max' => 35000000,
            ],
            [
                'title' => 'UI/UX Designer',
                'description' => 'Mendesain user experience yang menarik dan user-friendly untuk aplikasi mobile dan web. Membuat prototype dan melakukan user testing.',
                'requirements' => 'Figma, Adobe XD, UI/UX Design, Prototyping, User Research',
                'location' => 'Jakarta',
                'type' => 'full_time',
                'salary_min' => 8000000,
                'salary_max' => 18000000,
            ],
            [
                'title' => 'Mobile Developer (Flutter)',
                'description' => 'Mengembangkan aplikasi mobile cross-platform dengan Flutter. Membuat aplikasi untuk iOS dan Android dari single codebase.',
                'requirements' => 'Flutter, Dart, Firebase, REST API, Git, Mobile Development',
                'location' => 'Surabaya',
                'type' => 'contract',
                'salary_min' => 10000000,
                'salary_max' => 20000000,
            ],
            [
                'title' => 'Data Scientist',
                'description' => 'Menganalisis data, membangun model machine learning, dan memberikan insights untuk pengambilan keputusan bisnis.',
                'requirements' => 'Python, R, SQL, Machine Learning, Statistics, Data Visualization',
                'location' => 'Jakarta',
                'type' => 'full_time',
                'salary_min' => 20000000,
                'salary_max' => 40000000,
            ],
            [
                'title' => 'Digital Marketing Specialist',
                'description' => 'Mengelola kampanye digital marketing, SEO, social media, dan content marketing untuk meningkatkan brand awareness dan sales.',
                'requirements' => 'Digital Marketing, SEO, Google Analytics, Social Media, Content Creation',
                'location' => 'Remote',
                'type' => 'part_time',
                'salary_min' => 5000000,
                'salary_max' => 10000000,
            ],
            [
                'title' => 'Quality Assurance Engineer',
                'description' => 'Melakukan testing manual dan automated untuk memastikan kualitas aplikasi. Membuat test plan dan test case.',
                'requirements' => 'Manual Testing, Automated Testing, Selenium, JIRA, Test Planning',
                'location' => 'Bandung',
                'type' => 'full_time',
                'salary_min' => 7000000,
                'salary_max' => 15000000,
            ],
            [
                'title' => 'System Administrator',
                'description' => 'Mengelola server, network, dan IT infrastructure. Memastikan availability dan security system.',
                'requirements' => 'Linux, Windows Server, Networking, Security, Cloud Infrastructure',
                'location' => 'Jakarta',
                'type' => 'full_time',
                'salary_min' => 9000000,
                'salary_max' => 18000000,
            ],
            [
                'title' => 'Content Writer Part Time',
                'description' => 'Menulis artikel, blog posts, dan content marketing untuk website dan social media.',
                'requirements' => 'Writing, SEO, Content Marketing, Research, Bahasa Indonesia/English',
                'location' => 'Remote',
                'type' => 'part_time',
                'salary_min' => 3000000,
                'salary_max' => 6000000,
            ],
            [
                'title' => 'Project Manager',
                'description' => 'Mengelola project IT dari planning hingga delivery. Mengkoordinasi tim dan stakeholder.',
                'requirements' => 'Project Management, Agile/Scrum, JIRA, Communication, Leadership',
                'location' => 'Jakarta',
                'type' => 'full_time',
                'salary_min' => 20000000,
                'salary_max' => 35000000,
            ],
            [
                'title' => 'Backend Developer (Node.js)',
                'description' => 'Membangun RESTful API dan microservices dengan Node.js dan Express.js.',
                'requirements' => 'Node.js, Express.js, MongoDB, REST API, Microservices, Docker',
                'location' => 'Yogyakarta',
                'type' => 'remote',
                'salary_min' => 12000000,
                'salary_max' => 25000000,
            ],
            [
                'title' => 'Cyber Security Analyst',
                'description' => 'Memantau dan melindungi system dari ancaman cyber security. Melakukan penetration testing.',
                'requirements' => 'Cyber Security, Network Security, Penetration Testing, SIEM, Firewall',
                'location' => 'Jakarta',
                'type' => 'full_time',
                'salary_min' => 18000000,
                'salary_max' => 30000000,
            ],
            [
                'title' => 'Business Analyst',
                'description' => 'Menganalisis kebutuhan bisnis dan menerjemahkannya ke dalam requirements teknis.',
                'requirements' => 'Business Analysis, Requirements Gathering, UML, SQL, Communication',
                'location' => 'Bandung',
                'type' => 'contract',
                'salary_min' => 10000000,
                'salary_max' => 20000000,
            ],
            [
                'title' => 'Technical Support Specialist',
                'description' => 'Memberikan technical support kepada customer dan troubleshooting masalah teknis.',
                'requirements' => 'Technical Support, Troubleshooting, Customer Service, IT Knowledge',
                'location' => 'Remote',
                'type' => 'part_time',
                'salary_min' => 4000000,
                'salary_max' => 8000000,
            ],
        ];

        // Create jobs for each HRD user
        foreach ($hrdUsers as $hrdUser) {
            // Each HRD gets 3-4 jobs
            $randomJobCount = rand(3, 4);
            $selectedJobs = array_rand($jobTemplates, $randomJobCount);
            
            if (!is_array($selectedJobs)) {
                $selectedJobs = [$selectedJobs];
            }
            
            foreach ($selectedJobs as $jobIndex) {
                $template = $jobTemplates[$jobIndex];
                
                // Add some variation to deadlines
                $deadlineDays = rand(10, 60);
                
                Job::create([
                    'user_id' => $hrdUser->id,
                    'title' => $template['title'],
                    'description' => $template['description'],
                    'requirements' => $template['requirements'],
                    'location' => $template['location'],
                    'type' => $template['type'],
                    'salary_min' => $template['salary_min'],
                    'salary_max' => $template['salary_max'],
                    'deadline' => now()->addDays($deadlineDays),
                    'status' => 'active',
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now(),
                ]);
            }
        }

        // ==================== CREATE APPLICATIONS ====================
        
        // Create applications for some jobs
        $jobs = Job::all();
        
        foreach ($applicantUsers as $applicantUser) {
            // Each applicant applies to 2-3 random jobs
            $applicationCount = rand(2, 3);
            $randomJobs = $jobs->random($applicationCount);
            
            foreach ($randomJobs as $job) {
                $statuses = ['pending', 'reviewed', 'accepted', 'rejected'];
                $weights = [40, 30, 15, 15]; // Probability weights
                
                $randomStatus = $this->weightedRandom($statuses, $weights);
                
                Application::create([
                    'job_id' => $job->id,
                    'user_id' => $applicantUser->id,
                    'cover_letter' => $this->generateCoverLetter($applicantUser->name, $job->title),
                    'resume' => 'resumes/' . Str::slug($applicantUser->name) . '_cv.pdf',
                    'status' => $randomStatus,
                    'notes' => $randomStatus != 'pending' ? $this->generateNotes($randomStatus) : null,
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
            "Saya sangat tertarik dengan posisi {$jobTitle} yang diumumkan. Dengan pengalaman yang relevan dan passion di bidang ini, saya yakin dapat memberikan kontribusi yang signifikan untuk perusahaan.",
            "Setelah membaca deskripsi pekerjaan untuk {$jobTitle}, saya merasa kualifikasi dan pengalaman saya sangat sesuai dengan kebutuhan perusahaan. Saya memiliki track record yang terbukti dalam bidang terkait.",
            "Saya menulis untuk melamar posisi {$jobTitle}. Latar belakang pendidikan dan pengalaman kerja saya telah mempersiapkan saya dengan baik untuk peran ini dan tantangan yang menyertainya.",
            "Dengan antusiasme yang besar, saya mengajukan lamaran untuk posisi {$jobTitle}. Saya percaya bahwa kombinasi skill teknis dan soft skill yang saya miliki akan bermanfaat bagi tim dan perusahaan.",
            "Saya tertarik untuk bergabung sebagai {$jobTitle} di perusahaan Anda. Pengalaman saya dalam project serupa dan kemampuan problem-solving akan membantu mencapai tujuan perusahaan."
        ];
        
        return $templates[array_rand($templates)];
    }
    
    /**
     * Generate notes for applications
     */
    private function generateNotes($status)
    {
        $notes = [
            'reviewed' => [
                'Lamaran sedang dalam proses review oleh tim HRD.',
                'CV telah diterima dan sedang ditinjau oleh departemen terkait.',
                'Kandidat memenuhi kualifikasi awal, menunggu jadwal interview.',
            ],
            'accepted' => [
                'Kandidat diterima! Silakan hubungi untuk proses selanjutnya.',
                'Selamat! Anda diterima untuk posisi ini.',
                'Lamaran diterima, harap konfirmasi ketersediaan untuk interview.',
            ],
            'rejected' => [
                'Terima kasih atas lamarannya, namun posisi sudah terisi.',
                'Kami menghargai minat Anda, tetapi kami memutuskan untuk melanjutkan dengan kandidat lain.',
                'Terima kasih telah melamar, namun untuk saat ini kami tidak dapat melanjutkan aplikasi Anda.',
            ]
        ];
        
        return $notes[$status][array_rand($notes[$status])];
    }
}