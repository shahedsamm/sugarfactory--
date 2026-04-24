<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::query()->firstOrCreate(['name' => 'admin']);
        $warehouseRole = Role::query()->firstOrCreate(['name' => 'warehouse']);
        $testerRole = Role::query()->firstOrCreate(['name' => 'tester']);
        $financeRole = Role::query()->firstOrCreate(['name' => 'finance']);
        $employeeRole = Role::query()->firstOrCreate(['name' => 'employee']);

        // Define permissions
        $permissions = [
            'admin.logout',
            'admin.show', 'admin.update', 'admin.delete','item.store',
             'item.update','item.destroy','item.index','item.show',
            'role_permission.store', 'role_permission.update', 'role_permission.destroy', 'role_permission.show', 'role_permission.index',
            'role_permission.permissions', 'role_permission.permissions_grouped', 'role_permission.assign_permissions', 'role_permission.remove_permissions',
            'role_permission.available_permissions', 'role_permission.can_delete', 'role_permission.statistics',

            'section.store', 'section.update', 'section.destroy', 'section.show', 'section.index',

        ];
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach ($permissions as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Assign permissions to roles
        $adminRole->syncPermissions([
            'admin.logout',
            'admin.show', 'admin.update', 'admin.delete',// Auth

            'role_permission.store', 'role_permission.update', 'role_permission.destroy', 'role_permission.show', 'role_permission.index',
            'role_permission.permissions', 'role_permission.permissions_grouped', 'role_permission.assign_permissions', 'role_permission.remove_permissions',
            'role_permission.available_permissions', 'role_permission.can_delete', 'role_permission.statistics',

            'section.store', 'section.update', 'section.destroy', 'section.show', 'section.index',

        ]);

        $warehouseRole->syncPermissions([
    'item.store',
    'item.update',
    'item.destroy',
    'item.index',
    'item.show',
        ]);

        $testerRole->syncPermissions([


        ]);

        $employeeRole->syncPermissions([

        ]);

        $financeRole->syncPermissions([

        ]);

        /********************************************************************************/

        // Create users and assign roles
        $adminUser = User::query()->create([
            'name' => 'admin abo admin',
            'email' => 'admin@sugarfactory.com',
            'password' => bcrypt('admin'),
            'lang' => 'ar',
        ]);
        $adminUser->assignRole($adminRole);
        $permissions = $adminRole->permissions()->pluck('name')->toArray();
        $adminUser->givePermissionTo($permissions);

        /********************************************************************************/

        $warehouseUser = User::query()->create([
            'name' => 'Warehouse Mo',
            'email' => 'warehouse@sugarfactory.com',
            'lang' => 'ar',
            'gender' => 'female',
            'password' => bcrypt('warehouse'),
        ]);
        try {
            $media = $warehouseUser->addMedia(public_path('/seeder/default_'.$warehouseUser['gender'].'_profile.jpg'))
                ->preservingOriginal()
                ->toMediaCollection('user');
            $warehouseUser['profile_photo'] = $media->getUrl();
            $warehouseUser->save();
        } catch (FileDoesNotExist $e) {
            Log::warning('file does not exist: ' . $e->getMessage());
            Log::error($e);
        } catch (FileIsTooBig $e) {
            Log::warning('file is too big: ' . $e->getMessage());
            Log::error($e);
        }

        $warehouseUser->assignRole($warehouseRole);
        $permissions = $warehouseRole->permissions()->pluck('name')->toArray();
        $warehouseUser->givePermissionTo($permissions);

        /********************************************************************************/

    }


}
