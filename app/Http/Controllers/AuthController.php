<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Helpers\SystemLogHelper;
use App\Models\Card;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->permission_id == 1) {
                return redirect()->route('cards')->with('success', 'Welcome back, Admin!');
            } elseif ($user->permission_id == 2) {
                return redirect()->route('user', ['id' => $user->id])->with('success', 'Welcome back, ' . $user->name . '!');
            } else {
                Auth::logout();
                return back()->withErrors(['login' => 'No permission assigned to this user.']);
            }
        }
            return back()->withErrors(['email' => 'Invalid Email Or Password']);
        }


        public function showRegisterForm()
        {
            return view('register');
        }

        
        public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:6',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'permission_id' => 2,
    ]);


    Auth::login($user);


    // Log the registration action
    SystemLogHelper::logAction("Registered new user: " . $user->name);

    return redirect()->route('user', ['id' => $user->id])
        ->with('success', 'Registration successful! Welcome, ' . $user->name . '!');
}
    }