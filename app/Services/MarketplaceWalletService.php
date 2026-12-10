<?php

namespace App\Services;

use App\Models\MarketplaceCommission;
use App\Models\Order;
use App\Models\ProductionOrder;
use App\Models\RepairOrder;
use App\Models\Setting;
use App\Models\Vendor;
use App\Models\VendorWallet;
use App\Models\VendorWithdrawal;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MarketplaceWalletService
{
    public function settlePaidOrder(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            if ($lockedOrder->payment_status !== 'paid') {
                return;
            }

            $lockedOrder->load('items.variant.product.store.vendor');
            $grossByVendor = [];

            foreach ($lockedOrder->items as $item) {
                $vendor = $item->variant?->product?->store?->vendor;
                if (!$vendor) {
                    continue;
                }

                $grossByVendor[$vendor->id] = ($grossByVendor[$vendor->id] ?? 0)
                    + $this->toCents($item->unit_price) * (int) $item->quantity;
            }

            $rate = (string) Setting::getValue('marketplace_commission_percent', '5');
            $rateBasisPoints = (int) round((float) $rate * 100);

            foreach ($grossByVendor as $vendorId => $baseCents) {
                if (MarketplaceCommission::where('order_id', $lockedOrder->id)
                    ->where('vendor_id', $vendorId)->exists()) {
                    continue;
                }

                Vendor::query()->lockForUpdate()->findOrFail($vendorId);
                $commissionCents = $this->percentageOf($baseCents, $rateBasisPoints);
                $sellerEarningCents = $baseCents - $commissionCents;
                $wallet = VendorWallet::firstOrCreate(
                    ['vendor_id' => $vendorId],
                    ['balance' => '0.00']
                );
                $wallet = VendorWallet::query()->lockForUpdate()->findOrFail($wallet->id);

                MarketplaceCommission::create([
                    'vendor_id' => $vendorId,
                    'order_id' => $lockedOrder->id,
                    'commission_percent' => $rate,
                    'base_amount' => $this->fromCents($baseCents),
                    'commission_amount' => $this->fromCents($commissionCents),
                ]);

                if ($sellerEarningCents > 0) {
                    $wallet->balance = $this->fromCents($this->toCents($wallet->balance) + $sellerEarningCents);
                    $wallet->save();
                    $wallet->transactions()->create([
                        'vendor_id' => $vendorId,
                        'order_id' => $lockedOrder->id,
                        'type' => 'sale_credit',
                        'amount' => $this->fromCents($sellerEarningCents),
                        'balance_after' => $wallet->balance,
                        'description' => 'درآمد سفارش شماره '.$lockedOrder->id.' پس از کسر کمیسیون '.$rate.'٪',
                    ]);
                }
            }
        });
    }

    public function settleProductionOrder(ProductionOrder $order): void
    {
        $this->settleServiceOrder(
            $order,
            'maker',
            'production_order_id',
            'production_credit',
            fn (ProductionOrder $lockedOrder): int => $this->toCents($lockedOrder->final_cost),
            fn (ProductionOrder $lockedOrder): string => 'درآمد سفارش ساخت '.$lockedOrder->order_number
        );
    }

    public function settleRepairOrder(RepairOrder $order): void
    {
        $this->settleServiceOrder(
            $order,
            'repairer',
            'repair_order_id',
            'repair_credit',
            fn (RepairOrder $lockedOrder): int => $this->toCents($lockedOrder->assessment_fee)
                + $this->toCents($lockedOrder->repair_cost),
            fn (RepairOrder $lockedOrder): string => 'درآمد سفارش تعمیر '.$lockedOrder->repair_number
        );
    }

    private function settleServiceOrder(
        ProductionOrder|RepairOrder $order,
        string $providerType,
        string $commissionReference,
        string $transactionType,
        callable $amount,
        callable $description
    ): void {
        DB::transaction(function () use (
            $order,
            $providerType,
            $commissionReference,
            $transactionType,
            $amount,
            $description
        ): void {
            $model = $order::class;
            $lockedOrder = $model::query()->lockForUpdate()->findOrFail($order->id);
            if ($lockedOrder->status !== 'delivered' || $lockedOrder->payment_status !== 'paid') {
                return;
            }
            if (!$lockedOrder->assigned_user_id) {
                throw ValidationException::withMessages([
                    'assigned_user_id' => 'برای تسویه، مسئول سفارش باید تعیین شده باشد.',
                ]);
            }

            $provider = Vendor::where('user_id', $lockedOrder->assigned_user_id)
                ->where('provider_type', $providerType)
                ->lockForUpdate()
                ->first();
            if (!$provider || $provider->status !== 'active') {
                throw ValidationException::withMessages([
                    'assigned_user_id' => 'مسئول سفارش باید حساب فعال و نقش متناسب با این خدمت داشته باشد.',
                ]);
            }

            $baseCents = $amount($lockedOrder);
            if ($baseCents <= 0) {
                $costField = $providerType === 'maker' ? 'final_cost' : 'repair_cost';
                throw ValidationException::withMessages([
                    $costField => 'برای تسویه باید هزینهٔ نهایی بزرگ‌تر از صفر ثبت شود.',
                ]);
            }
            if (MarketplaceCommission::where($commissionReference, $lockedOrder->id)
                ->where('vendor_id', $provider->id)->exists()) {
                return;
            }

            $this->creditProvider($provider->id, $baseCents, [
                $commissionReference => $lockedOrder->id,
            ], $transactionType, $description($lockedOrder));
        });
    }

    private function creditProvider(
        int $vendorId,
        int $baseCents,
        array $references,
        string $transactionType,
        string $description
    ): void {
        $rate = (string) Setting::getValue('marketplace_commission_percent', '5');
        $commissionCents = $this->percentageOf($baseCents, (int) round((float) $rate * 100));
        $sellerEarningCents = $baseCents - $commissionCents;
        $wallet = VendorWallet::firstOrCreate(['vendor_id' => $vendorId], ['balance' => '0.00']);
        $wallet = VendorWallet::query()->lockForUpdate()->findOrFail($wallet->id);

        MarketplaceCommission::create(array_merge([
            'vendor_id' => $vendorId,
            'commission_percent' => $rate,
            'base_amount' => $this->fromCents($baseCents),
            'commission_amount' => $this->fromCents($commissionCents),
        ], $references));

        if ($sellerEarningCents <= 0) {
            return;
        }

        $wallet->balance = $this->fromCents($this->toCents($wallet->balance) + $sellerEarningCents);
        $wallet->save();
        $wallet->transactions()->create(array_merge([
            'vendor_id' => $vendorId,
            'type' => $transactionType,
            'amount' => $this->fromCents($sellerEarningCents),
            'balance_after' => $wallet->balance,
            'description' => $description.' پس از کسر کمیسیون '.$rate.'٪',
        ], $references));
    }

    public function reversePaidOrder(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $commissions = MarketplaceCommission::where('order_id', $lockedOrder->id)
                ->where('status', 'earned')
                ->orderBy('vendor_id')
                ->lockForUpdate()
                ->get();
            $this->reverseCommissions(
                $commissions,
                'order_id',
                $lockedOrder->id,
                'sale_reversal',
                'سفارش شماره '.$lockedOrder->id
            );
        });
    }

    public function reverseProductionOrder(ProductionOrder $order): void
    {
        $this->reverseServiceOrder($order, 'production_order_id', 'production_reversal', 'سفارش ساخت '.$order->order_number);
    }

    public function reverseRepairOrder(RepairOrder $order): void
    {
        $this->reverseServiceOrder($order, 'repair_order_id', 'repair_reversal', 'سفارش تعمیر '.$order->repair_number);
    }

    private function reverseServiceOrder(
        ProductionOrder|RepairOrder $order,
        string $commissionReference,
        string $transactionType,
        string $referenceLabel
    ): void {
        DB::transaction(function () use ($order, $commissionReference, $transactionType, $referenceLabel): void {
            $model = $order::class;
            $lockedOrder = $model::query()->lockForUpdate()->findOrFail($order->id);
            $commissions = MarketplaceCommission::where($commissionReference, $lockedOrder->id)
                ->where('status', 'earned')
                ->orderBy('vendor_id')
                ->lockForUpdate()
                ->get();

            $this->reverseCommissions(
                $commissions,
                $commissionReference,
                $lockedOrder->id,
                $transactionType,
                $referenceLabel
            );
        });
    }

    private function reverseCommissions(
        Collection $commissions,
        string $referenceColumn,
        int $referenceId,
        string $transactionType,
        string $referenceLabel
    ): void {
        foreach ($commissions as $commission) {
            Vendor::query()->lockForUpdate()->findOrFail($commission->vendor_id);
            $wallet = VendorWallet::where('vendor_id', $commission->vendor_id)
                ->lockForUpdate()
                ->firstOrFail();

            $sellerEarningCents = $this->toCents($commission->base_amount)
                - $this->toCents($commission->commission_amount);
            $projectedBalance = $this->toCents($wallet->balance) - $sellerEarningCents;
            $openWithdrawals = VendorWithdrawal::where('vendor_id', $commission->vendor_id)
                ->whereIn('status', ['pending', 'approved'])
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            foreach ($openWithdrawals as $withdrawal) {
                if ($projectedBalance >= 0) {
                    break;
                }

                $withdrawalCents = $this->toCents($withdrawal->amount);
                $wallet->balance = $this->fromCents($this->toCents($wallet->balance) + $withdrawalCents);
                $wallet->save();
                $projectedBalance += $withdrawalCents;
                $withdrawal->update([
                    'status' => 'rejected',
                    'admin_note' => trim(($withdrawal->admin_note ? $withdrawal->admin_note."\n" : '')
                        .'لغو خودکار به‌دلیل استرداد '.$referenceLabel),
                    'processed_by' => null,
                    'processed_at' => now(),
                ]);
                $withdrawal->transactions()->create([
                    'vendor_id' => $commission->vendor_id,
                    'vendor_wallet_id' => $wallet->id,
                    'type' => 'withdrawal_release',
                    'amount' => $withdrawal->amount,
                    'balance_after' => $wallet->balance,
                    'description' => 'آزادسازی موجودی به‌دلیل استرداد '.$referenceLabel,
                ]);
            }

            if ($sellerEarningCents > 0) {
                $wallet->balance = $this->fromCents($this->toCents($wallet->balance) - $sellerEarningCents);
                $wallet->save();
                $wallet->transactions()->create([
                    'vendor_id' => $commission->vendor_id,
                    $referenceColumn => $referenceId,
                    'type' => $transactionType,
                    'amount' => $this->fromCents(-$sellerEarningCents),
                    'balance_after' => $wallet->balance,
                    'description' => 'برگشت درآمد '.$referenceLabel.' مستردشده',
                ]);
            }

            $commission->update(['status' => 'reversed', 'reversed_at' => now()]);
        }
    }

    public function requestWithdrawal(int $userId, array $data): void
    {
        DB::transaction(function () use ($userId, $data): void {
            $vendor = Vendor::where('user_id', $userId)->lockForUpdate()->firstOrFail();
            if ($vendor->status !== 'active') {
                throw ValidationException::withMessages(['amount' => 'حساب همکار غیرفعال امکان ثبت درخواست برداشت ندارد.']);
            }

            $wallet = VendorWallet::firstOrCreate(
                ['vendor_id' => $vendor->id],
                ['balance' => '0.00']
            );
            $wallet = VendorWallet::query()->lockForUpdate()->findOrFail($wallet->id);
            $amountCents = $this->toCents($data['amount']);
            $balanceCents = $this->toCents($wallet->balance);
            if ($amountCents <= 0 || $amountCents > $balanceCents) {
                throw ValidationException::withMessages(['amount' => 'مبلغ درخواست از موجودی قابل برداشت بیشتر است.']);
            }

            $amount = $this->fromCents($amountCents);
            $withdrawal = $wallet->withdrawals()->create([
                'vendor_id' => $vendor->id,
                'amount' => $amount,
                'status' => 'pending',
                'account_holder' => $data['account_holder'],
                'iban' => $data['iban'],
                'vendor_note' => $data['vendor_note'] ?? null,
            ]);
            $wallet->balance = $this->fromCents($balanceCents - $amountCents);
            $wallet->save();
            $withdrawal->transactions()->create([
                'vendor_id' => $vendor->id,
                'vendor_wallet_id' => $wallet->id,
                'type' => 'withdrawal_hold',
                'amount' => $this->fromCents(-$amountCents),
                'balance_after' => $wallet->balance,
                'description' => 'رزرو موجودی برای درخواست برداشت',
            ]);
        });
    }

    public function updateWithdrawal(
        VendorWithdrawal $vendorWithdrawal,
        string $action,
        ?string $adminNote,
        int $adminId
    ): void {
        DB::transaction(function () use ($vendorWithdrawal, $action, $adminNote, $adminId): void {
            $reference = VendorWithdrawal::findOrFail($vendorWithdrawal->id);
            $wallet = VendorWallet::query()->lockForUpdate()->findOrFail($reference->vendor_wallet_id);
            $withdrawal = VendorWithdrawal::query()->lockForUpdate()->findOrFail($vendorWithdrawal->id);

            if ($action === 'approve') {
                if ($withdrawal->status !== 'pending') {
                    throw ValidationException::withMessages(['action' => 'فقط درخواست‌های در انتظار قابل تأیید هستند.']);
                }

                $withdrawal->update([
                    'status' => 'approved',
                    'admin_note' => $adminNote ?? $withdrawal->admin_note,
                    'processed_by' => $adminId,
                    'processed_at' => now(),
                ]);
                return;
            }

            if ($action === 'paid') {
                if ($withdrawal->status !== 'approved') {
                    throw ValidationException::withMessages(['action' => 'ابتدا درخواست را تأیید کنید.']);
                }

                $withdrawal->update([
                    'status' => 'paid',
                    'admin_note' => $adminNote ?? $withdrawal->admin_note,
                    'processed_by' => $adminId,
                    'processed_at' => now(),
                ]);
                return;
            }

            if (!in_array($withdrawal->status, ['pending', 'approved'], true)) {
                throw ValidationException::withMessages(['action' => 'این درخواست قبلاً نهایی شده است.']);
            }

            $wallet->balance = $this->fromCents(
                $this->toCents($wallet->balance) + $this->toCents($withdrawal->amount)
            );
            $wallet->save();
            $withdrawal->update([
                'status' => 'rejected',
                'admin_note' => $adminNote ?? $withdrawal->admin_note,
                'processed_by' => $adminId,
                'processed_at' => now(),
            ]);
            $withdrawal->transactions()->create([
                'vendor_id' => $withdrawal->vendor_id,
                'vendor_wallet_id' => $wallet->id,
                'type' => 'withdrawal_release',
                'amount' => $withdrawal->amount,
                'balance_after' => $wallet->balance,
                'description' => 'آزادسازی موجودی درخواست ردشده',
            ]);
        });
    }

    private function percentageOf(int $amountCents, int $rateBasisPoints): int
    {
        return intdiv($amountCents, 10000) * $rateBasisPoints
            + intdiv(($amountCents % 10000) * $rateBasisPoints + 5000, 10000);
    }

    private function toCents($amount): int
    {
        $value = trim((string) $amount);
        $negative = str_starts_with($value, '-');
        $parts = explode('.', ltrim($value, '+-'), 2);
        $whole = (int) ($parts[0] ?? 0);
        $fraction = str_pad(substr($parts[1] ?? '', 0, 2), 2, '0');
        $cents = $whole * 100 + (int) $fraction;

        return $negative ? -$cents : $cents;
    }

    private function fromCents(int $amount): string
    {
        $sign = $amount < 0 ? '-' : '';
        $absolute = abs($amount);

        return $sign.intdiv($absolute, 100).'.'.str_pad((string) ($absolute % 100), 2, '0', STR_PAD_LEFT);
    }
}
