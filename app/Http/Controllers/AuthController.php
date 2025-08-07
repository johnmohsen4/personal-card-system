<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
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
        'company' => 'required|string|max:255',
        'position' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
        'company_logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'permission_id' => 2,
    ]);

    $logoPath = $request->file('company_logo')->store('company_logos', 'public');

    Card::create([
        'Name' => $request->name,
        'Email' => $request->email,
        'Company' => $request->company,
        'Position' => $request->position,
        'Phone' => $request->phone,
        'Address' => $request->address,
        'Company_Logo' => $logoPath,
        'user_id' => $user->id,
        'permission_id' => 2,
    ]);

    Auth::login($user);

    return redirect()->route('user');
}
    }