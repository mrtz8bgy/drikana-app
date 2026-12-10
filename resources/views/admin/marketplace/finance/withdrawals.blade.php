@extends('layouts.app')
@section('title','درخواست‌های برداشت — DRIKANA')
@section('content')
@php($statusLabels=['pending'=>'در انتظار بررسی','approved'=>'تأییدشده؛ در انتظار پرداخت','paid'=>'پرداخت‌شده','rejected'=>'ردشده'])
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">تسویه همکاران</span><h1>درخواست‌های برداشت</h1><p>پرداخت به‌صورت دستی انجام می‌شود؛ پس از واریز بانکی، وضعیت را پرداخت‌شده کنید.</p></div>
    <a class="btn btn-line" href="{{ route('marketplace.finance.index') }}">بازگشت به امور مالی</a>
  </div>
  @if(session('success'))<div class="alert alert-ok">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-err">{{ $errors->first() }}</div>@endif
  <div class="table-card"><div class="table-responsive"><table>
    <thead><tr><th>همکار</th><th>مبلغ</th><th>اطلاعات واریز</th><th>یادداشت همکار</th><th>وضعیت</th><th>عملیات</th></tr></thead>
    <tbody>
    @forelse($withdrawals as $withdrawal)
      <tr>
        <td>{{ $withdrawal->vendor->name }} ({{ ['seller'=>'فروشنده','maker'=>'سازنده','repairer'=>'تعمیرکار'][$withdrawal->vendor->provider_type] ?? 'همکار' }})<br><small>{{ $withdrawal->vendor->user?->email }}</small></td>
        <td>{{ number_format((float) $withdrawal->amount) }} تومان</td>
        <td>{{ $withdrawal->account_holder }}<br><code>{{ $withdrawal->iban }}</code></td>
        <td>{{ $withdrawal->vendor_note ?: '—' }}@if($withdrawal->admin_note)<br><small>{{ $withdrawal->admin_note }}</small>@endif</td>
        <td>{{ $statusLabels[$withdrawal->status] ?? $withdrawal->status }}</td>
        <td>
          @if(in_array($withdrawal->status,['pending','approved'],true))
            <form method="POST" action="{{ route('marketplace.finance.withdrawals.update',$withdrawal) }}">
              @csrf @method('PATCH')
              <div class="field"><input name="admin_note" value="{{ old('admin_note') }}" placeholder="یادداشت ادمین"></div>
              @if($withdrawal->status==='pending')
                <button class="action-btn" name="action" value="approve">تأیید</button>
              @else
                <button class="action-btn" name="action" value="paid" onclick="return confirm('واریز بانکی انجام شده است؟')">ثبت پرداخت</button>
              @endif
              <button class="action-btn danger" name="action" value="reject" onclick="return confirm('درخواست رد و مبلغ به کیف پول بازگردانده شود؟')">رد درخواست</button>
            </form>
          @else
            {{ $withdrawal->processed_at?->format('Y/m/d H:i') ?? '—' }}
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="6"><div class="empty-state"><strong>درخواستی ثبت نشده است</strong></div></td></tr>
    @endforelse
    </tbody>
  </table></div></div>
  {{ $withdrawals->links() }}
</div>
@endsection
