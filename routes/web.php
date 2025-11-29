<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CeoController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JenisCicilanController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\PengirimanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/contact', [HomeController::class, 'contact']);

Route::get('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/loginprocess', [AuthController::class, 'loginprocess']);
Route::post('/registerprocess', [AuthController::class, 'registerprocess']);


Route::get('/admin', [AdminController::class, 'index']);

Route::get('/admin/user', [AdminController::class, 'user']);
Route::get('/admin/user/delete/{id}', [AdminController::class, 'userdelete']);
Route::get('/admin/user/activated/{id}', [AdminController::class, 'useractivated']);
Route::get('/admin/user/nonactivated/{id}', [AdminController::class, 'usernonactivated']);
Route::post('admin/user/store', [AdminController::class, 'userstore']);
Route::post('/admin/user/updatepassword/{id}', [AdminController::class, 'userupdatepassword']);
Route::post('/admin/user/update/{id}', [AdminController::class, 'userupdate']);


Route::get('/ceo', [CeoController::class, 'index']);
Route::get('/ceo/vehiclebrand', [CeoController::class, 'vehiclebrand']);
Route::get('/ceo/vehicle', [CeoController::class, 'vehicle']);
Route::get('/ceo/creditrequest', [CeoController::class, 'creditrequest']);
Route::get('/ceo/credit', [CeoController::class, 'credit']);


Route::get('/marketing', [MarketingController::class, 'index']);

Route::get('/marketing/vehiclebrand', [MarketingController::class, 'vehiclebrand']);
Route::get('/marketing/vehiclebrand/delete/{id}', [MarketingController::class, 'vehiclebranddelete']);
Route::post('/marketing/vehiclebrand/store', [MarketingController::class, 'vehiclebrandstore']);

Route::get('/marketing/vehicle', [MarketingController::class, 'vehicle']);
Route::get('/marketing/vehicle/delete/{id}', [MarketingController::class, 'vehicledelete']);
Route::post('/marketing/vehicle/store', [MarketingController::class, 'vehiclestore']);
Route::post('/marketing/vehicle/update/{id}', [MarketingController::class, 'vehicleupdate']);

Route::get('/marketing/creditrequest', [MarketingController::class, 'creditrequest']);
Route::get('/marketing/creditrequest/approve/{id}', [MarketingController::class, 'creditrequestapprove']);
Route::post('/marketing/creditrequest/reject/{id}', [MarketingController::class, 'creditrequestreject']);
Route::post('/marketing/creditrequest/stop/{id}', [MarketingController::class, 'creditstop']);
Route::post('/marketing/creditrequest/note/{id}', [MarketingController::class, 'creditnote']);
Route::post('/marketing/creditrequest/success/{id}', [MarketingController::class, 'creditsuccess']);

Route::get('/marketing/credit', [MarketingController::class, 'credit']);
Route::get('/marketing/pengiriman', [MarketingController::class, 'pengiriman']);


Route::get('/customer', [CustomerController::class, 'index']);

Route::get('/customer/vehicle', [CustomerController::class, 'vehicle']);

Route::get('/customer/creditrequest', [CustomerController::class, 'creditrequest']);
Route::get('/customer/creditrequest/form/{id}', [CustomerController::class, 'creditrequestform']);
Route::post('/customer/creditrequest/cancel/{id}', [CustomerController::class, 'creditrequestcancel']);
Route::post('/customer/creditrequest/store', [CustomerController::class, 'creditrequeststore']);
Route::get('/customer/pengiriman', [CustomerController::class, 'pengirimancustomer']);


Route::get('/customer/credit', [CustomerController::class, 'credit']);

// Pengiriman Route
Route::post('/pengiriman/store', [PengirimanController::class, 'store'])->name('pengiriman.store');
Route::post('/pengiriman/selesai/{id}', [PengirimanController::class, 'tandaiTiba'])->name('pengiriman.tiba');



