<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // After creating the user
        Log::create([
            'user_id' => Auth::id(),
            'action' => 'create',
            'ip_address' => $request->ip(),
            'mac_address' => $request->header('X-MAC-Address'),
            'description' => 'Created user',
        ]);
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
    public function update(Request $request, string $id)
    {
        //
        // After updating the user
        Log::create([
            'user_id' => Auth::id(),
            'action' => 'update',
            'ip_address' => $request->ip(),
            'mac_address' => $request->header('X-MAC-Address'),
            'description' => 'Updated user ID: ' . $id,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // After deleting the user
        Log::create([
            'user_id' => Auth::id(),
            'action' => 'delete',
            'ip_address' => request()->ip(),
            'mac_address' => request()->header('X-MAC-Address'),
            'description' => 'Deleted user ID: ' . $id,
        ]);
    }
}
