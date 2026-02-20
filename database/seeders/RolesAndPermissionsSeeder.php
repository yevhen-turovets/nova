<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $collection = collect([
            'ApiKey',
            'Category',
            'Brand',
            'Product',
            'User',
            'Role',
            'Permission',
            'Order'
        ]);

        $collection->each(function ($item, $key) {
            // create permissions for each collection item
            Permission::create(['group' => $item, 'name' => 'viewAny' . $item]);
            Permission::create(['group' => $item, 'name' => 'view' . $item]);
            Permission::create(['group' => $item, 'name' => 'update' . $item]);
            Permission::create(['group' => $item, 'name' => 'create' . $item]);
            Permission::create(['group' => $item, 'name' => 'delete' . $item]);
            Permission::create(['group' => $item, 'name' => 'destroy' . $item]);
            Permission::create(['group' => $item, 'name' => 'restore' . $item]);
            Permission::create(['group' => $item, 'name' => 'forceDelete' . $item]);
        });


        $adminPermissionIds = [2, 3, 4, 10, 11, 12, 13, 14, 15, 18, 26, 27, 28, 29, 30, 31, 34, 35, 58];
        // Create a Super-Admin Role and assign all Permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::whereIn('id', $adminPermissionIds)->get());
        $role = Role::create(['name' => 'super-admin']);
        $role->givePermissionTo(Permission::all());

//         Give User Super-Admin Role
        $user = \App\Models\User::where('email', 'test@example.com')->first(); // Change this to your email.
        $testAdmin = \App\Models\User::find(2);
        if ($user) {
            $user->assignRole('super-admin');
            if ($testAdmin) {
                $testAdmin->assignRole('admin');
            }
            echo 'Role assigned successfully';
        } else {
            echo 'User not found';
        }
//         $user->assignRole('super-admin');
    }
}
