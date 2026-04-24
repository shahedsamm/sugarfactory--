<?php

use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Middleware\SetLocaleMiddleware;
use App\Http\Controllers\Warehouse\ShipmentController;
use App\Http\Controllers\Warehouse\ItemController;
use App\Http\Controllers\Warehouse\StockController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;

Route::prefix('login')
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
            //
          

    });

  Route::prefix('warehouse')
    ->middleware(['auth:sanctum', SetLocaleMiddleware::class])
    ->group(function () {

        Route::controller(ItemController::class)
            ->prefix('items')
            ->group(function () {

                Route::post('/', 'store')
                    ->name('item.store')
                   ->middleware('permission:item.store');

                Route::get('/', 'index')
                    ->name('item.index')
                    ->middleware('can:item.index');

                Route::get('/{item}', 'show')
                    ->name('item.show')
                    ->middleware('can:item.show');

                Route::post('/{item}', 'update')
                    ->name('item.update')
                    ->middleware('can:item.update');

                Route::delete('/{item}', 'destroy')
                    ->name('item.destroy')
                    ->middleware('can:item.destroy');
                    
                   

                    
            });

            
          
    });

    Route::prefix('warehouse')
    ->middleware(['auth:sanctum', SetLocaleMiddleware::class])
    ->group(function () {
        // 🚚 Shipments 
        Route::controller(ShipmentController::class)
            ->prefix('shipments')
            ->group(function () {

                Route::post('/', 'store')
                    ->name('shipment.store')
                    ->middleware('permission:item.store');

                Route::get('/', 'index')
                    ->name('shipment.index')
                    ->middleware('permission:item.index');

                Route::get('/{shipment}', 'show')
                    ->name('shipment.show')
                    ->middleware('permission:item.show');

            });


    });
   Route::prefix('warehouse/stock')
   ->middleware(['auth:sanctum', SetLocaleMiddleware::class])
   ->group(function () {

    Route::get('/', [StockController::class, 'all'])
        ->middleware('permission:item.index');

    Route::get('/{item}', [StockController::class, 'show'])
        ->middleware('permission:item.show');

});
