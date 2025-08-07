<?php
use App\Models\Card;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $credentials =$request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            // Authentication passed...
            $user = Auth::user();
        

        if ($user->permession_id == 1) {
            // Admin:
            return view('index', [
                'cards' => Card::all(),
            ]);
        } elseif($user->permession_id == 2) {
            // User:
            return view('index', [
                'cards' => Card::where('user_id', $user->id)->get(),
            ]);
        } else {
            Auth::logout();
            return redirect('/login')->with('error', 'You do not have permission to access this page.');
        }
    } else {
        return view('index', compact('cards'));
    }
}


}