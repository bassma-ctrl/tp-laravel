<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProduitController;
Route::prefix('produits')->group(function () {
    Route::get('/', [ProduitController::class, 'index']);
    Route::get('/{id}', [ProduitController::class, 'show'])->whereNumber('id');
    Route::post('/', [ProduitController::class, 'store']);
    Route::put('/{id}', [ProduitController::class, 'update'])->whereNumber('id');
    Route::patch('/{id}', [ProduitController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [ProduitController::class, 'destroy'])->whereNumber('id');
});