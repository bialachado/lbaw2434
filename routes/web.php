<?php

use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\MainFeaturesController;
use App\Http\Controllers\SuggestionsController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnswerController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::redirect('/', '/home');

// Home
Route::controller(HomePageController::class)->group(function(){
    Route::get('/home', 'showHomePage')->name('home');
});


// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});


//STATIC PAGES-- will be changed later into a get only (no controllers)
Route::controller(AboutController::class)->group(function () {
    Route::get('/about','showAbout')->name('about_us');
});

Route::controller(MainFeaturesController::class)->group(function(){
    Route::get('/mainFeatures', 'showMainFeatures')->name('main_features');
});

Route::controller(SuggestionsController::class)->group(function(){
    Route::get('/suggestions','showSuggestions')->name('suggestions');
});

Route::controller(ContactsController::class)->group(function(){
    Route::get('/contacts','showContacts')->name('contacts');
});


// USER PAGES
/*
Route::controller(UserProfileController::class)->group(function(){
    Route::get('/userProfile','showUserProfile')->name('userProfile');
});
*/
//UserProfile related
Route::get('/userProfile/{id}', [UserProfileController::class, 'showUserProfile'])->name('userProfile');



//Route::get('/user/{id}/edit', [UserProfileController::class, 'edit'])->name('user.edit');
//Route::put('/user/{id}', [UserProfileController::class, 'update'])->name('user.update');

//UserProfile related
Route::get('/userProfile/{id}', [UserProfileController::class, 'showUserProfile'])->name('userProfile');
Route::get('/user/{id}/edit', [UserProfileController::class, 'edit'])->name('user.edit');
Route::put('/user/{id}', [UserProfileController::class, 'update'])->name('user.update');

Route::get('/user/{id}/change-password', [UserProfileController::class, 'changePassword'])->name('password.change');
Route::put('/user/{id}/update-password', [UserProfileController::class, 'updatePassword'])->name('password.update');

//User related
Route::get('/user/{user}', [UserController::class, 'show'])->name('user.show');
//route delete question


//question related
Route::delete('/questions/{question_id}', [QuestionController::class, 'deleteQuestion'])->name('questions.delete');

Route::get('/questions/create', [QuestionController::class, 'create'])->name('questions.create');

Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');

Route::get('/questions/{id}/edit', [QuestionController::class, 'edit'])->name('questions.edit');

Route::put('/questions/{id}', [QuestionController::class, 'update'])->name('questions.update');

Route::post('/questions/{question_id}', [AnswerController::class, 'createAnswer'])->name('answers.store');

Route::get('/questions/{id}', [QuestionController::class, 'show'])
->where('id', '[0-9]+')
->name('question.show');




//delete answer
Route::delete('/answers/{answer_id}', [AnswerController::class, 'deleteAnswer'])->name('answers.delete');
Route::middleware('auth')->group(function() {
    Route::get('/answers/{id}/edit', [AnswerController::class, 'edit'])->name('answers.edit');
    Route::put('/answers/{id}', [AnswerController::class, 'update'])->name('answers.update');
});



// Question related


Route::get('/questions/filter-by-tag', [QuestionController::class, 'filterByTags'])->name('questions.filterByTags');



//search
Route::get('/search', [SearchController::class, 'search'])->name('search');


//personal feed 
Route::get('/my-feed', [HomePageController::class, 'showMyFeed'])->name('myFeed');

