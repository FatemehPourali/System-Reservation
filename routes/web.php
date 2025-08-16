<?php

use App\Http\Controllers\Consultant\ConsultantController;
use App\Http\Controllers\Consultant\ConsultantDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\AppointmentController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth routes (login/register)
Auth::routes();

Route::middleware(['auth' , 'auth.user' , 'auth.consultant'])->group(function () {
    Route::get ('/home'       , [HomeController::class    , 'index'   ])->name('home'   );
    Route::get ('/profile'    , [ProfileController::class , 'show'    ])->name('show.profile');
    Route::post('/profile'    , [ProfileController::class , 'update'  ])->name('update.profile');
});


// User Panel
Route::middleware(['auth', 'auth.user'])->prefix('user')
    ->group(function () {
        Route::get ('/dashboard'                , [UserDashboardController::class  , 'index'        ])->name('user.dashboard'               );

        Route::get ('/consultants'              , [AppointmentController::class, 'listConsultants'  ])->name('consultants.list'             );
        Route::get ('/consultants/{id}'         , [AppointmentController::class, 'showConsultant'   ])->name('consultants.show'             );

        Route::get ('/{id}/appointment'         , [AppointmentController::class, 'showAppointment'  ])->name('appointments.showAppointment' );
        Route::post('/appointments'             , [AppointmentController::class, 'book'             ])->name('appointments.book'            );
        Route::post('/appointments/{id}/cancel' , [AppointmentController::class, 'cancel'           ])->name('appointments.cancel'          );

        Route::get ('/appointment'              , [UserController::class       , 'userAppointment'  ])->name('appointments.userAppointment' );
});


// Consultant Panel
Route::middleware(['auth', 'auth.consultant'])->prefix('consultant')
    ->group(function () {
        Route::get ('/dashboard'           , [ConsultantDashboardController::class  , 'index'                  ])->name('consultant.dashboard'   );
        Route::get ('/appointments'        , [ConsultantController         ::class  , 'consultantAppointment'  ])->name('consultant.Appointment' );
});
