<?php

namespace App\Http\Controllers\Admin;
use App\Models\SystemLog;

use App\Http\Controllers\Controller;

class SystemLogController extends Controller
{
    public function index()
{
    $logs = SystemLog::with('user')->orderBy('timestamp', 'desc')->paginate(20);
    return view('admin.logs.index', compact('logs'));
}
}
