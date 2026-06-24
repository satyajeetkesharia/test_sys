<?php
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\NEventController;
use App\Http\Controllers\SurveyQuestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('events', EventController::class);

Route::get('/events/create', [EventController::class, 'create']);



use App\Http\Controllers\RegistrationController;

Route::get(
    '/events/{event}/register',
    [RegistrationController::class, 'create']
);

Route::post(
    '/events/{event}/register',
    [RegistrationController::class, 'register']
);

Route::get(
    '/events/{event}/registrations',
    [RegistrationController::class, 'index']
);

Route::get(
    '/registration/{id}/check-in',
    [RegistrationController::class, 'checkIn']
);

Route::get(
    '/registration/{id}/check-out',
    [RegistrationController::class, 'checkOut']
);




Route::get('/events', [EventController::class, 'index'])->name('events.index');

Route::get('/events/create', [EventController::class, 'create'])->name('events.create');

Route::post('/events', [EventController::class, 'store'])->name('events.store');

Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');

Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');

Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');

Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');


Route::get(
    '/events/{event}/registrations',
    [RegistrationController::class, 'index']
)->name('events.registrations');



Route::get(
    '/events/{event}/registrations',
    [RegistrationController::class, 'index']
)->name('events.registrations');



Route::get(
    '/registration/{id}/check-in',
    [RegistrationController::class,'checkIn']
)->name('registration.checkin');

Route::get(
    '/registration/{id}/check-out',
    [RegistrationController::class,'checkOut']
)->name('registration.checkout');


Route::get(
    '/surveys',
    [SurveyController::class,'index']
)->name('surveys.index');

Route::get(
    '/surveys/create',
    [SurveyController::class,'create']
)->name('surveys.create');

Route::post(
    '/surveys/store',
    [SurveyController::class,'store']
)->name('surveys.store');


Route::get(
    '/surveys/{survey}/questions',
    [SurveyQuestionController::class,'index']
);

Route::post(
    '/surveys/{survey}/questions',
    [SurveyQuestionController::class,'store']
);


