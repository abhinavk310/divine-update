<?php

use App\Http\Controllers\Admin\Contact\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Daytour\DaytourController;
use App\Http\Controllers\Admin\Daytour\FormQueryController;
use App\Http\Controllers\Admin\Daytour\ItineraryController as AppItineraryController;
use App\Http\Controllers\Admin\Destination\DestinationController;
use App\Http\Controllers\Admin\Destination\DetailController;
use App\Http\Controllers\Admin\Destination\FormController;
use App\Http\Controllers\Admin\Gallery\GalleryController as AppGalleryController;
use App\Http\Controllers\Admin\Gallerytwo\GallerytwoController;
use App\Http\Controllers\Admin\Happy\HappyController;
use App\Http\Controllers\Admin\Safari\SafariController;
use App\Http\Controllers\Admin\Taxi\TaxiController;
use App\Http\Controllers\Admin\Tour\CancellationController;
use App\Http\Controllers\Admin\Tour\ConfirmationController;
use App\Http\Controllers\Admin\Tour\ExclusionController;
use App\Http\Controllers\Admin\Tour\FormController as AppFormController;
use App\Http\Controllers\Admin\Tour\GalleryController;
use App\Http\Controllers\Admin\Tour\InclusionController;
use App\Http\Controllers\Admin\Tour\ItineraryController;
use App\Http\Controllers\Admin\Tour\ItineraryFormController;
use App\Http\Controllers\Admin\Tour\TestimonialController;
use App\Http\Controllers\Admin\Tour\ThingController;
use App\Http\Controllers\Admin\Tour\TourController;
use App\Http\Controllers\Admin\Tour\TourDetailController;
use App\Http\Controllers\Admin\Tour\TripController;
use App\Http\Controllers\Admin\Traveller\TravellerController;

