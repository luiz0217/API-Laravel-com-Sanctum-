<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('products', ProductController::class);
});

Route::post('/auth/token', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'device_name' => 'required', // Nome do dispositivo (ex: Postman, Mobile)
    ]);
    $user = App\Models\User::where('email', $request->email)->first();
    if (!$user || !Hash::check($request->password, $user->password)) {
        throw \Illuminate\Validation\ValidationException::withMessages([
            'email' => ['Credenciais fornecidas estão incorretas.'],
        ]);
    }
    // Cria e retorna o token usando o trait HasApiTokens do Sanctum
    return ['token' => $user->createToken($request->device_name)->plainTextToken];
 })->middleware('guest');