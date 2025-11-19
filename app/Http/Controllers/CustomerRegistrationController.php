<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class CustomerRegistrationController extends Controller
{
    // register
    public function customer_register(Request $request)
    {
        if ($request->isMethod("post")) {

            $request->validate([
                "fname" => "required|string",
                "lname" => "required|string",
                "email" => "required|email|unique:users",
                "password" => "required"
            ]);

            // create user
            $user = User::create([
                "fname" => $request->fname,
                "lname" => $request->lname,
                "email" => $request->email,
                "password" => bcrypt($request->password),
                "role" => "customer"
            ]);

            // auto login
            Auth::login($user);

            return to_route('dashboard');
        }

        return view("customer.customer_register");
    }

    public function customer_login(Request $request)
    {
        if ($request->isMethod("post")) {

            $request->validate([
                "email" => "required|email",
                "password" => "required"
            ]);

            if (Auth::attempt([
                "email" => $request->email,
                "password" => $request->password
            ])) {

                // Allow only customers to login here
                if (Auth::user()->role === 'customer') {
                    return redirect()->route("dashboard");
                }

                Auth::logout();
                return redirect()->route("customer.login")->with("error", "You are not allowed to login from here.");
            }

            return redirect()->route("customer.login")->with("error", "Invalid login details.");
        }

        return view("customer.login");
    }

        public function customer_logout()
    {
        Session::flush();
        Auth::logout();

        return to_route("customer_login")->with("success", "Logged out successfully");
    }
}
