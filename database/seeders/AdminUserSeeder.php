<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default Super Admin user (type = 1).
     */
    public function run(): void
    {
        try {
            $adminEmail = 'admin@selectivepay.com';

            // Support User models both with and without SoftDeletes
            $query = method_exists(User::class, 'bootSoftDeletes')
                ? User::withTrashed()
                : User::query();

            $admin = $query->where('email', $adminEmail)->first() ?? new User();

            $admin->name     = 'Super Admin';
            $admin->email    = $adminEmail;
            $admin->password = Hash::make('Admin@123');

            if (Schema::hasColumn('users', 'type')) {
                $admin->type = 1;
            }

            if (Schema::hasColumn('users', 'status')) {
                $admin->status = 1;
            }

            if (Schema::hasColumn('users', 'partner_id')) {
                $admin->partner_id = null;
            }

            if (Schema::hasColumn('users', 'deleted_at')) {
                $admin->deleted_at = null;
            }

            $admin->save();

            $this->command?->info('Admin user seeded successfully: ' . $adminEmail);
        } catch (\Throwable $e) {
            Log::error('AdminUserSeeder failed', ['error' => $e->getMessage()]);
            $this->command?->error('Failed to seed admin user: ' . $e->getMessage());
        }
    }
}