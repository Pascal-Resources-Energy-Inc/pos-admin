<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Auth::routes();
Route::group(['middleware' => 'auth'], function () {
Route::get('/home', 'HomeController@index')->name('home');
Route::get('/','HomeController@index')->name('home');


//products

Route::get('/products', 'ProductController@index')->name('products.index');
Route::post('/products', 'ProductController@store')->name('products.store');

Route::post('/products/{id}/add-stock', 'ProductController@updateStock')->name('products.addStock');
Route::post('/products/{id}/deduct-stock', 'ProductController@deductStock')->name('products.deductStock');


//users
Route::get('/users', 'UserController@index')->name('users.index');
Route::post('/users', 'UserController@store')->name('users.store');
Route::get('/users/{id}/edit', 'UserController@edit')->name('users.edit');
Route::put('/users/{id}', 'UserController@update')->name('users.update');
Route::patch('/users/{id}/toggle-status', 'UserController@toggleStatus')->name('users.toggleStatus');
});