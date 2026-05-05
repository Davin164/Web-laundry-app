<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model {
    use HasFactory;

    protected $fillable = [
        'booking_code','user_id','package_id','weight','quantity',
        'total_price','notes','pickup_address','pickup_date',
        'estimated_finish','finished_at','status','admin_notes',
    ];

    protected $casts = [
        'pickup_date'     => 'date',
        'estimated_finish'=> 'date',
        'finished_at'     => 'date',
        'total_price'     => 'decimal:2',
    ];

    public static array $statusLabels = [
        'pending'    => ['label' => 'Menunggu Konfirmasi', 'color' => 'warning'],
        'confirmed'  => ['label' => 'Dikonfirmasi',        'color' => 'info'],
        'picked_up'  => ['label' => 'Sudah Dijemput',      'color' => 'info'],
        'processing' => ['label' => 'Sedang Diproses',     'color' => 'primary'],
        'washing'    => ['label' => 'Sedang Dicuci',       'color' => 'primary'],
        'drying'     => ['label' => 'Sedang Dikeringkan',  'color' => 'primary'],
        'ironing'    => ['label' => 'Sedang Disetrika',    'color' => 'primary'],
        'ready'      => ['label' => 'Siap Diambil',        'color' => 'success'],
        'delivered'  => ['label' => 'Sedang Diantar',      'color' => 'success'],
        'completed'  => ['label' => 'Selesai',             'color' => 'success'],
        'cancelled'  => ['label' => 'Dibatalkan',          'color' => 'danger'],
    ];

    public function user()             { return $this->belongsTo(User::class); }
    public function package()          { return $this->belongsTo(Package::class); }
    public function trackingHistories(): HasMany
    {
        return $this->hasMany(TrackingHistory::class, 'booking_id');
    }

    public function getStatusLabel(): string { return self::$statusLabels[$this->status]['label'] ?? $this->status; }
    public function getStatusColor(): string { return self::$statusLabels[$this->status]['color'] ?? 'secondary'; }

    public static function generateCode(): string {
        $last = self::whereDate('created_at', today())->count() + 1;
        return 'LDR' . now()->format('Ymd') . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    public function calculateTotalPrice()
    {
        // Mengambil harga dari relasi package, default 0 jika tidak ada
        $pricePerKg = $this->package->price ?? 0;

        // Kembalikan hasil perkalian berat x harga
        return $this->weight * $pricePerKg;
    }
}
