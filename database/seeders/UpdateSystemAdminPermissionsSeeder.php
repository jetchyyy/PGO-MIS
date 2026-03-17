<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpdateSystemAdminPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $systemAdmin = Role::where('name', 'system_admin')->first();
        $whiteLabelPermission = Permission::where('name', 'white-label.view')->first();

        if ($systemAdmin && $whiteLabelPermission) {
            $systemAdmin->permissions()->detach($whiteLabelPermission);
        }
    }
}
