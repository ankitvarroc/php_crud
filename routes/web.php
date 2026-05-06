<?php
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Models\Survey;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/survey',function(){
    return view('survey');
});

Route::post('/pay',[PaymentController::class,'pay']);

Route::get('/payment-success',[PaymentController::class,'success']);


Route::get('/admin',[AdminController::class,'index']);


Route::get('/record/{id}', function($id) {
    return Survey::findOrFail($id);
});