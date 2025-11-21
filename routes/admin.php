<?php

use App\Http\Controllers\admin\ActivityController;
use App\Http\Controllers\admin\ActivityEvidenceController;
use App\Http\Controllers\Admin\ActivityStatisticsController;
use App\Http\Controllers\admin\ActivityTimelineController;
use App\Http\Controllers\admin\DependencyController;
use App\Http\Controllers\admin\TimelineController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\WorkPlanController;
use Illuminate\Container\Attributes\DB as AttributesDB;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use function Pest\Laravel\post;


Route::resource('dependencies', DependencyController::class);
Route::resource('workplans', WorkPlanController::class);
Route::resource('activities', ActivityController::class);
Route::resource('users', UserController::class);
Route::resource('timeline', TimelineController::class);
Route::resource('statistics', ActivityStatisticsController::class);


Route::get('dashboard', [ActivityController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::get('/planes', function () {

    //$dependency = Dependency::find(1);
    // $dependency -> users()->attach([1,2]); //agregar
    //$dependency -> users()->detach([1,2]); //borrar
    //$dependency -> users()->sync([1,2]); //borrar todo menos eso
    //return $dependency->users


})->name('planes');

Route::get('/usuarios', function () {
    return "Gestion de Usuarios";
})->name('usuarios');
