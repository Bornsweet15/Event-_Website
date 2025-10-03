<?php


// USER ROUTES

use App\Http\Controllers\Admin\EventCategoryController;
use App\Http\Controllers\AdminDashboardContrller;
use Illuminate\Support\Facades\Route;


Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:access-admin-dashboard'])
    ->group(function () {
        Route::get('dashboard', [AdminDashboardContrller::class, 'adminDashboard'])->name('dashboard');

        Route::resource('event-categories', EventCategoryController::class);

        // route for archived count view
        Route:: get('/event-categories/archived', [EventCategoryController::class, 'archived'])->name('event-categories.archived');

        // route for restore
        Route:: patch('/event-categories/{id}/restore', [EventCategoryController::class, 'restore'])->name('event-categories.restore');

        // force delete route

        Route::delete('/event-categories/{id}/force-delete', [EventCategoryController::class, 'forceDelete'])->name('event-categories.force-delete');

        
        
    });
