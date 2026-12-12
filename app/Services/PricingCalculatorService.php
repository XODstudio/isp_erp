<?php

namespace App\Services;

use App\Models\Service;
use App\Models\Voucher;

class PricingCalculatorService
{
    public function calculate(
        Service $service,
        int $rawQty,
        float $propertyMultiplier = 1.0,
        ?string $voucherCode = null
    ): array {
        $billableQty = max($rawQty, $service->min_qty);
        $effectiveRate = $service->unit === 'm²'
            ? (int) round($service->rate * $propertyMultiplier)
            : $service->rate;

        $subtotal = $billableQty * $effectiveRate;
        $discount = 0;
        $appliedVoucher = null;

        if ($voucherCode) {
            $voucher = Voucher::where('code', strtoupper(trim($voucherCode)))
                ->where('is_active', true)
                ->where('quota', '>', 0)
                ->first();

            if ($voucher) {
                $appliedVoucher = $voucher->code;
                $discount = $voucher->type === 'percent'
                    ? (int) round($subtotal * ($voucher->value / 100))
                    : min($voucher->value, $subtotal);
            }
        }

        return [
            'raw_qty' => $rawQty,
            'billable_qty' => $billableQty,
            'is_min_applied' => $rawQty < $service->min_qty,
            'effective_rate' => $effectiveRate,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'voucher_code' => $appliedVoucher,
            'total' => max(0, $subtotal - $discount),
        ];
    }
}
