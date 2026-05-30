<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Motto;
use App\Http\Controllers\neypesGrade;
use App\Http\Controllers\Repositories;

Route::get('/neypes-cor', [Repositories::class,'neypesCor']);
Route::get('/casipit-cor', [Repositories::class,'casipitCor']);

Route::get('/access-cor', [Repositories::class, 'accessCor']);

Route::get('/neypes-grade', [neypesGrade::class,'neypesGrade']);
Route::get('/casipit-grade', [neypesGrade::class,'casipitGrade']);

Route::get('/access-grade', [neypesGrade::class, 'accessGrade']);

Route::get('/', [Repositories::class, 'welcome']);
?>