<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Permission;
use App\Models\Log;
use App\Models\Card;

class User extends Authenticatable
{
        use HasApiTokens, HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'email',
        'password',
        'permission_id',
        'can_add',
        'can_edit',
        'can_delete',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'can_add' => 'boolean',
        'can_edit' => 'boolean',
        'can_delete' => 'boolean',
    ];

    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function logs()
    {
        return $this->hasMany(Log::class);
    }

    public function isAdmin()
    {
        return $this->permission && $this->permission->name === 'admin';
    }

    public function isUser()
    {
        return $this->permission && $this->permission->name === 'user';
    }

    public function getAccessibleCards()
    {
        if ($this->isAdmin()) {
            return Card::all();
        }
        
        return $this->cards;
    }
}
