<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceCommission;
use App\Models\Setting;
use App\Models\Vendor;
use App\Models\VendorWallet;
use App\Models\VendorWithdrawal;
use App\Services\AuditService;
use App\Services\MarketplaceWalletService;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index()
    {
        return view('admin.marketplace.finance.index', [
            'commissionPercent' => Setting::getValue('marketplace_commission_percent', '5'),
            'totalCommission' => MarketplaceCommission::where('status', 'earned')->sum('commission_amount'),
            'totalWalletBalance' => VendorWallet::sum('balance'),
            'pendingWithdrawals' => VendorWithdrawal::where('status', 'pending')->count(),
            'vendors' => Vendor::with(['user', 'wallet'])->orderBy('name')->paginate(15),
            'recentWithdrawals' => VendorWithdrawal::with('vendor')
                ->whereIn('status', ['pending', 'approved'])
                ->latest()->limit(8)->get(),
            'recentCommissions' => MarketplaceCommission::with(['vendor', 'order', 'productionOrder', 'repairOrder'])
                ->latest()->limit(8)->get(),
        ]);
    }

    public function updateCommission(Request $request)
    {
        $data = $request->validate([
            'commission_percent' => 'required|numeric|decimal:0,2|min:0|max:100',
        ]);

        Setting::setValue(
            'marketplace_commission_percent',
            number_format((float) $data['commission_percent'], 2, '.', ''),
            'marketplace'
        );
        AuditService::log('marketplace.commission.update', 'marketplace_commissions');

        return back()->with('success', 'درصد کمیسیون سراسری ذخیره شد؛ این نرخ برای سفارش‌های جدید اعمال می‌شود.');
    }

    public function withdrawals()
    {
        $withdrawals = VendorWithdrawal::with(['vendor', 'processedBy'])
            ->latest()->paginate(20);

        return view('admin.marketplace.finance.withdrawals', compact('withdrawals'));
    }

    public function updateWithdrawal(
        Request $request,
        VendorWithdrawal $vendorWithdrawal,
        MarketplaceWalletService $walletService
    )
    {
        $data = $request->validate([
            'action' => 'required|in:approve,reject,paid',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $walletService->updateWithdrawal(
            $vendorWithdrawal,
            $data['action'],
            $data['admin_note'] ?? null,
            (int) auth()->id()
        );

        AuditService::log('marketplace.withdrawal.'.($data['action'] === 'paid' ? 'paid' : $data['action']), 'vendor_withdrawals');

        return back()->with('success', 'وضعیت درخواست برداشت به‌روزرسانی شد.');
    }
}
