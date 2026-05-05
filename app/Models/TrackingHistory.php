<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackingHistory extends Model {
    use HasFactory;

    protected $fillable = ['booking_id','status','description','updated_by'];

    public function booking()   { return $this->belongsTo(Booking::class); }
    public function updatedBy() { return $this->belongsTo(User::class, 'updated_by'); }


}
