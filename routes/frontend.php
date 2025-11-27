<?php

// use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\DaytourController;
use App\Http\Controllers\Web\DestinationController;
use App\Http\Controllers\Web\FormQueryController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\IndexController;
use App\Http\Controllers\Web\ItineraryFormController;
use App\Http\Controllers\Web\SafariController;
use App\Http\Controllers\Web\TaxiController;
use App\Http\Controllers\Web\TourController;
use App\Http\Controllers\Web\TravellerController;
use Illuminate\Support\Facades\Route;

Route::get('/',[IndexController::class,'index'])->name('web.index');
Route::post('safari/submit',[SafariController::class,'submit'])->name('safari.submit');


Route::view('about','web.about')->name('web.about');
Route::view('contact','web.contact')->name('web.contact');

// contact form commenting
// Route::post('contact/submit',[ContactController::class,'submit'])->name('contact.submit');


// Route::view('day-det','web.day-det')->name('web.day-det');
// Route::view('day-tour','web.day-tour')->name('web.day-tour');


Route::get('/day-tour',[DaytourController::class,'list'])->name('web.day-tour');
Route::get('/day-det/{id}',[DaytourController::class,'details'])->name('web.day-det');

Route::get('/tour-grid/{id}', [TourController::class, 'gridById'])
    ->name('web.tour.grid.by.id');



Route::get('/desti',[DestinationController::class,'list'])->name('web.desti');
Route::get('/desti-det/{id}',[DestinationController::class,'details'])->name('web.desti-det');

Route::post('desform/submit',[DestinationController::class,'submit'])->name('desform.submit');

// Route::view('desti-det','web.desti-det')->name('web.desti-det');
Route::view('form_query','web.form_query')->name('web.form_query');


Route::get('/tour-grid/category/{category}', [TourController::class, 'categoryGrid'])->name('web.tour.grid.by.category');




Route::view('transport','web.transport')->name('web.transport');
Route::view('tempo','web.tempo')->name('web.tempo');
Route::view('taxi','web.taxi')->name('web.taxi');
Route::view('tour-det','web.tour-det')->name('web.tour-det');
Route::view('tour-p','web.tour-p')->name('web.tour-p');
Route::get('/tour-grid',[TourController::class,'grid'])->name('web.tour-grid');

Route::get('/package/{id}',[TourController::class,'list'])->name('web.package');
Route::get('/package/details/{id}',[TourController::class,'details'])->name('web.package.details');

// Route::post('tourform/submit',[TourController::class,'submit'])->name('tourform.submit');




Route::get('/gallery',[GalleryController::class,'list'])->name('web.gallery');
Route::view('taxi-pack','web.taxi-pack')->name('web.taxi-pack');
Route::view('taxi-shillong','web.taxi-shillong')->name('web.taxi-shillong');
Route::view('taxi-ghy','web.taxi-ghy')->name('web.taxi-ghy');
Route::view('transportation-form','web.transportation-form')->name('web.transportation-form');

// Route::post('transportation-form/submit',[TaxiController::class,'submit'])->name('transportation-form.submit');



Route::view('traveller_form','web.traveller_form')->name('web.traveller_form');
// Route::post('traveller_form/submit',[TravellerController::class,'submit'])->name('traveller_form.submit');




Route::get('/itinerary/{id}', [ItineraryFormController::class, 'form'])
    ->name('web.itinerary.form'); 

// Route::post('/itinerary/submit', [ItineraryFormController::class, 'submit'])
//     ->name('web.itinerary.submit');


Route::get('/form_query/{id}', [FormQueryController::class, 'form'])
    ->name('web.form_query.form'); 

// Route::post('/form_query/submit', [FormQueryController::class, 'submit'])
//     ->name('web.form_query.submit');





