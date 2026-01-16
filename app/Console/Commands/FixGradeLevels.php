<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RegisteredUsers;

class FixGradeLevels extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:grade-levels';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix grade_level field for existing users by copying from year_level';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fixing grade levels for existing users...');

        // Get all users where grade_level is null or empty
        $users = RegisteredUsers::whereNull('grade_level')
            ->orWhere('grade_level', '')
            ->orWhere('grade_level', 'N/A')
            ->get();

        $count = 0;
        foreach ($users as $user) {
            if ($user->year_level) {
                $user->grade_level = $user->year_level;
                $user->save();
                $count++;
                $this->line("Updated {$user->fullname}: grade_level set to {$user->year_level}");
            }
        }

        $this->info("Successfully updated {$count} users.");
        return 0;
    }
}
