<?php

declare(strict_types=1);

namespace App\Models;

use App\Domain\Shared\Casts\DecimalCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trade extends Model
{
    public const UPDATED_AT = null; // Only use created_at, no updated_at

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'buy_order_id',
        'sell_order_id',
        'symbol',
        'price',
        'amount',
        'buyer_fee',
        'seller_fee',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => DecimalCast::class,
            'amount' => DecimalCast::class,
            'buyer_fee' => DecimalCast::class,
            'seller_fee' => DecimalCast::class,
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function buyOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'buy_order_id');
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function sellOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'sell_order_id');
    }

    public function totalValue(): string
    {
        return \bcmul($this->price, $this->amount, 8);
    }

    public function totalFees(): string
    {
        return \bcadd($this->buyer_fee, $this->seller_fee, 8);
    }
}
