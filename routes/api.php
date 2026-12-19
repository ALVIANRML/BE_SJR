<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KreditLimitController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\SegmentController;
use App\Http\Controllers\TebusanController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    // api untuk segment
    Route::post('/add-segment', [SegmentController::class, 'store']);
    Route::get('/get-segment', [SegmentController::class, 'index']);
    Route::get('/get-segment/{id}', [SegmentController::class, 'show']);
    Route::post('/update-segment/{id}', [SegmentController::class, 'update']);
    Route::delete('/delete-segment/{id}', [SegmentController::class, 'destroy']);

    // api crud untuk item
    Route::post('/add-item', [ItemController::class, 'store']);
    Route::get('/get-item', [ItemController::class, 'index']);
    Route::get('/get-item/{id}', [ItemController::class, 'show']);
    Route::post('/update-item/{id}', [ItemController::class, 'update']);
    Route::delete('/delete-item/{id}', [ItemController::class, 'destroy']);

    // kredit limit
    Route::post('/add-kredit_limit', [KreditLimitController::class, 'store']);
    Route::get('/get-kredit_limit', [KreditLimitController::class, 'index']);
    Route::get('/get-kredit_limit/{id}', [KreditLimitController::class, 'show']);
    Route::post('/update-kredit_limit/{id}', [KreditLimitController::class, 'update']);
    Route::delete('/delete-kredit_limit/{id}', [KreditLimitController::class, 'destroy']);

    // perusahaan
    Route::post('/add-perusahaan', [PerusahaanController::class, 'store']);
    Route::get('/get-perusahaan', [PerusahaanController::class, 'index']);
    Route::get('/get-perusahaan/{id}', [PerusahaanController::class, 'show']);
    Route::post('/update-perusahaan/{id}  ', [PerusahaanController::class, 'update']);
    Route::delete('/delete-perusahaan/{id}', [PerusahaanController::class, 'destroy']);

    // item_tebusan
    Route::post('add-tebusan', [TebusanController::class, 'createTebusanDraft']);
    Route::get('get-tebusan', [TebusanController::class, 'getAllTebusanDraft']);
    Route::post('update-tebusan/{id}', [TebusanController::class, 'updateTebusan']);
    Route::get('get-tebusan/{id}', [TebusanController::class, 'getTebusanDraftById']);
    Route::post('update-draft/{id}',[TebusanController::class, 'updateTebusanDraft']);
    Route::delete('/delete-tebusan/{id}', [TebusanController::class, 'destroy']);

    Route::post('/tebusan/upload-form-tebusan/{id}', [PdfController::class, 'updateFormTebusan']);
    Route::post('/tebusan/upload-form-so/{id}', [PdfController::class, 'updateFormSO']);
    Route::post('/tebusan/upload-form-qt/{id}', [PdfController::class, 'updateFormQT']);
    Route::post('/tebusan/upload-form-bukti-pembayaran/{id}', [PdfController::class, 'updateBuktiPembayaran']);

});
