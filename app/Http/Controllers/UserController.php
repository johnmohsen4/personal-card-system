<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Log;
use App\Models\User;
use App\Models\Card;
use Illuminate\Support\Facades\Auth;
use App\Helpers\SystemLogHelper;
use Barryvdh\DomPDF\Facade\Pdf;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cards = Card::with('user')->get();
        $logs = Log::with('user')->get();
        $users = User::all();

        return view ('index', compact('users', 'logs','cards',));
    }


    public function create()
    {
        
        return view ('createuser');
    }
    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'permission_id' => 'required|in:1,2', // 1 for admin, 2 for user
       ]);
    User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'permission_id' => $validated['permission_id'],
    ]);
    
    // Log the action
    SystemLogHelper::logAction("Created User: " . $validated['name']);

    
    return redirect('/cards')->with('success', 'User created successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function edit()
    {
        $users = User::where('permission_id', 2)->get([
            'id',
            'name',
            'email'
        ]);
        return view('edit_user', compact('users'));
    }
    public function update(Request $request)
    {
    
    $id = $request->user_id;
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,'.$id,
        'password' => 'nullable|min:6',
    ]);
    $user->name = $request->name;
    $user->email = $request->email;

    if($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }
    $user->save();

    // Log the action
    SystemLogHelper::logAction("Updated User: " . $user->name);

    return redirect()->route('cards')->with('success', 'User updated successfully');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        $user -> delete();
        
        

        SystemLogHelper::logAction("Deleted User: " . $user->name);


        return redirect()->back()->with('success','User Deleted Successfully');
    }
    public function updatePermissions(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->permission_id != 1) {
            abort(403, 'Unauthorized Access');
        }
        $request->validate([
            'can_add' => 'required|boolean',
            'can_edit' => 'required|boolean',
            'can_delete' => 'required|boolean',
            
        ]);
        $user = User::findOrFail($id);
        $user->can_add = $request->has('can_add');
        $user->can_edit = $request->has('can_edit');
        $user->can_delete = $request->has('can_delete');
        
        $user->save();

        SystemLogHelper::logAction("Updated permissions for User ID: {$id}");

        if ($request->ajax()) {
            return response()->json([
            'status' => 'ok',
            'message' => 'Permissions updated',
            'can_add' => $user->can_add,
            'can_edit' => $user->can_edit,
            'can_delete' => $user->can_delete,
            
        ]);
    }

    return back()->with('success', 'Permissions updated.');

}
public function bulkUpdatePermissions(Request $request)
{
    foreach ($request->permissions as $userId => $permission) {
        $user = User::find($userId);
        if ($user) {
            $user->can_add = !empty($permission['can_add']) ? 1 : 0;
            $user->can_edit = !empty($permission['can_edit']) ? 1 : 0;
            $user->can_delete = !empty($permission['can_delete']) ? 1 : 0;
            
            $user->save();
        }
        SystemLogHelper::logAction("Updated permissions for User ID: {$userId}");
    }

    return back()->with('success', 'Permissions updated successfully.');
}
public function myCards()
{
    $user = Auth::user();

    $cards = Card::where('user_id', $user->id)
    ->where('is_disabled',0)
    ->get();



    return view('user', compact('user', 'cards'));
}
}
