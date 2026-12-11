@extends('layouts.app')
@section('title','گزارش‌های من — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">پیگیری گزارش‌ها</span><h1>گزارش‌های مفقودی و مسروقه من</h1><p>گزارش‌های پیدا‌شده از فهرست موارد فعال جدا می‌شوند و در سوابق قابل مشاهده‌اند.</p></div>
    <a class="btn btn-gold" href="{{ route('customer.lost-stolen.reports.create') }}">ثبت گزارش جدید</a>
  </div>
  <form method="GET" class="search-inline" aria-label="فیلتر گزارش‌ها">
    <label for="report-filter">نمایش</label>
    <select id="report-filter" name="filter">
      <option value="active" @selected($filter==='active')>موارد فعال</option>
      <option value="found" @selected($filter==='found')>پیدا شده</option>
      <option value="all" @selected($filter==='all')>همه سوابق</option>
    </select>
    <button class="btn btn-line" type="submit">اعمال فیلتر</button>
  </form>
  <div class="table-card table-responsive">
    <table>
      <thead><tr><th>شماره گزارش</th><th>شناسه کالا</th><th>نوع حادثه</th><th>وضعیت</th><th>تاریخ ثبت</th><th>عملیات</th></tr></thead>
      <tbody>
        @forelse($reports as $r)
          <tr>
            <td><strong>{{ $r->report_number }}</strong></td>
            <td>{{ $r->originCertificate?->origin_id ?? 'شناسنامه در دسترس نیست' }}</td>
            <td>{{ $r->incidentTypeLabel() }}</td>
            <td><span class="status-chip {{ $r->status==='found' ? 'success' : 'neutral' }}">{{ $r->statusLabel() }}</span></td>
            <td>{{ $r->created_at?->format('Y/m/d H:i') ?? '—' }}</td>
            <td class="table-actions">
              <a class="action-btn" href="{{ route('customer.lost-stolen.reports.show',$r) }}">جزئیات</a>
              @if($r->canBeMarkedFound())
                <form method="POST" action="{{ route('customer.lost-stolen.reports.found',$r) }}">@csrf<button class="action-btn" type="submit">اعلام پیدا شدن</button></form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="table-empty-state">
            @if($filter==='found')
              هنوز گزارشی با وضعیت «پیدا شده» ثبت نشده است.
            @elseif($filter==='active')
              گزارش فعالی ندارید. برای ثبت مورد جدید از دکمهٔ «ثبت گزارش جدید» استفاده کنید.
            @else
              هنوز گزارشی برای این حساب ثبت نشده است.
            @endif
          </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $reports->links() }}
  <a class="btn btn-line" href="{{ route('customer.dashboard') }}">بازگشت به داشبورد</a>
</div>
@endsection
