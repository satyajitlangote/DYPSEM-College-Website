<?php

use Illuminate\Support\Facades\Route;






// ================= DEFAULT =================

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/home', function () {
    return view('home');
})->name('home');


// =================institutemaster MASTER PAGES (STATIC) =================
use App\Http\Controllers\InstituteMasterController;

Route::get('/institute-master', [InstituteMasterController::class, 'index'])
    ->name('instituteMaster.index');

Route::post('/institute-master', [InstituteMasterController::class, 'store'])
    ->name('instituteMaster.store');

Route::get('/institute-master/{id}/edit', [InstituteMasterController::class, 'edit'])
    ->name('instituteMaster.edit');

Route::put('/institute-master/{id}', [InstituteMasterController::class, 'update'])
    ->name('instituteMaster.update');

Route::delete('/institute-master/{id}', [InstituteMasterController::class, 'destroy'])
    ->name('instituteMaster.destroy');





// ================= ROLE MASTER (CRUD – CONTROLLER) =================


use App\Http\Controllers\RoleMasterController;

// show form + list
Route::get('/role-master', [RoleMasterController::class, 'index'])
    ->name('role.master');

// store new role
Route::post('/role-master', [RoleMasterController::class, 'store'])
    ->name('role.store');

// edit form
Route::get('/role-master/{id}/edit', [RoleMasterController::class, 'edit'])
    ->name('role.edit');

// update role
Route::put('/role-master/{id}', [RoleMasterController::class, 'update'])
    ->name('role.update');

// delete role
Route::delete('/role-master/{id}', [RoleMasterController::class, 'destroy'])
    ->name('role.delete');





// ================= CLASS MASTER (CRUD – CONTROLLER) =================


use App\Http\Controllers\ClassMasterController;

Route::get('/class-master', [ClassMasterController::class, 'index'])
    ->name('classMaster.index');

Route::post('/class-master', [ClassMasterController::class, 'store'])
    ->name('classMaster.store');

Route::get('/class-master/{id}/edit', [ClassMasterController::class, 'edit'])
    ->name('classMaster.edit');

Route::put('/class-master/{id}', [ClassMasterController::class, 'update'])
    ->name('classMaster.update');

Route::delete('/class-master/{id}', [ClassMasterController::class, 'destroy'])
    ->name('classMaster.destroy');




// ================= REGISTER QUALIFICATION (DYNAMIC – CHANGE) =================

use App\Http\Controllers\RegisterQualificationController;


Route::get('/register-qualification', [RegisterQualificationController::class, 'index'])
    ->name('registerQualification.index');

Route::post('/register-qualification', [RegisterQualificationController::class, 'store'])
    ->name('registerQualification.store');

Route::get('/register-qualification/{id}/edit', [RegisterQualificationController::class, 'edit'])
    ->name('registerQualification.edit');

Route::put('/register-qualification/{id}', [RegisterQualificationController::class, 'update'])
    ->name('registerQualification.update');

Route::delete('/register-qualification/{id}', [RegisterQualificationController::class, 'destroy'])
    ->name('registerQualification.destroy');


//=================Department Master (CRUD - CONTROLLER) ======================
use App\Http\Controllers\DepartmentMasterController;

Route::get('/department-master', [DepartmentMasterController::class, 'index'])
    ->name('department.index');

Route::post('/department-master', [DepartmentMasterController::class, 'store'])
    ->name('department.store');

Route::get('/department-master/{id}/edit', [DepartmentMasterController::class, 'edit'])
    ->name('department.edit');

Route::put('/department-master/{id}', [DepartmentMasterController::class, 'update'])
    ->name('department.update');

Route::delete('/department-master/{id}', [DepartmentMasterController::class, 'destroy'])
    ->name('department.destroy');




    //====================Register Master (CRUD - CONTROLLER) ===================

use App\Http\Controllers\RegisterMasterController;

Route::get('/register-master', [RegisterMasterController::class,'index'])
    ->name('registerMaster.index');

Route::post('/register-master', [RegisterMasterController::class,'store'])
    ->name('registerMaster.store');

Route::get('/register-master/{id}/edit', [RegisterMasterController::class,'edit'])
    ->name('registerMaster.edit');

Route::put('/register-master/{id}', [RegisterMasterController::class,'update'])
    ->name('registerMaster.update');

Route::delete('/register-master/{id}', [RegisterMasterController::class,'destroy'])
    ->name('registerMaster.destroy');



//=================RegDept (CRUD - CONTROLLER) =================
use App\Http\Controllers\RegDeptController;

Route::get('/reg-dept', [RegDeptController::class, 'index'])
    ->name('regDept.index');

Route::post('/reg-dept', [RegDeptController::class, 'store'])
    ->name('regDept.store');

Route::get('/reg-dept /{id}/edit', [RegDeptController::class, 'edit'])
    ->name('regDept.edit');

Route::put('/reg-dept/{id}', [RegDeptController::class, 'update'])
    ->name('regDept.update');

Route::delete('/reg-dept/{id}', [RegDeptController::class, 'destroy'])
    ->name('regDept.destroy');

//=================Designation Master (CRUD - CONTROLLER) =================
use App\Http\Controllers\DesignationMasterController;

Route::get('/designation-master', [DesignationMasterController::class, 'index'])
    ->name('designationMaster.index');

Route::post('/designation-master', [DesignationMasterController::class, 'store'])
    ->name('designationMaster.store');

Route::get('/designation-master/{id}/edit', [DesignationMasterController::class, 'edit'])
    ->name('designationMaster.edit');

Route::put('/designation-master/{id}', [DesignationMasterController::class, 'update'])
    ->name('designationMaster.update');

Route::delete('/designation-master/{id}', [DesignationMasterController::class, 'destroy'])
    ->name('designationMaster.destroy');



// ================= EXTRA =================

Route::get('/new', function () {



   return view('new');
})
->name('new.page');
