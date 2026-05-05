<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model {
    use HasFactory;

    protected $fillable = ['name','description','type','price','estimated_days','is_active'];
    protected $casts = ['is_active' => 'boolean', 'price' => 'decimal:2'];

    public function bookings() { return $this->hasMany(Booking::class); }

    public function getTypeLabel(): string {
        return match($this->type) {
            'kiloan'  => 'Per Kilogram',
            'satuan'  => 'Per Satuan (Pcs)',
            'express' => 'Express (< 24 jam)',
            default   => $this->type,
        };
    }
}
