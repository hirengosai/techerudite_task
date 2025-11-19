<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\CustomerRegistrationController;

Route::get('/', function () {
    return view('welcome');
});

// Register
// Route::get("register", [RegistrationController::class, "register"])->name("register");
Route::match(["get", "post"], "admin_register",[RegistrationController::class, "register"])->name("admin.register");

Route::match(["get", "post"], "customer_register",[CustomerRegistrationController::class, "customer_register"])->name("customer.register");


// Login
// Route::get("login", [RegistrationController::class, "login"])->name("login");
Route::match(["get", "post"], "customer_login", [CustomerRegistrationController::class, "customer_login"])->name("customer.login");
Route::match(["get", "post"], "admin_login", [RegistrationController::class, "admin_login"])->name("admin.login");

// Dashboard
Route::get("dashboard", [RegistrationController::class, "dashboard"])->name("dashboard");

// Logout
Route::get("admin_logout", [RegistrationController::class, "admin_logout"])->name("admin.logout");
Route::get("customer_logout", [CustomerRegistrationController::class, "customer_logout"])->name("customer.logout");
