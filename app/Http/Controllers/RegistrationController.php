<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class RegistrationController extends Controller
{
    // register
    public function register(Request $request)
    {
        if ($request->isMethod("post")) {

            $request->validate([
                "fname" => "required|string",
                "lname" => "required|string",
                "email" => "required|email|unique:users",
                "password" => "required|min:6"
            ]);

            // Create admin user
            $user = User::create([
                "role" => "admin",
                "fname" => $request->fname,
                "lname" => $request->lname,
                "email" => $request->email,
                "password" => bcrypt($request->password),
            ]);

            // Auto login admin
            Auth::login($user);

            return to_route('dashboard')->with("success", "Admin registered successfully!");
        }

        return view("admin.register");
    }


    // login
    public function admin_login(Request $request)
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

                // Only allow admin login
                if (Auth::user()->role == 'admin') {
                    return redirect()->route("dashboard");
                }

                Auth::logout();
                return redirect()->route("login")->with("error", "You are not allowed to login from here.");
            }

            return redirect()->route("login")->with("error", "Invalid login details.");
        }

        return view("admin.login");
    }


    // dashboard
    public function dashboard()
    {
        // If not logged in → redirect to login with message
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must login first.');
        }

        return view("dashbord"); // FIXED VIEW NAME
    }


    // logout
    public function admin_logout()
    {
        Session::flush();
        Auth::logout();

        return to_route("admin.login")->with("success", "Logged out successfully");
    }
}
