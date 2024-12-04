<?php

use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\VerifiedUserController;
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

//--HomePage routes--//
Route::controller(HomePageController::class)->group(function(){
    Route::get('/home', 'showHomePage')->name('home');
    Route::get('/my-feed', 'showMyFeed')->name('myFeed');
    //--static--//
    Route::get('/about','showAbout')->name('about_us');
    Route::get('/mainFeatures', 'showMainFeatures')->name('main_features');
    Route::get('/suggestions','showSuggestions')->name('suggestions');
    Route::get('/contacts','showContacts')->name('contacts');
});


//--Authentication routes--//
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});


//-- UserProfile related routes --//
Route::controller(UserProfileController::class)->group(function(){
    Route::get('/userProfile','showUserProfile')->name('userProfile');
    Route::get('/userProfile/{id}', 'showUserProfile')->name('userProfile');
    Route::get('/user/{id}/edit', 'edit')->name('user.edit');
    Route::put('/user/{id}', 'update')->name('user.update');
    Route::get('/user/{id}/change-password', 'changePassword')->name('password.change');
    Route::put('/user/{id}/update-password', 'updatePassword')->name('password.update');
    Route::get('/user/{user}', 'show')->name('user.show');
});

     
//-- question related routes --//
Route::controller(QuestionController::class)->group(function () {    
    Route::delete('/questions/{question_id}',  'deleteQuestion')->name('questions.delete');
    
    Route::get('/questions/create', 'create')->name('questions.create');

    Route::post('/questions', 'store')->name('questions.store');

    Route::get('/questions/{id}/edit', 'edit')->name('questions.edit');

    Route::put('/questions/{id}', 'update')->name('questions.update');

    Route::get('/questions/{id}', 'show') ->where('id', '[0-9]+') ->name('question.show');
    
    Route::get('/questions/filter-by-tag','filterByTags')->name('questions.filterByTags');
    
});


//-- Answer related routes --//
Route::controller(AnswerController::class)->group(function () { 
    Route::delete('/answers/{answer_id}', 'deleteAnswer')->name('answers.delete');
    Route::post('/questions/{question_id}','createAnswer')->name('answers.store');  
});


//-- search route --//
Route::get('/search', [SearchController::class, 'search'])->name('search');


//NEW routes
Route::get('/tags/create', [TagController::class, 'showCreateForm'])->name('tags.create')->middleware('auth');
Route::post('/tags', [TagController::class, 'store'])->name('tags.store')->middleware('auth');

Route::middleware('auth')->group(function() {
    Route::get('/answers/{id}/edit', [AnswerController::class, 'edit'])->name('answers.edit');
    Route::put('/answers/{id}', [AnswerController::class, 'update'])->name('answers.update');
});



Route::get('/userAdministration',[UserController::class, 'index'])->name('user_administration');//view
Route::post('/users/create', [UserController::class, 'create'])->name('users.create');//create
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');//delete
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');//edit



Route::post('/user/{id}/tags', [UserProfileController::class, 'addTags'])->name('user.addTags');
Route::get('/myFeed', [QuestionController::class, 'myFeed'])->name('myFeed');



Route::post('/profile-picture', [UserController::class, 'updateProfilePicture'])->name('user.updateProfilePicture');//addpfpic

Route::post('/apply-for-verification', [UserController::class, 'applyForVerification'])->name('user.applyForVerification');//ask for verified

Route::get('/verification-requests', [UserController::class, 'verificationRequests'])->name('admin.verificationRequests');
Route::delete('/verified-users/{id}', [VerifiedUserController::class, 'destroyVerifiedUser'])->name('verified_users.destroy');//delete request to be verified
Route::post('/verification-approve/{userId}', [UserController::class, 'approveVerification'])->name('admin.approveVerification');




