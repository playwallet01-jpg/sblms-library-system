<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing users with default grade levels based on their year_level
        DB::table('registered_users')->whereNull('grade_level')->update([
            'grade_level' => DB::raw("
                CASE 
                    WHEN year_level = '1st Year' THEN '1st Year'
                    WHEN year_level = '2nd Year' THEN '2nd Year'
                    WHEN year_level = '3rd Year' THEN '3rd Year'
                    WHEN year_level = '4th Year' THEN '4th Year'
                    WHEN role = 'Student' THEN '1st Year'
                    WHEN role = 'Faculty' THEN 'Faculty'
                    ELSE 'N/A'
                END
            ")
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Set grade_level back to null for users
        DB::table('registered_users')->update(['grade_level' => null]);
    }
};
