<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Card extends Model
{
    use HasFactory;

    // Add fillable properties if needed
    protected $fillable = [
        'Name',
        'Company',
        'Position',
        'Email',
        'Phone',
        'Address',
        'Company_Logo',
        'QR_code',
        'user_id',
    ];
    public function admin()
    {
        $users = Card::all();
        return view ('index', compact ('users'));
    }

     public function user($id)
    {
        $user = Card::findOrFail($id);
        return view ('user', compact ('user'));
    }
    public function userCard()
    {
        return $this->belongsTo(User::class);
    }
}