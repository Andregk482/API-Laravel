<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LivroController;

Route::apiResource('livros', LivroController::class);