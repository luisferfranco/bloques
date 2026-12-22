<?php

namespace App\Models;

use Database\Factories\ServiceOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded([])]
class ServiceOrder extends Model
{
    /** @use HasFactory<ServiceOrderFactory> */
    use HasFactory;

    public const STATUS_RECEIVED = 'received';

    public const STATUS_DIAGNOSING = 'diagnosing';

    public const STATUS_AWAITING_APPROVAL = 'awaiting_approval';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_ON_HOLD = 'on_hold';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'promised_at' => 'datetime',
            'completed_at' => 'datetime',
            'delivered_at' => 'datetime',
            'subtotal' => 'integer',
            'discount' => 'integer',
            'tax' => 'integer',
            'total' => 'integer',
            'odometer' => 'integer',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_RECEIVED => 'Recibido',
            self::STATUS_DIAGNOSING => 'En diagnóstico',
            self::STATUS_AWAITING_APPROVAL => 'En espera de aprobación',
            self::STATUS_APPROVED => 'Aprobado',
            self::STATUS_IN_PROGRESS => 'En progreso',
            self::STATUS_ON_HOLD => 'En espera',
            self::STATUS_COMPLETED => 'Completado',
            self::STATUS_DELIVERED => 'Entregado',
            self::STATUS_CANCELLED => 'Cancelado',
        ];
    }

    public static function statusTransitions(): array
    {
        return [
            self::STATUS_RECEIVED => [self::STATUS_DIAGNOSING],
            self::STATUS_DIAGNOSING => [self::STATUS_AWAITING_APPROVAL],
            self::STATUS_AWAITING_APPROVAL => [self::STATUS_APPROVED, self::STATUS_CANCELLED],
            self::STATUS_APPROVED => [self::STATUS_IN_PROGRESS],
            self::STATUS_IN_PROGRESS => [self::STATUS_ON_HOLD, self::STATUS_COMPLETED],
            self::STATUS_ON_HOLD => [self::STATUS_IN_PROGRESS],
            self::STATUS_COMPLETED => [self::STATUS_DELIVERED],
            self::STATUS_DELIVERED => [],
            self::STATUS_CANCELLED => [],
        ];
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, self::statusTransitions()[$this->status] ?? [], true);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function openedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opened_by');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ServiceOrderItem::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(CustomerNote::class);
    }

    public function recalculateTotals(): void
    {
        $subtotal = 0;
        $discount = 0;
        $tax = 0;

        foreach ($this->items()->get() as $item) {
            $lineSubtotal = (int) round(((float) $item->quantity) * $item->unit_price);
            $lineDiscount = (int) $item->discount;
            $lineBase = max($lineSubtotal - $lineDiscount, 0);
            $lineTax = (int) round($lineBase * (((float) $item->tax_rate) / 100));

            $subtotal += $lineSubtotal;
            $discount += $lineDiscount;
            $tax += $lineTax;
        }

        $this->forceFill([
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => max($subtotal - $discount + $tax, 0),
        ])->save();
    }

    public function isLocked(): bool
    {
        return $this->status === self::STATUS_DELIVERED || $this->items()->exists();
    }

    public static function generateOrderNumber(int $id): string
    {
        return 'OS-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }
}
