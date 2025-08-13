<?php
use App\Models\Card;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\SystemLog;
use Illuminate\Support\Facades\Log;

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
// public function logAction(Request $request)
// {
//     $user = Auth::user();
//     $ipAddress = $request->ip();
//     $macAddress = $this->getMacAddress();
//     $username= $user ? $user->name : 'Guest';

//     if (!$user) {
//         return response()->json(['error' => 'User not authenticated'], 401);
//     }
//     if ($user->permession_id == 1) {
//         Log::info('Admin action logged by ' . $user->name);
//     } else {
//         Log::info('User action logged by ' . $user->name);
//     }
//     return response()->json(['message' => 'Action logged successfully']);
// }
// public function storeLog($action, $details, $userName, $ipAddress, $macAddress)
// {
//     $logMessage = now()->format('Y-m-d H:i:s') . " - {$userName} - {$action} - {$details} - IP: {$ipAddress} - MAC: {$macAddress}";
//     Log::channel('system_logs')->info($logMessage);
// }
public function storeLog($action, $details = null){
    $user = Auth::user();
    $ipAddress = request()->ip();
    $macAddress = $this->getMacAddress();
    $username = $user ? $user->name : 'Guest';
    $role = ($user && $user->permission_id == 1) ? 'Admin' : 'User';


     $logMessage = now()->format('Y-m-d H:i:s')
            . " - {$role} {$username}"
            . " - {$action}"
            . ($details ? " - {$details}" : "")
            . " - IP: {$ipAddress}"
            . " - MAC: {$macAddress}";
    Log::channel('system_logs')->info($logMessage);
}
private function getMacAddress()
{
    $mac = exec('getmac');
    return strtok($mac, ' ');
}
}