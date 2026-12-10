@extends('layouts.app')
@section('title','کیف پول و کمیسیون — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">مدیریت مالی مارکت‌پلیس</span><h1>کیف پول و کمیسیون</h1><p>درآمد فروشندگان، سازندگان و تعمیرکاران، کمیسیون پلتفرم و درخواست‌های تسویه</p></div>
    <a class="btn btn-line" href="{{ route('marketplace.finance.withdrawals') }}">همهٔ درخواست‌های برداشت</a>
  </div>
  @if(session('success'))<div class="alert alert-ok">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-err">{{ $errors->first() }}</div>@endif
  <div class="grid grid-3">
    <div class="card"><strong>کمیسیون قطعی پلتفرم</strong><div class="price">{{ number_format((float) $totalCommission) }} تومان</div></div>
    <div class="card"><strong>موجودی کیف پول همکاران</strong><div class="price">{{ number_format((float) $totalWalletBalance) }} تومان</div></div>
    <div class="card"><strong>درخواست‌های در انتظار</strong><div class="price">{{ number_format($pendingWithdrawals) }}</div></div>
  </div>

  <form class="admin-form-section" method="POST" action="{{ route('marketplace.finance.commission.update') }}" style="margin-top:14px">
    @csrf @method('PUT')
    <div class="section-title"><strong>تنظیم کمیسیون سراسری</strong><span>برای سفارش‌های جدید اعمال می‌شود؛ سفارش‌های قبلی نرخ ثبت‌شدهٔ خود را حفظ می‌کنند.</span></div>
    <div class="admin-form-grid">
      <div class="field"><label for="commission_percent">درصد کمیسیون</label><input id="commission_percent" name="commission_percent" type="number" min="0" max="100" step="0.01" value="{{ old('commission_percent',$commissionPercent) }}" required></div>
    </div>
    <div class="form-actions"><button class="btn btn-gold" type="submit">ذخیره نرخ کمیسیون</button></div>
  </form>

  <div class="admin-form-section" style="margin-top:14px">
    <div class="section-title"><strong>موجودی همکاران</strong><span>درآمد قابل برداشت پس از کسر کمیسیون</span></div>
    <div class="table-responsive"><table>
      <thead><tr><th>همکار</th><th>نوع فعالیت</th><th>حساب کاربری</th><th>وضعیت</th><th>موجودی کیف پول</th></tr></thead>
      <tbody>
      @forelse($vendors as $vendor)
        <tr><td>{{ $vendor->name }}</td><td>{{ ['seller'=>'فروشنده','maker'=>'سازنده','repairer'=>'تعمیرکار'][$vendor->provider_type] ?? $vendor->provider_type }}</td><td>{{ $vendor->user?->email ?? 'بدون حساب ورود' }}</td><td>{{ $vendor->status }}</td><td>{{ number_format((float) ($vendor->wallet?->balance ?? 0)) }} تومان</td></tr>
      @empty
        <tr><td colspan="5">همکاری ثبت نشده است.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    {{ $vendors->links() }}
  </div>

  <div class="admin-form-section" style="margin-top:14px">
    <div class="section-title"><strong>برداشت‌های نیازمند اقدام</strong><a href="{{ route('marketplace.finance.withdrawals') }}">مشاهدهٔ همه</a></div>
    <div class="table-responsive"><table>
      <thead><tr><th>همکار</th><th>مبلغ</th><th>وضعیت</th><th>ثبت</th><th></th></tr></thead>
      <tbody>
      @forelse($recentWithdrawals as $withdrawal)
        <tr><td>{{ $withdrawal->vendor->name }} ({{ ['seller'=>'فروشنده','maker'=>'سازنده','repairer'=>'تعمیرکار'][$withdrawal->vendor->provider_type] ?? 'همکار' }})</td><td>{{ number_format((float) $withdrawal->amount) }} تومان</td><td>{{ $withdrawal->status==='pending'?'در انتظار بررسی':'تأییدشده' }}</td><td>{{ $withdrawal->created_at->format('Y/m/d H:i') }}</td><td><a class="action-btn" href="{{ route('marketplace.finance.withdrawals') }}">بررسی</a></td></tr>
      @empty
        <tr><td colspan="5">درخواست برداشت فعالی وجود ندارد.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </div>

  <div class="admin-form-section" style="margin-top:14px">
    <div class="section-title"><strong>کمیسیون‌های اخیر</strong><span>کمیسیون سفارش‌های مستردشده در جمع درآمد لحاظ نمی‌شود.</span></div>
    <div class="table-responsive"><table>
      <thead><tr><th>سفارش</th><th>فروشنده</th><th>مبنای محاسبه</th><th>نرخ</th><th>کمیسیون</th><th>وضعیت</th></tr></thead>
      <tbody>
      @forelse($recentCommissions as $commission)
        <tr><td>{{ $commission->order ? '#'.$commission->order_id : ($commission->productionOrder?->order_number ?? $commission->repairOrder?->repair_number ?? '—') }}</td><td>{{ $commission->vendor->name }}</td><td>{{ number_format((float) $commission->base_amount) }} تومان</td><td>{{ $commission->commission_percent }}٪</td><td>{{ number_format((float) $commission->commission_amount) }} تومان</td><td>{{ $commission->status==='earned'?'قطعی':'برگشت‌خورده' }}</td></tr>
      @empty
        <tr><td colspan="6">هنوز کمیسیونی ثبت نشده است.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </div>
</div>
@endsection
