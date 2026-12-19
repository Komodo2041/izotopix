<?php

use Illuminate\Support\Facades\Route;

Route::get('/', "App\Http\Controllers\MainController@list");

Route::match(["get", "post"], "/fill/Elements", "App\Http\Controllers\ElementsController@addElement");
Route::get('/elements', "App\Http\Controllers\ElementsController@list");
Route::get('/showTableFile', "App\Http\Controllers\CsvController@showTableFile");
Route::get('/importToTableIzoyopic', "App\Http\Controllers\CsvController@importToTableIzoyopic");
Route::get('/elementsDetails/{id}', "App\Http\Controllers\ElementsController@elementsDetails");
Route::get('/showallizotopics', "App\Http\Controllers\ElementsController@showallizotopics");
Route::get('/allizo', "App\Http\Controllers\ElementsController@allizo");
Route::match(["get", "post"], '/zwizo', "App\Http\Controllers\ElementsController@zwizo");

Route::get('/serge', "App\Http\Controllers\MainController@serge");
Route::get('/serge82', "App\Http\Controllers\MainController@serge82");
Route::get('/npbest', "App\Http\Controllers\MainController@listNToPBest");
