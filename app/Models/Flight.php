<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model Flight mewakili jadwal penerbangan yang bisa ditampilkan dan dipesan.
class Flight extends Model
{
    use HasFactory;

    // Daftar class yang bisa dipilih user saat booking.
    public const CLASS_ECONOMY = 'economy';

    public const CLASS_BUSINESS = 'business';

    public const CLASS_FIRST = 'first';

    // Daftar status yang menjelaskan apakah flight masih bisa dipesan atau tidak.
    public const STATUS_AVAILABLE = 'available';

    public const STATUS_FULL = 'full';

    public const STATUS_INACTIVE = 'inactive';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'airline_id',
        'flight_number',
        'origin',
        'destination',
        'departure_date',
        'departure_time',
        'arrival_date',
        'arrival_time',
        'available_seats',
        'price',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Casting membuat data dari database otomatis berubah ke tipe yang lebih cocok.
            'departure_date' => 'date',
            'arrival_date' => 'date',
            'available_seats' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    public function airline(): BelongsTo
    {
        // Satu flight dimiliki oleh satu maskapai.
        return $this->belongsTo(Airline::class);
    }

    public function bookings(): HasMany
    {
        // Satu flight bisa punya banyak booking dari banyak user.
        return $this->hasMany(Booking::class);
    }

    public function classPrice(string $travelClass): float
    {
        // Harga akhir booking dihitung dari harga dasar flight + pengali sesuai class.
        $basePrice = (float) $this->price;

        return match ($travelClass) {
            self::CLASS_BUSINESS => $basePrice * 1.45,
            self::CLASS_FIRST => $basePrice * 1.9,
            default => $basePrice,
        };
    }

    /**
     * @return array<int, string>
     */
    public static function classes(): array
    {
        // Dipakai untuk membuat dropdown class di form booking user.
        return [
            self::CLASS_ECONOMY,
            self::CLASS_BUSINESS,
            self::CLASS_FIRST,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function statuses(): array
    {
        // Dipakai untuk membuat dropdown status di form admin.
        return [
            self::STATUS_AVAILABLE,
            self::STATUS_FULL,
            self::STATUS_INACTIVE,
        ];
    }

    public function activeBookingsCount(): int
    {
        // Booking pending dan approved sama-sama dianggap "memakai kursi".
        return $this->bookings()
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])
            ->count();
    }

    public function seatsRemaining(): int
    {
        // Hitung sisa kursi dari total kursi dikurangi booking aktif.
        return max($this->available_seats - $this->activeBookingsCount(), 0);
    }

    public function syncAvailabilityStatus(): void
    {
        // Jika flight dimatikan admin, status inactive jangan diubah otomatis.
        if ($this->status === self::STATUS_INACTIVE) {
            return;
        }

        // Selain inactive, status akan otomatis jadi available atau full berdasarkan sisa kursi.
        $this->forceFill([
            'status' => $this->seatsRemaining() > 0 ? self::STATUS_AVAILABLE : self::STATUS_FULL,
        ])->save();
    }
}
