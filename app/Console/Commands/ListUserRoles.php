<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ListUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:list-user-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all users and their assigned roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("=== All Users and Their Roles ===\n");

        $users = User::with('roles')->get();

        if ($users->isEmpty()) {
            $this->warn("No users found!");
            return 0;
        }

        $headers = ['ID', 'Name', 'Email', 'Roles'];
        $rows = [];

        foreach ($users as $user) {
            $roles = $user->roles->pluck('name')->join(', ') ?: 'No roles';
            $rows[] = [
                $user->id,
                $user->name,
                $user->email,
                $roles,
            ];
        }

        $this->table($headers, $rows);

        return 0;
    }
}
