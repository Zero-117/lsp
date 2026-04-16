<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

// Model Booking mewakili transaksi pemesanan tiket milik user.
class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const PAYMENT_PENDING = 'pending';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_REJECTED = 'rejected';

    public const METHOD_BANK_TRANSFER = 'bank_transfer';

    public const METHOD_E_WALLET = 'e_wallet';

    public const PAYMENT_OPTIONS = [
        self::METHOD_BANK_TRANSFER => [
            'bca' => [
                'label' => 'Bank BCA',
                'account_name' => 'PT Smart Flight Nusantara',
                'account_number' => '0145588990',
            ],
            'mandiri' => [
                'label' => 'Bank Mandiri',
                'account_name' => 'PT Smart Flight Nusantara',
                'account_number' => '1380012456789',
            ],
            'bri' => [
                'label' => 'Bank BRI',
                'account_name' => 'PT Smart Flight Nusantara',
                'account_number' => '123456789001',
            ],
            'bni' => [
                'label' => 'Bank BNI',
                'account_name' => 'PT Smart Flight Nusantara',
                'account_number' => '880012345678',
            ],
            'btn' => [
                'label' => 'Bank BTN',
                'account_name' => 'PT Smart Flight Nusantara',
                'account_number' => '9200012345678',
            ],
            'cimb_niaga' => [
                'label' => 'CIMB Niaga',
                'account_name' => 'PT Smart Flight Nusantara',
                'account_number' => '800123450099',
            ],
            'bsi' => [
                'label' => 'Bank Syariah Indonesia',
                'account_name' => 'PT Smart Flight Nusantara',
                'account_number' => '7770011223344',
            ],
        ],
        self::METHOD_E_WALLET => [
            'gopay' => [
                'label' => 'GoPay',
                'account_name' => 'Smart Flight',
                'account_number' => '081234567890',
            ],
            'ovo' => [
                'label' => 'OVO',
                'account_name' => 'Smart Flight',
                'account_number' => '081298765432',
            ],
            'dana' => [
                'label' => 'DANA',
                'account_name' => 'Smart Flight',
                'account_number' => '081277889900',
            ],
            'shopeepay' => [
                'label' => 'ShopeePay',
                'account_name' => 'Smart Flight',
                'account_number' => '081355667788',
            ],
            'linkaja' => [
                'label' => 'LinkAja',
                'account_name' => 'Smart Flight',
                'account_number' => '081366778899',
            ],
            'isaku' => [
                'label' => 'i.saku',
                'account_name' => 'Smart Flight',
                'account_number' => '081344556677',
            ],
        ],
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'flight_id',
        'booking_code',
        'passenger_name',
        'email',
        'phone',
        'class',
        'seat_number',
        'total_price',
        'payment_method',
        'payment_channel',
        'payment_destination_name',
        'payment_destination_number',
        'payment_status',
        'payment_proof',
        'paid_at',
        'admin_note',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    /**
     * @return array<int, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_REJECTED,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function paymentStatuses(): array
    {
        return [
            self::PAYMENT_PENDING,
            self::PAYMENT_PAID,
            self::PAYMENT_REJECTED,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function paymentMethods(): array
    {
        return [
            self::METHOD_BANK_TRANSFER,
            self::METHOD_E_WALLET,
        ];
    }

    /**
     * @return array<string, array<string, array<string, string>>>
     */
    public static function paymentOptions(): array
    {
        return self::PAYMENT_OPTIONS;
    }

    /**
     * @return array<int, string>
     */
    public static function paymentChannels(?string $method): array
    {
        if (! $method || ! array_key_exists($method, self::PAYMENT_OPTIONS)) {
            return [];
        }

        return array_keys(self::PAYMENT_OPTIONS[$method]);
    }

    /**
     * @return array<string, string>|null
     */
    public static function paymentOption(?string $method, ?string $channel): ?array
    {
        if (! $method || ! $channel) {
            return null;
        }

        return Arr::get(self::PAYMENT_OPTIONS, "{$method}.{$channel}");
    }

    /**
     * @return array<string, string>|null
     */
    public function selectedPaymentOption(): ?array
    {
        return self::paymentOption($this->payment_method, $this->payment_channel);
    }

    public function paymentProofUrl(): ?string
    {
        if (! $this->payment_proof) {
            return null;
        }

        return Storage::url($this->payment_proof);
    }
}
