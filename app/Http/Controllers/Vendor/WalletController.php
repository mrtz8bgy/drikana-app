<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Services\MarketplaceWalletService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $vendor = Vendor::where('user_id', auth()->id())->firstOrFail();
        $wallet = $vendor->wallet;
        $transactions = $wallet
            ? $wallet->transactions()->latest()->paginate(20)
            : collect();
        $withdrawals = $vendor->withdrawals()->latest()->limit(10)->get();

        return view('vendor.wallet.index', compact('vendor', 'wallet', 'transactions', 'withdrawals'));
    }

    public function requestWithdrawal(Request $request, MarketplaceWalletService $walletService)
    {
        $request->merge([
            'iban' => strtoupper(preg_replace('/[\s-]+/', '', (string) $request->input('iban'))),
        ]);
        $data = $request->validate([
            'amount' => 'required|numeric|min:1|max:999999999999999.99',
            'account_holder' => 'required|string|max:255',
            'iban' => ['required', 'string', 'max:34', 'regex:/^(IR)?[0-9]{24}$/'],
            'vendor_note' => 'nullable|string|max:1000',
        ]);

        $walletService->requestWithdrawal((int) auth()->id(), $data);

        return back()->with('success', 'درخواست برداشت ثبت شد و پس از بررسی ادمین پرداخت می‌شود.');
    }
}
