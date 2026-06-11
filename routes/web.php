<?php
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hoteles', [HotelController::class, 'index']);

Route::get('/api/hoteles', function () {

    $json = file_get_contents(
        storage_path('app/hoteles.json')
    );

    return response()->json(
        json_decode($json, true)
    );
});



Route::get('/reserva', [ReservaController::class, 'create']);
Route::post('/reserva', [ReservaController::class, 'store']);