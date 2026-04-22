<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-user-roles {email : The user email address}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check roles and permissions for a specific user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email '{$email}' not found!");
            return 1;
        }

        $this->info("=== User Details ===");
        $this->line("Email: <fg=cyan>{$user->email}</>");
        $this->line("Name: <fg=cyan>{$user->name}</>");
        $this->line("");

        $roles = $user->getRoleNames();
        if ($roles->isEmpty()) {
            $this->warn("❌ No roles assigned!");
        } else {
            $this->info("✅ Assigned Roles:");
            foreach ($roles as $role) {
                $this->line("   • <fg=green>{$role}</>");
            }
        }

        $this->line("");
        $permissions = $user->getDirectPermissions();
        if ($permissions->isNotEmpty()) {
            $this->info("✅ Direct Permissions:");
            foreach ($permissions as $perm) {
                $this->line("   • <fg=blue>{$perm->name}</>");
            }
        }

        $this->line("");
        $this->info("🔍 Permission Checks:");
        $this->line("   Has 'seller' role: " . ($user->hasRole('seller') ? '<fg=green>YES</>' : '<fg=red>NO</>'));
        $this->line("   Has 'admin' role: " . ($user->hasRole('admin') ? '<fg=green>YES</>' : '<fg=red>NO</>'));
        $this->line("   Can 'access seller dashboard': " . ($user->can('access seller dashboard') ? '<fg=green>YES</>' : '<fg=red>NO</>'));
        $this->line("   Can 'manage own products': " . ($user->can('manage own products') ? '<fg=green>YES</>' : '<fg=red>NO</>'));

        return 0;
    }
}
