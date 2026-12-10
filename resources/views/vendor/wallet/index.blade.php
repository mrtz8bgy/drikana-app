@extends('layouts.app')
@php($providerLabels=['seller'=>'فروشنده','maker'=>'سازنده','repairer'=>'تعمیرکار'])
@section('title','کیف پول — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">پنل {{ $providerLabels[$vendor->provider_type] ?? 'خدمات‌دهنده' }}</span><h1>کیف پول {{ $vendor->name }}</h1><p>موجودی پس از تأیید پرداخت و کسر کمیسیون سراسری ایجاد می‌شود.</p></div>
  </div>
  @if($errors->any())<div class="alert alert-err">{{ $errors->first() }}</div>@endif
  @if(session('success'))<div class="alert alert-ok">{{ session('success') }}</div>@endif
  <div class="grid"><div class="card"><strong>موجودی قابل برداشت</strong><div class="price">{{ number_format((float) ($wallet?->balance ?? 0)) }} تومان</div></div></div>

  @if($vendor->status==='active')
    <form class="admin-form-section" method="POST" action="{{ route('vendor.wallet.withdrawals.store') }}" style="margin-top:14px">
      @csrf
      <div class="section-title"><strong>ثبت درخواست برداشت</strong><span>مبلغ پس از ثبت درخواست رزرو و پس از تأیید ادمین به‌صورت دستی واریز می‌شود.</span></div>
      <div class="admin-form-grid">
        <div class="field"><label for="amount">مبلغ (تومان)</label><input id="amount" name="amount" type="number" min="1" step="0.01" value="{{ old('amount') }}" required></div>
        <div class="field"><label for="account_holder">نام صاحب حساب</label><input id="account_holder" name="account_holder" value="{{ old('account_holder') }}" required></div>
        <div class="field"><label for="iban">شماره شبا</label><input id="iban" name="iban" dir="ltr" placeholder="IR و ۲۴ رقم" value="{{ old('iban') }}" required></div>
        <div class="field field-wide"><label for="vendor_note">توضیحات (اختیاری)</label><textarea id="vendor_note" name="vendor_note" rows="3">{{ old('vendor_note') }}</textarea></div>
      </div>
      <div class="form-actions"><button class="btn btn-gold" type="submit" @disabled((float) ($wallet?->balance ?? 0)<=0)>ثبت درخواست برداشت</button></div>
    </form>
  @else
    <div class="admin-form-section" style="margin-top:14px"><strong>حساب فعال نیست؛ ثبت درخواست برداشت غیرفعال است.</strong></div>
  @endif

  <div class="admin-form-section" style="margin-top:14px">
    <div class="section-title"><strong>تراکنش‌های کیف پول</strong></div>
    <div class="table-responsive"><table>
      <thead><tr><th>تاریخ</th><th>شرح</th><th>مبلغ</th><th>موجودی پس از تراکنش</th></tr></thead>
      <tbody>
      @forelse($transactions as $transaction)
        <tr><td>{{ $transaction->created_at->format('Y/m/d H:i') }}</td><td>{{ $transaction->description }}</td><td>{{ number_format((float) $transaction->amount) }} تومان</td><td>{{ number_format((float) $transaction->balance_after) }} تومان</td></tr>
      @empty
        <tr><td colspan="4">هنوز تراکنشی ثبت نشده است.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @if($transactions instanceof \Illuminate\Contracts\Pagination\Paginator){{ $transactions->links() }}@endif
  </div>

  <div class="admin-form-section" style="margin-top:14px">
    <div class="section-title"><strong>درخواست‌های برداشت اخیر</strong></div>
    <div class="table-responsive"><table>
      <thead><tr><th>تاریخ</th><th>مبلغ</th><th>شماره شبا</th><th>وضعیت</th></tr></thead>
      <tbody>
      @forelse($withdrawals as $withdrawal)
        <tr><td>{{ $withdrawal->created_at->format('Y/m/d H:i') }}</td><td>{{ number_format((float) $withdrawal->amount) }} تومان</td><td dir="ltr">{{ $withdrawal->iban }}</td><td>{{ ['pending'=>'در انتظار بررسی','approved'=>'تأییدشده؛ در انتظار پرداخت','paid'=>'پرداخت‌شده','rejected'=>'ردشده'][$withdrawal->status] ?? $withdrawal->status }}</td></tr>
      @empty
        <tr><td colspan="4">درخواستی ثبت نشده است.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </div>
</div>
@endsection
