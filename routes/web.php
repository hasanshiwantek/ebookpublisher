<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailController;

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

Route::get('/welcome', function () {
    return view('welcome');
});


Route::get('/', function () {
    return view('index');
});

Route::get('/about-us', function () {
    return view('about');
});

Route::get('/affiliate-marketing', function () {
    return view('affiliate');
});
Route::get('/amazon-publishing', function () {
    return view('amazon-publishing');
});

Route::get('/audible-publishing', function () {
    return view('audible-publishing');
});


Route::get('/authors-web-design', function () {
    return view('authors-web-desing');
});

Route::get('/autobiographies', function () {
    return view('autobiographies');
});

Route::get('/banner-ads', function () {
    return view('banner-ads');
});

Route::get('/barnes-nobles-publishing', function () {
    return view('barnes-nobles-publishing');
});

Route::get('/beauty-ghostwriting', function () {
    return view('beauty-ghostwriting');
});

Route::get('/billboard', function () {
    return view('billboard');
});

Route::get('/blog-ghostwriting', function () {
    return view('blog-ghostwriting');
});

Route::get('/book-video-trailer', function () {
    return view('book-video-trailer');
});

Route::get('/book-writing', function () {
    return view('book-writing');
});

Route::get('/brochure-design', function () {
    return view('brochure-design');
});

Route::get('/business-books', function () {
    return view('business-books');
});


Route::get('/business-card', function () {
    return view('business-card');
});


Route::get('/business-ghostwriting', function () {
    return view('business-ghostwriting');
});

Route::get('/calendars', function () {
    return view('calendars');
});

Route::get('/case-study-design', function () {
    return view('case-study-design');
});
Route::get('/celebrity-ghostwriting', function () {
    return view('celebrity-ghostwriting');
});


Route::get('/childrens-books', function () {
    return view('childrens-books');
});

Route::get('/contact-us', function () {
    return view('contact-us');
});

Route::get('/cookbooks', function () {
    return view('cookbooks');
});

Route::get('/custom-book-cover', function () {
    return view('custom-book-cover');
});

Route::get('/dating-ghostwriting', function () {
    return view('dating-ghostwriting');
});

Route::get('/ecommerce-website', function () {
    return view('ecommerce-website');
});


Route::get('/editing-and-proofreading', function () {
    return view('editing-and-proofreading');
});

Route::get('/envelope', function () {
    return view('envelope');
});
Route::get('/facebook-cover', function () {
    return view('facebook-cover');
});
Route::get('/fantasy-ghostwriting', function () {
    return view('fantasy-ghostwriting');
});

Route::get('/fiction', function () {
    return view('fiction');
});

Route::get('/flyer', function () {
    return view('flyer');
});

Route::get('/ghostwriting', function () {
    return view('ghostwriting');
});
Route::get('/health-and-fitness', function () {
    return view('health-and-fitness');
});
Route::get('/ibook-publishing', function () {
    return view('ibook-publishing');
});
Route::get('/illustrations', function () {
    return view('illustrations');
});
Route::get('/influencer-marketing', function () {
    return view('influencer-marketing');
});
Route::get('/ingramspark-publishing', function () {
    return view('ingramspark-publishing');
});
Route::get('/journals', function () {
    return view('journals');
});
Route::get('/legal-ghostwriting', function () {
    return view('legal-ghostwriting');
});

Route::get('/letterhead', function () {
    return view('letterhead');
});
Route::get('/logo-design', function () {
    return view('logo-design');
});
Route::get('/marketing-assistant', function () {
    return view('marketing-assistant');
});
Route::get('/medical-ghostwriting', function () {
    return view('medical-ghostwriting');
});
Route::get('/non-fiction', function () {
    return view('non-fiction');
});
Route::get('/novels', function () {
    return view('novels');
});
Route::get('/orm', function () {
    return view('orm');
});
Route::get('/pricing', function () {
    return view('pricing');
});
Route::get('/privacy-policy', function () {
    return view('privacy-policy');
});
Route::get('/publishing', function () {
    return view('publishing');
});
Route::get('/rap-ghostwriting', function () {
    return view('rap-ghostwriting');
});
Route::get('/research', function () {
    return view('research');
});

Route::get('/research-and-copywriting', function () {
    return view('research-and-copywriting');
});

Route::get('/reviews', function () {
    return view('review');
});

Route::get('/screenplay-ghostwriting', function () {
    return view('screenplay-ghostwriting');
});

Route::get('/search-engine-optimization', function () {
    return view('search-engine-optimization');
});

Route::get('/self-help', function () {
    return view('self-help');
});

Route::get('/smm-marketing', function () {
    return view('smm-marketing');
});

Route::get('/stationery', function () {
    return view('stationery');
});

Route::get('/terms-and-conditions', function () {
    return view('terms-and-conditions');
});

Route::get('/wikipedia-maintenance-and-management', function () {
    return view('wikipedia-maintenance-and-management');
});

Route::get('/wikipedia-page-creation', function () {
    return view('wikipedia-page-creation');
});
Route::get('/wikipedia-page-editing', function () {
    return view('wikipedia-page-editing');
});
Route::get('/wikipedia-page-translation', function () {
    return view('wikipedia-page-translation');
});
Route::get('/wikipedia-page-update', function () {
    return view('wikipedia-page-update');
});


//Emails

Route::post('/form-submit', [EmailController::class, 'getlead']);