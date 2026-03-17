<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MigrateUserRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cmsRole = Role::where('name', 'cms')->first();

        if ($cmsRole) {
            User::whereNull('role_id')->update(['role_id' => $cmsRole->id]);
        }
    }
}
