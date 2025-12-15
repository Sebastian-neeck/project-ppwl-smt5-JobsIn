<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Cek dulu kolom mana yang belum ada, baru tambahkan
            
            // Company fields untuk HRD
            if (!Schema::hasColumn('users', 'company_name')) {
                $table->string('company_name')->nullable()->after('email');
            }
            
            if (!Schema::hasColumn('users', 'company_description')) {
                $table->text('company_description')->nullable()->after('company_name');
            }
            
            if (!Schema::hasColumn('users', 'company_logo')) {
                $table->string('company_logo')->nullable()->after('company_description');
            }
            
            // Profile fields untuk semua user
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('company_logo');
            }
            
            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
            
            if (!Schema::hasColumn('users', 'photo')) {
                $table->string('photo')->nullable()->after('address');
            }
            
            if (!Schema::hasColumn('users', 'resume')) {
                $table->string('resume')->nullable()->after('photo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom yang kita tambahkan (tapi hati-hati dengan data)
            $columnsToDrop = [
                'company_name',
                'company_description', 
                'company_logo',
                'phone',
                'address',
                'photo',
                'resume'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};