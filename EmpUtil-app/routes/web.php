<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\HourController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('employees', EmployeeController::class);
    Route::resource('tasks', TaskController::class)->except(['show']);
    Route::resource('hours', HourController::class);
});

Route::middleware(['auth', 'manager'])->prefix('manager')->group(function () {

    Route::resource('employees', EmployeeController::class)
         ->except(['destroy'])
         ->names([
             'index' => 'manager.employees.index',
             'edit' => 'manager.employees.edit',
             'update' => 'manager.employees.update',
             'create' => 'manager.employees.create',
             'store' => 'manager.employees.store',
             'show' => 'manager.employees.show',
         ]);


    Route::resource('tasks', TaskController::class)
         ->only(['index', 'edit', 'update'])
         ->names([
             'index' => 'manager.tasks.index',   // Naming for tasks index
             'edit' => 'manager.tasks.edit',     // Naming for tasks edit
             'update' => 'manager.tasks.update'  // Naming for tasks update
         ]);

    
    Route::resource('hours', HourController::class)
        ->except(['destroy']) 
        ->names([
            'index' => 'manager.hours.index',   // Naming for hours index
            'edit' => 'manager.hours.edit',     // Naming for hours edit
            'update' => 'manager.hours.update',  // Naming for hours update
            'create' => 'manager.hours.create',
            'store' => 'manager.hours.store',
            'show' => 'manager.hours.show',
         ]);
});



Route::middleware(['auth', 'employee'])->prefix('employee')->group(function () {

    Route::resource('hours', HourController::class)
        ->names([
            'index' => 'employee.hours.index',   // Naming for hours index
            'edit' => 'employee.hours.edit',     // Naming for hours edit
            'update' => 'employee.hours.update',  // Naming for hours update
            'create' => 'employee.hours.create',
            'store' => 'employee.hours.store',
            'show' => 'employee.hours.show',
            'destroy' => 'employee.hours.destroy'
        ]);

    Route::resource('employees', EmployeeController::class)
         ->except(['destroy'])
         ->names([
             'index' => 'employee.employees.index',
             'edit' => 'employee.employees.edit',
             'update' => 'employee.employees.update',
             'create' => 'employee.employees.create',
             'store' => 'employee.employees.store',
             'show' => 'employee.employees.show',
         ]);

    Route::resource('tasks', TaskController::class)
    ->only(['index'])
    ->names([
        'index' => 'employee.tasks.index',   // Naming for tasks index
    ]);
});

require __DIR__.'/auth.php';