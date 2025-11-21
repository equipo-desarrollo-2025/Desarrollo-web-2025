<?php

use App\Http\Controllers\ActivityEvidenceController;
use App\Http\Controllers\admin\ActivityController;
use App\Http\Controllers\Admin\ActivityStatisticsController;
use App\Http\Controllers\admin\ActivityStatisticsController as AdminActivityStatisticsController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\admin\WorkPlanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\user\ActivityController as UserActivityController;
use App\Models\WorkPlan;
use Database\Seeders\WorkPlan as SeedersWorkPlan;
use Illuminate\Auth\Access\Gate;
use Illuminate\Contracts\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;


use App\Exports\WorkPlanActivitiesExport;
use App\Models\Notification;
use Maatwebsite\Excel\Facades\Excel;

use Google\Client as Google_Client;
use Google\Service\Drive as Google_Service_Drive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;


// Redirigir la raíz al login
Route::redirect('/', '/login')->name('home');

// Ruta de dashboard protegida
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rutas de autenticación (deberías tener esto en routes/auth.php)
require __DIR__ . '/auth.php';

// Rutas protegidas
Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // Otras rutas protegidas...
});

// En routes/web.php
Route::get('dashboard', [ActivityController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');





Route::put('/admin/activities/{activity}/finish', [ActivityController::class, 'markAsFinished'])
    ->name('admin.activities.finish');


Route::patch('/admin/workplans/{workplan}/finish', [WorkPlanController::class, 'markAsFinished'])
    ->name('admin.workplans.finish');

Route::resource('workplans', WorkPlanController::class)
    ->middleware(['auth', 'verified']);


Route::get('/admin/workplans/{workplan}/timeline', [WorkPlanController::class, 'timeline'])
    ->name('admin.workplans.timeline');



Route::put('/activities/{activity}', [ActivityController::class, 'update'])
    ->name('admin.activities.update');



Route::middleware(['auth', 'can:admin'])->prefix('admin')->group(function () {
    // ... otras rutas

    Route::post('/activities/{activity}/request-edit', [ActivityController::class, 'requestEdit'])
        ->name('admin.activities.request-edit');

    Route::post('/activities/{activity}/approve-edit', [ActivityController::class, 'approveEditRequest'])
        ->name('admin.activities.approve-edit');
});

Route::get('/test-drive', function() {
    try {
        Storage::disk('google')->put('test.txt', 'Contenido de prueba');
        return "¡Archivo subido correctamente a Google Drive!";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});


// Ruta para actualizar actividad
Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
Route::post('/activities/{activity}/upload', [ActivityController::class, 'uploadEvidence'])
    ->name('activities.upload');
Route::delete('/activities/{activity}/evidences/{index}', [ActivityController::class, 'deleteEvidence'])
    ->name('activities.delete_evidence');


Route::put('/activities/{activity}/update-dates', [ActivityController::class, 'updateDates'])
    ->name('admin.activities.update_dates');


    Route::get('/admin/activities/statistics', [ActivityStatisticsController::class, 'index'])
    ->name('admin.activities.statistics');

// En routes/web.php
Route::post('/admin/workplans/store', 'WorkPlanController@store')
    ->name('admin.workplans.store');


Route::post('/toggle-workplan-status/{user}', 'WorkPlanController@toggleStatus')
    ->name('workplans.toggle-status');


Route::get('/workplans/{workplan}/export-activities', function ($workplan) {
    return Excel::download(new WorkPlanActivitiesExport($workplan), 'actividades_plan_trabajo.xlsx');
})->name('workplans.export-activities')->middleware('auth');

// Para agrupar rutas administrativas
Route::prefix('admin')->middleware(['auth'])->group(function () {
    // ... otras rutas admin
   
    Route::get('/activities/notifications', [NotificationController::class, 'index'])
        ->name('admin.activities.notifications');
    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');
    });

Route::post('/trigger-notifications', function () {
    Artisan::call('activities:check-notifications');
    return response()->json(['message' => 'Notificaciones verificadas']);
});

Route::post('/notifications/{notification}/mark-read', function (App\Models\Notification $notification) {
    try {
        if ($notification->user_id == auth()->id() && !$notification->read) {
            $notification->update(['read' => true]);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
})->name('notifications.mark-read');



// routes/web.php
Route::post('/notifications/mark-all-read', function () {
    try {
        auth()->user()->notifications()->where('read', false)->update(['read' => true]);
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
})->name('notifications.mark-all-read');


//notificaciones
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
});


Route::get('/workplans/{workplan}/{status}', [WorkPlanController::class, 'editByStatus'])
    ->name('admin.workplans.status')
    ->where('status', 'draft|finished|DRAFT|FINISHED'); // Acepta mayúsculas y minúsculaRoute::post('/activities/{activity}/upload-evidences', [ActivityController::class, 'uploadEvidence'])->name('activities.upload-evidences');


    Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    // ... otras rutas administrativas ...

    Route::get('/activities/manage-evidences', [ActivityController::class, 'manageEvidences'])
        ->name('activities.manage-evidences');

    Route::delete('/activities/{activity}/delete-evidence', [ActivityController::class, 'deleteEvidence'])
        ->name('activities.delete-evidence');
});


Route::post('/activities/{activity}/request-date-change', [ActivityController::class, 'requestDateChange'])
    ->name('activities.request-date-change')
    ->middleware('auth');


require __DIR__.'/auth.php';
