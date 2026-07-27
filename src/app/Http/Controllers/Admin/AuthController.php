<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view("admin.login");
    }

    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            "username" => "required",
            "password" => "required",
        ]);

        $admin = Admin::where("username", $validated["username"])->first();
        if ($admin && password_verify($validated["password"], $admin->password)) {
            session(["admin_id" => $admin->id, "admin_username" => $admin->username]);
            return redirect()->route("admin.dashboard");
        }

        return back()->withErrors(["error" => "Неверный логин или пароль"]);
    }

    public function logout()
    {
        session()->forget(["admin_id", "admin_username"]);
        return redirect()->route("admin.login");
    }
}
