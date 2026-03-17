<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BundleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\GymController;
use App\Http\Controllers\ResendEmailVerificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RoleController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserOtpController;
use App\Http\Controllers\VerifyEmailController;
use App\Http\Controllers\UserController;
use App\Models\Equipment;
use App\Models\Subscription;
use Psy\Command\BufferCommand;
  //Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/verifyOtp', [UserOtpController::class, 'verifyOtp']);

Route::get('/email/verify/{id}/{hash}', [VerifyEmailController::class, 'Verify'])
     ->name('verification.verify')
     ->middleware(['signed', 'throttle:6,1']);
     
     Route::post('/email/resend',[ResendEmailVerificationController::class, 'resend'])
     ->middleware('throttle:6,1');


 //Protected Routes
Route::middleware('auth:sanctum')->group (function (){

Route::post('/userInfo', [AuthController::class, 'userInfo']);

Route::post('/logout', [AuthController::class, 'logout']);

Route::post('/saveRole', [RoleController::class, 'createRole']);
Route::get('/getRoles', [RoleController::class, 'readAllRoles']);
Route::post('/getRole/{id}', [RoleController::class, 'readRole']);
Route::post('/updateRole/{id}', [RoleController::class, 'updateRole']);
Route::delete('/deleteRole/{id}', [RoleController::class, 'deleteRole']);


Route::post('/saveCategory', [CategoryController::class, 'createCategory']);
Route::get('/getCategories', [CategoryController::class, 'readAllCategories']);
Route::post('/getCategory/{id}', [CategoryController::class, 'readCategory']);
Route::post('/updateCategory/{id}', [CategoryController::class, 'updateCategory']);
Route::delete('/deleteCategory/{id}', [CategoryController::class, 'deleteCategory']);




Route::post('/saveGym', [GymController::class, 'createGym']);
Route::get('/getGyms', [GymController::class, 'readAllGyms']);
Route::post('/getGym/{id}', [GymController::class, 'readGym']);
Route::post('/updateGym/{id}', [GymController::class, 'updateGym']);
Route::delete('/deleteGym/{id}', [GymController::class, 'deleteGym']);

Route::post('/saveBundle', [BundleController::class, 'createBundle']);
Route::get('/getBundles', [BundleController::class, 'readAllBundles']);
Route::post('/getBundle/{id}', [BundleController::class, 'readBundle']);
Route::post('/updateBundle/{id}', [BundleController::class, 'updateBundle']);
Route::delete('/deleteBundle/{id}', [BundleController::class, 'deleteBundle']);

Route::post('/saveEquipment', [EquipmentController::class, 'createEquipment']);
Route::get('/getEquipments', [EquipmentController::class, 'readAllEquipments']);
Route::post('/getEquipment/{id}', [EquipmentController::class, 'readEquipment']);
Route::post('/updateEquipment/{id}', [EquipmentController::class, 'updateEquipment']);
Route::delete('/deleteEquipment/{id}', [EquipmentController::class, 'deleteEquipment']);

Route::post('/saveSubscription', [SubscriptionController::class, 'createSubscription']);
Route::get('/getSubscriptions', [SubscriptionController::class, 'readAllSubscriptions']);
Route::post('/getSubscription/{id}', [SubscriptionController::class, 'readSubscription']);
Route::post('/updateSubscription/{id}', [SubscriptionController::class, 'updateSubscription']);
Route::delete('/deleteSubscription/{id}', [SubscriptionController::class, 'deleteSubscription']);


Route::resource('users', UserController::class);
});