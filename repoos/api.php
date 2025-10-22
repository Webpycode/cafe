<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\WorkShift;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WorkShiftController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

//Route::get('user', function(){
//    return \App\Models\User::all();
//});

//Route::get('user/{id}',function($id) {
//    return \App\Models\User::find($id);
//});

//Route::get('user/{user}', function (User $user) {
//    return $user;
//});

Route::middleware('role:admin')->group(function(){
    Route::prefix('user')->group(function (){
        Route::get('/', [UserController::class, 'index']);
        Route::get('/{user}', [UserController::class, 'show']);
        Route::post('/add', [UserController::class, 'store']);
    });
    Route::prefix('work-shift')->group(function (){
        Route::post('/{id}/open', [UserController::class, 'ws_open']);
        Route::post('/{id}/close', [UserController::class, 'ws_close']);
        Route::post('/{id}/user', [UserController::class, 'ws_user']);//добавление сотрудника на смену
        Route::post('/{id}/ord', [UserController::class, 'ws_ord']);//добавление новой смены
    });
});
Route::middleware('role:admin|waiter')->group(function(){
    Route::prefix('work-shift')->group(function (){
        Route::get('/{id}/order', [UserController::class, 'ws_order']);//просмотр заказов текущей смены
        Route::get('/', [UserController::class, 'store_ws']);
    });
});
Route::middleware('role:waiter')->group(function(){
    Route::prefix('order')->group(function (){
        Route::post('/', [OrderController::class, 'or_create']);
        Route::get('/{id}', [OrderController::class, 'or_check']);
        Route::patch('/{id}/change-status', [OrderController::class, 'or_change']);
        Route::post('/{id}/position', [OrderController::class, 'or_position']);
        Route::delete('/{id}/position/{position}', [OrderController::class, 'or_delete']);
        Route::delete('/{id}/position/{position}', [OrderController::class, 'or_delete']);
    });
});
Route::middleware('role:cook')->group(function(){
    Route::prefix('order')->group(function (){
        Route::get('/{id}/take', [WorkShiftController::class, 'or_take'])->middleware('role:cook');
        Route::patch('/{id}/change-status', [OrderController::class, 'or_change'])->middleware('role:cook');
    });
});
Route::prefix('login')->group(function (){
    Route::post('/', [UserController::class, 'login'])->withoutMiddleware(['auth:api']);
});
Route::prefix('logout')->group(function (){
    Route::get('/', [UserController::class, 'logout']);
});
Route::middleware('auth:sanctum')->get('/user/check-token', function (Request $request) {
    $user = auth()->user();

    if ($user) {
        return response()->json([
            'role_id' => $user->role_id
        ]);
    }

    return response()->json(['error' => 'Invalid token'], 401);
});
