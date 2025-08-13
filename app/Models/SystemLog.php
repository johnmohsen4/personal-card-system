<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'ip_address',
        'mac_address',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
