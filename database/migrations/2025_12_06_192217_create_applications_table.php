<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('cover_letter');
            $table->string('resume');
            
            // STATUS DENGAN 6 OPTIONS
            $table->enum('status', [
                'pending', 
                'reviewed', 
                'shortlisted',
                'interview', 
                'accepted', 
                'rejected'
            ])->default('pending');
            
            $table->text('notes')->nullable();
            
            // INTERVIEW FIELDS LANGSUNG DI SINI
            $table->string('interview_stage')->default('applied');
            $table->timestamp('interview_scheduled_at')->nullable();
            $table->text('interview_notes')->nullable();
            $table->json('interview_results')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};