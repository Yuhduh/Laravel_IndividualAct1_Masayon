<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandidateController;

Route::get('/candidates', [CandidateController::class, 'index']);
Route::post('/candidates/store', [CandidateController::class, 'store']);
Route::get('/candidates/{id}/edit', [CandidateController::class, 'edit']);
Route::post('/candidates/{id}/update', [CandidateController::class, 'update']);
Route::delete('/candidates/{id}/delete', [CandidateController::class, 'destroy']);
Route::get('/candidates/search', [CandidateController::class, 'search']);

Route::get('/', function () {
    return redirect('/candidates');
});