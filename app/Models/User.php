<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','phone','address','password','role'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['password' => 'hashed'];
    public function bookings() { return $this->hasMany(Booking::class); }

    public function isAdmin(): bool
{
    return $this->role === 'admin';
}
}
