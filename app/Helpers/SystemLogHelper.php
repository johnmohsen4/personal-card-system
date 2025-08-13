<?php

namespace App\Helpers;

use App\Models\SystemLog;
use Illuminate\Support\Facades\Auth;

class SystemLogHelper
{
    public static function logAction($action)
    {
        SystemLog::create([
            'user_id' => Auth::id(),
            'ip_address' => request()->ip(),
            'mac_address' => exec('getmac'),
            'action' => $action,
            'timestamp' => now(),
        ]);
}
};