Route::group(['namespace' => 'Admin'], function () {
    Route::get('/admin/login', [LoginController::class, 'index'])->name('admin.login_form');
    Route::post('/login', [LoginController::class, 'adminLogin']);


    Route::group(['middleware' => 'auth:admin', 'prefix' => 'admin', 'as' => 'admin.'], function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboardView'])->name('dashboard');
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');


        Route::group(['prefix' => 'gallery', 'as' => 'gallery.'], function () {
            Route::get('list', [AppGalleryController::class, 'list'])->name('list');
            Route::get('form', [AppGalleryController::class, 'form'])->name('form');
            Route::post('add', [AppGalleryController::class, 'add'])->name('add');
            Route::get('delete/{id}', [AppGalleryController::class, 'delete'])->name('delete');
        });

        // Route::group(['prefix' => 'contact', 'as' => 'contact.'], function () {
        //     Route::get('list', [ContactController::class, 'list'])->name('list');
        //     Route::get('delete/{id}', [ContactController::class, 'delete'])->name('delete');
        // });


        //  Route::group(['prefix' => 'taxi', 'as' => 'taxi.'], function () {
        //     Route::get('list', [TaxiController::class, 'list'])->name('list');
        //     Route::get('delete/{id}', [TaxiController::class, 'delete'])->name('delete');
        // });


        //  Route::group(['prefix' => 'traveller', 'as' => 'traveller.'], function () {
        //     Route::get('list', [TravellerController::class, 'list'])->name('list');
        //     Route::get('delete/{id}', [TravellerController::class, 'delete'])->name('delete');
        // });


        // Route::group(['prefix' => 'safari', 'as' => 'safari.'], function () {
        //     Route::get('list', [SafariController::class, 'list'])->name('list');
        //     Route::get('delete/{id}', [SafariController::class, 'delete'])->name('delete');
        // });
        Route::group(['prefix' => 'desform', 'as' => 'desform.'], function () {
            Route::get('list', [FormController::class, 'list'])->name('list');
            Route::get('delete/{id}', [FormController::class, 'delete'])->name('delete');
        });


        Route::group(['prefix' => 'happy', 'as' => 'happy.'], function () {
            Route::get('list', [HappyController::class, 'list'])->name('list');
            Route::get('form', [HappyController::class, 'form'])->name('form');
            Route::post('add', [HappyController::class, 'add'])->name('add');
            Route::get('delete/{id}', [HappyController::class, 'delete'])->name('delete');
        });



        Route::group(['prefix' => 'gallerytwo', 'as' => 'gallerytwo.'], function () {
            Route::get('list', [GallerytwoController::class, 'list'])->name('list');
            Route::get('form', [GallerytwoController::class, 'form'])->name('form');
            Route::post('add', [GallerytwoController::class, 'add'])->name('add');
            Route::get('delete/{id}', [GallerytwoController::class, 'delete'])->name('delete');
        });

        Route::group(['prefix' => 'destination', 'as' => 'destination.'], function () {
            Route::get('list', [DestinationController::class, 'list'])->name('list');
            Route::get('form/{id?}', [DestinationController::class, 'form'])->name('form');
            Route::post('submit', [DestinationController::class, 'submit'])->name('submit');
            Route::get('status/{id}', [DestinationController::class, 'status'])->name('status');
            Route::get('feature/{id}', [DestinationController::class, 'feature'])->name('feature');
            Route::get('delete/{id}', [DestinationController::class, 'delete'])->name('delete');


            Route::group(['prefix' => 'detail', 'as' => 'detail.'], function () {
                Route::get('list/{id}', [DetailController::class, 'list'])->name('list');
                Route::post('submit', [DetailController::class, 'submit'])->name('submit');
                Route::post('update', [DetailController::class, 'update'])->name('update');
                Route::get('delete/{id}', [DetailController::class, 'delete'])->name('delete');
            });
        });


        // Route::group(['prefix' => 'tourform', 'as' => 'tourform.'], function () {
        //     Route::get('list', [AppFormController::class, 'list'])->name('list');
        //     Route::get('delete/{id}', [AppFormController::class, 'delete'])->name('delete');
        // });


        Route::group(['prefix' => 'tour', 'as' => 'tour.'], function () {
            Route::get('list', [TourController::class, 'list'])->name('list');
            Route::get('form/{id?}', [TourController::class, 'form'])->name('form');
            Route::post('submit', [TourController::class, 'submit'])->name('submit');
            Route::get('status/{id}', [TourController::class, 'status'])->name('status');
            Route::get('feature/{id}', [TourController::class, 'feature'])->name('feature');
            Route::get('delete/{id}', [TourController::class, 'delete'])->name('delete');


            // Route::group(['prefix' => 'itinerary_form', 'as' => 'itinerary_form.'], function () {
            //     Route::get('list', [ItineraryFormController::class, 'list'])->name('list');
            //     Route::get('delete/{id}', [ItineraryFormController::class, 'delete'])->name('delete');
            // });


            Route::group(['prefix' => 'detail', 'as' => 'detail.'], function () {
                Route::get('form/{id}', [TourDetailController::class, 'form'])->name('form');
                Route::post('submit', [TourDetailController::class, 'submit'])->name('submit');
            });
            
            Route::group(['prefix' => 'itinerary', 'as' => 'itinerary.'], function () {
                Route::get('list/{id}', [ItineraryController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [ItineraryController::class, 'form'])->name('form');
                Route::post('submit', [ItineraryController::class, 'submit'])->name('submit');
                Route::post('update', [ItineraryController::class, 'update'])->name('update');
                Route::get('delete/{id}', [ItineraryController::class, 'delete'])->name('delete');
            });
            Route::group(['prefix' => 'trip', 'as' => 'trip.'], function () {
                Route::get('list/{id}', [TripController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [TripController::class, 'form'])->name('form');
                Route::post('submit', [TripController::class, 'submit'])->name('submit');
                Route::post('update', [TripController::class, 'update'])->name('update');
                Route::get('delete/{id}', [TripController::class, 'delete'])->name('delete');
            });
            Route::group(['prefix' => 'inclusion', 'as' => 'inclusion.'], function () {
                Route::get('list/{id}', [InclusionController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [InclusionController::class, 'form'])->name('form');
                Route::post('submit', [InclusionController::class, 'submit'])->name('submit');
                Route::post('update', [InclusionController::class, 'update'])->name('update');
                Route::get('delete/{id}', [InclusionController::class, 'delete'])->name('delete');
            });
            Route::group(['prefix' => 'exclusion', 'as' => 'exclusion.'], function () {
                Route::get('list/{id}', [ExclusionController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [ExclusionController::class, 'form'])->name('form');
                Route::post('submit', [ExclusionController::class, 'submit'])->name('submit');
                Route::post('update', [ExclusionController::class, 'update'])->name('update');
                Route::get('delete/{id}', [ExclusionController::class, 'delete'])->name('delete');
            });
            Route::group(['prefix' => 'confirmation', 'as' => 'confirmation.'], function () {
                Route::get('list/{id}', [ConfirmationController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [ConfirmationController::class, 'form'])->name('form');
                Route::post('submit', [ConfirmationController::class, 'submit'])->name('submit');
                Route::post('update', [ConfirmationController::class, 'update'])->name('update');
                Route::get('delete/{id}', [ConfirmationController::class, 'delete'])->name('delete');
            });
            Route::group(['prefix' => 'cancellation', 'as' => 'cancellation.'], function () {
                Route::get('list/{id}', [CancellationController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [CancellationController::class, 'form'])->name('form');
                Route::post('submit', [CancellationController::class, 'submit'])->name('submit');
                Route::post('update', [CancellationController::class, 'update'])->name('update');
                Route::get('delete/{id}', [CancellationController::class, 'delete'])->name('delete');
            });
            Route::group(['prefix' => 'thing', 'as' => 'thing.'], function () {
                Route::get('list/{id}', [ThingController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [ThingController::class, 'form'])->name('form');
                Route::post('submit', [ThingController::class, 'submit'])->name('submit');
                Route::post('update', [ThingController::class, 'update'])->name('update');
                Route::get('delete/{id}', [ThingController::class, 'delete'])->name('delete');
            });
            Route::group(['prefix' => 'testimonial', 'as' => 'testimonial.'], function () {
                Route::get('list/{id}', [TestimonialController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [TestimonialController::class, 'form'])->name('form');
                Route::post('submit', [TestimonialController::class, 'submit'])->name('submit');
                Route::post('update', [TestimonialController::class, 'update'])->name('update');
                Route::get('delete/{id}', [TestimonialController::class, 'delete'])->name('delete');
            });
            Route::group(['prefix' => 'gallery', 'as' => 'gallery.'], function () {
                Route::get('list/{id}', [GalleryController::class, 'list'])->name('list');
                Route::get('form/{tour_id}/{id?}', [GalleryController::class, 'form'])->name('form');
                Route::post('submit', [GalleryController::class, 'submit'])->name('submit');
                Route::post('update', [GalleryController::class, 'update'])->name('update');
                Route::get('delete/{id}', [GalleryController::class, 'delete'])->name('delete');
            });
        });

        Route::group(['prefix' => 'daytour', 'as' => 'daytour.'], function () {
            Route::get('list', [DaytourController::class, 'list'])->name('list');
            Route::get('form/{id?}', [DaytourController::class, 'form'])->name('form');
            Route::post('submit', [DaytourController::class, 'submit'])->name('submit');
            Route::get('status/{id}', [DaytourController::class, 'status'])->name('status');
            Route::get('feature/{id}', [DaytourController::class, 'feature'])->name('feature');
            Route::get('delete/{id}', [DaytourController::class, 'delete'])->name('delete');


            Route::group(['prefix' => 'itinerary', 'as' => 'itinerary.'], function () {
                Route::get('list/{id}', [AppItineraryController::class, 'list'])->name('list');
                Route::get('form/{daytour_id}/{id?}', [AppItineraryController::class, 'form'])->name('form');
                Route::post('submit', [AppItineraryController::class, 'submit'])->name('submit');
                Route::post('update', [AppItineraryController::class, 'update'])->name('update');
                Route::get('delete/{id}', [AppItineraryController::class, 'delete'])->name('delete');
            });
              Route::group(['prefix' => 'formquery', 'as' => 'formquery.'], function () {
                Route::get('list', [FormQueryController::class, 'list'])->name('list');
                Route::get('delete/{id}', [FormQueryController::class, 'delete'])->name('delete');
            });
        });
    });
});
