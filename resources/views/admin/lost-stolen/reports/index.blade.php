@extends('layouts.app')
@section('title','پرونده‌های مفقودی و مسروقه — DRIKANA')
@section('content')
<h1>پرونده‌های ثبت‌شده</h1>
<form method="GET" style="margin-bottom:20px">
  <label>جستجو (شماره گزارش / شناسانه / وضعیت)</label>
  <input name="search" value="{{ request('search') }}" placeholder="جستجو…" style="width:260px;padding:8px;border-radius:8px;border:1px solid var(--line);background:var(--surface);color:var(--ink)">
  <label for="report-filter">فهرست</label>
  <select id="report-filter" name="filter" style="padding:8px;border-radius:8px;border:1px solid var(--line);background:var(--surface);color:var(--ink)">
    <option value="active" @selected($filter==='active')>موارد فعال</option>
    <option value="found" @selected($filter==='found')>پیدا شده</option>
    <option value="all" @selected($filter==='all')>همه سوابق</option>
  </select>
  <label>وضعیت</label>
  <select name="status" style="padding:8px;border-radius:8px;border:1px solid var(--line);background:var(--surface);color:var(--ink)">
    <option value="">همه وضعیت‌ها</option>
    <option value="draft" {{ request('status')=='draft'?'selected':'' }}>پیش‌نویس</option>
    <option value="initial_registered" {{ request('status')=='initial_registered'?'selected':'' }}>ثبت اولیه</option>
    <option value="pending_review" {{ request('status')=='pending_review'?'selected':'' }}>در انتظار بررسی</option>
    <option value="needs_documents" {{ request('status')=='needs_documents'?'selected':'' }}>نیازمند تکمیل مدارک</option>
    <option value="internal_approved" {{ request('status')=='internal_approved'?'selected':'' }}>تأیید داخلی</option>
    <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>رد شده</option>
    <option value="reported_to_authorities" {{ request('status')=='reported_to_authorities'?'selected':'' }}>ارجاع به مراجع</option>
    <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>در حال پیگیری</option>
    <option value="found" {{ request('status')=='found'?'selected':'' }}>پیدا شده</option>
    <option value="delivered_to_verified_owner" {{ request('status')=='delivered_to_verified_owner'?'selected':'' }}>تحویل به مالک احراز‌شده</option>
    <option value="closed" {{ request('status')=='closed'?'selected':'' }}>مختومه</option>
  </select>
  <label>نوع حادثه</label>
  <select name="incident_type" style="padding:8px;border-radius:8px;border:1px solid var(--line);background:var(--surface);color:var(--ink)">
    <option value="">همه نوع‌ها</option>
    <option value="lost" {{ request('incident_type')=='lost'?'selected':'' }}>مفقودی</option>
    <option value="stolen" {{ request('incident_type')=='stolen'?'selected':'' }}>سرقت</option>
  </select>
  <button class="btn btn-gold" style="margin-top:8px">جستجو</button>
</form>
<table>
<tr><th>شماره گزارش</th><th>شماره شناسانه</th><th>نوع حادثه</th><th>وضعیت</th><th>گزارش‌دهنده</th><th>تاریخ حادثه</th><th>عملیات</th></tr>
@forelse($reports as $r)
<tr>
<td><strong>{{ $r->report_number }}</strong></td>
<td>@if($r->originCertificate)<a href="{{ route('origin.certificates.show',$r->originCertificate->id) }}">{{ $r->originCertificate->origin_id }}</a>@else شناسنامه در دسترس نیست @endif</td>
<td>{{ $r->incidentTypeLabel() }}</td>
<td><span class="status-chip {{ $r->status==='found' ? 'success' : 'neutral' }}">{{ $r->statusLabel() }}</span></td>
<td>{{ $r->reporter?->name ?? 'کاربر حذف‌شده' }}</td>
<td>{{ $r->incident_date?->format('Y/m/d') }}</td>
<td><div class="table-actions">
  <a class="btn btn-line" href="{{ route('lost-stolen.reports.show',$r) }}" style="padding:4px 10px">مشاهده</a>
  @if($r->canBeMarkedFound())
    <form method="POST" action="{{ route('lost-stolen.reports.found',$r) }}">@csrf<button class="btn btn-line" type="submit" style="padding:4px 10px">ثبت پیدا شدن</button></form>
  @endif
</div></td>
</tr>
@empty
<tr><td colspan="7" class="table-empty-state">
  @if($filter==='active' && !request()->filled('status') && !request()->filled('search') && !request()->filled('incident_type'))
    مورد فعال مفقودی یا سرقتی ثبت نشده است.
  @elseif($filter==='found' && !request()->filled('status') && !request()->filled('search') && !request()->filled('incident_type'))
    گزارشی با وضعیت «پیدا شده» وجود ندارد.
  @else
    گزارشی با این فیلترها پیدا نشد. فیلترها را تغییر دهید یا گزارش جدید ثبت کنید.
  @endif
</td></tr>
@endforelse
</table>{{ $reports->links() }}
<a class="btn btn-gold" href="{{ route('lost-stolen.reports.create') }}">+ ثبت گزارش جدید</a>
@endsection
