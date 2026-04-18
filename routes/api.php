<?php

use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;

Route::prefix('admin')
    ->controller(AdminAuthController::class)
    ->middleware(SetLocaleMiddleware::class)
    ->group(function (){
        Route::post('login', 'login');
    });

Route::prefix('admin')
    ->middleware(['auth:sanctum', SetLocaleMiddleware::class])
    ->group(function () {
        Route::controller(AdminAuthController::class)
            ->group(function () {
                Route::post('logout', 'logout')
                    ->name('admin.logout')
                    ->middleware('can:admin.logout');

            });

        Route::controller(RolePermissionController::class)
            ->prefix('roles-permissions')
            ->group(function () {
                // List all roles with permissions
                Route::get('/', 'index')
                    ->name('role_permission.index')
                    ->middleware('can:role_permission.index');

                // Get all permissions
                Route::get('/permissions', 'getPermissions')
                    ->name('role_permission.permissions')
                    ->middleware('can:role_permission.permissions');

                // Create new role
                Route::post('/', 'store')
                    ->name('role_permission.store')
                    ->middleware('can:role_permission.store');

                // Update role
                Route::post('/{role}', 'update')
                    ->name('role_permission.update')
                    ->middleware('can:role_permission.update');

                // Delete role
                Route::delete('/{role}', 'destroy')
                    ->name('role_permission.destroy')
                    ->middleware('can:role_permission.destroy');

                // Check if role can be deleted
                Route::get('/{role}/can-delete', 'canDelete')
                    ->name('role_permission.can_delete')
                    ->middleware('can:role_permission.can_delete');

                // Get roles statistics
                Route::get('/statistics', 'statistics')
                    ->name('role_permission.statistics')
                    ->middleware('can:role_permission.statistics');
            });

        Route::controller(SectionController::class)
            ->prefix('sections')
            ->group(function () {
                // Store section (Create)
                Route::post('/', 'store')
                    ->name('section.store')
                    ->middleware('can:section.store');

                // Update section details
                Route::post('/{section}', 'update')
                    ->name('section.update')
                    ->middleware('can:section.update');

                // Delete a section
                Route::delete('/{section}', 'destroy')
                    ->name('section.destroy')
                    ->middleware('can:section.destroy');

                // Show a section's details
                Route::get('/{section}', 'show')
                    ->name('section.show')
                    ->middleware('can:section.show');

                // List all sections
                Route::get('/', 'index')
                    ->name('section.index')
                    ->middleware('can:section.index');
            });

    });
