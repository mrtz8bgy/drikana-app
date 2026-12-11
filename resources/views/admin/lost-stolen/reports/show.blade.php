@extends('layouts.app')
@section('title', 'گزارش '.$incidentReport->report_number.' — DRIKANA')
@section('content')
<h1>گزارش #{{ $incidentReport->report_number }}</h1>
<div class="grid grid-4">
  <div class="card"><div class="art">🆔</div><strong>شماره گزارش</strong><div class="price" style="font-size:14px">{{ $incidentReport->report_number }}</div></div>
  <div class="card"><div class="art">💎</div><strong>شناسه کالا</strong><div class="price">{{ $incidentReport->originCertificate->origin_id }}</div></div>
  <div class="card"><div class="art">📊</div><strong>نوع حادثه</strong><div>{{ $incidentReport->incidentTypeLabel() }}</div></div>
  <div class="card"><div class="art">📋</div><strong>وضعیت</strong><div>{{ $incidentReport->statusLabel() }}</div></div>
  <div class="card"><div class="art">👤</div><strong>گزارش‌دهنده</strong><div>{{ $incidentReport->reporter?->name ?? 'کاربر حذف‌شده' }}</div></div>
  <div class="card"><div class="art">📅</div><strong>تاریخ حادثه</strong><div>{{ $incidentReport->incident_date?->format('Y/m/d') }}</div></div>
  <div class="card"><div class="art">📍</div><strong>محل</strong><div>{{ $incidentReport->city ?: 'شهر ثبت نشده' }}، {{ $incidentReport->province ?: 'استان ثبت نشده' }}</div></div>
  <div class="card"><div class="art">💰</div><strong>ارزش تقریبی</strong><div class="price">{{ $incidentReport->approximate_value !== null ? number_format($incidentReport->approximate_value).' تومان' : 'ثبت نشده' }}</div></div>
</div>
<h2>شرح حادثه</h2><p>{{ $incidentReport->incident_description ?: 'شرحی برای این حادثه ثبت نشده است.' }}</p>
@if($incidentReport->circumstances)
<h2>شرایط وقوع</h2><p>{{ $incidentReport->circumstances }}</p>
@endif
@if($incidentReport->last_seen_location)
<h2>آخرین محل مشاهده</h2><p>{{ $incidentReport->last_seen_location }}</p>
@endif
<h2>پیوست‌ها</h2>
<table>
<tr><th>نام فایل</th><th>نوع</th><th>حجم</th><th>بارگذاری‌کننده</th><th>وضعیت تایید</th><th>عملیات</th></tr>
@forelse($incidentReport->attachments as $a)
<tr>
<td>{{ $a->original_filename }}</td><td>{{ $a->attachment_type }}</td><td>{{ number_format($a->file_size/1024,2) }} کیلوبایت</td>
<td>{{ $a->uploader?->name ?? 'کاربر حذف‌شده' }}</td>
<td>{{ $a->verification_status }}</td>
<td>
@if(auth()->user()->hasPermission('lost-stolen.attachments.view') || $a->uploaded_by===auth()->id())
<a class="btn btn-line" href="{{ route('lost-stolen.reports.attachments.download',$a) }}" style="padding:4px 10px">دانلود</a>
@endif
@if(auth()->user()->hasPermission('lost-stolen.attachments.delete') || ($a->uploaded_by===auth()->id() && $a->verification_status!=='verified'))
<form method="POST" action="{{ route('lost-stolen.reports.attachments.destroy',$a) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-line" style="padding:4px 10px">حذف</button></form>
@endif
</td>
</tr>
@empty
<tr><td colspan="6" class="table-empty-state">برای این گزارش هنوز پیوستی بارگذاری نشده است.</td></tr>
@endforelse
</table>
@if(auth()->user()->hasPermission('lost-stolen.attachments.upload'))
<form method="POST" action="{{ route('lost-stolen.reports.attachments.upload',$incidentReport) }}" enctype="multipart/form-data">@csrf
<label>بارگذاری فایل جدید</label><input name="files[]" type="file" multiple accept=".pdf,.jpg,.jpeg,.png">
<label>نوع پیوست</label><select name="attachment_type">
  <option value="police_report">گزارش پلیس</option>
  <option value="complaint">شکایت</option>
  <option value="judicial_report">گزارش قضایی</option>
  <option value="product_photos">تصاویر کالا</option>
  <option value="incident_scene_photos">تصاویر محل حادثه</option>
  <option value="invoice">فاکتور</option>
  <option value="certificate_photo">تصویر شناسنامه</option>
  <option value="other">سایر</option>
</select>
<button class="btn btn-gold" style="margin-top:10px">بارگذاری</button>
</form>
@endif
<h2>تاریخچه تغییر وضعیت</h2>
<table>
<tr><th>از وضعیت</th><th>به وضعیت</th><th>تغییر دهنده</th><th>دلیل</th><th>تاریخ</th></tr>
@forelse($incidentReport->statusHistories as $h)
<tr>
<td>{{ $h->from_status ? $incidentReport->statusLabelFor($h->from_status) : '—' }}</td>
<td>{{ $incidentReport->statusLabelFor($h->to_status) }}</td>
<td>{{ $h->changer?->name ?? 'کاربر حذف‌شده' }}</td><td>{{ $h->reason ?? '—' }}</td><td>{{ $h->created_at?->format('Y/m/d H:i') }}</td>
</tr>
@empty
<tr><td colspan="5" class="table-empty-state">هنوز تغییری در وضعیت این گزارش ثبت نشده است.</td></tr>
@endforelse
</table>
@if($incidentReport->canBeMarkedFound())
  <section class="certificate-lookup-warning incident-found-action">
    <strong>در صورت پیدا شدن کالا، وضعیت را به‌روز کنید.</strong>
    <p>با این کار هشدار عمومی استعلام شناسنامه برداشته می‌شود و گزارش در سوابق باقی می‌ماند.</p>
    <form method="POST" action="{{ route('lost-stolen.reports.found',$incidentReport) }}">@csrf
      <label for="found-reason">یادداشت مدیریت (اختیاری)</label>
      <textarea id="found-reason" name="reason" rows="2" maxlength="1000"></textarea>
      <button class="btn btn-gold" type="submit">تغییر وضعیت به «پیدا شده»</button>
    </form>
  </section>
@endif
@if(auth()->user()->hasPermission('lost-stolen.review') || auth()->user()->hasPermission('lost-stolen.approve') || auth()->user()->hasPermission('lost-stolen.reject'))
<h2>بررسی و تأیید گزارش</h2>
<form method="POST" action="{{ route('lost-stolen.reports.review',$incidentReport) }}">@csrf
<label>نتیجه بررسی</label><select name="result" required>
  <option value="approved">تأیید داخلی</option>
  <option value="rejected">رد گزارش</option>
  <option value="needs_documents">نیازمند تکمیل مدارک</option>
</select>
<label>نظرات بررسی</label><textarea name="comments" rows="2"></textarea>
<button class="btn btn-gold" style="margin-top:12px">ثبت نتیجه بررسی</button>
</form>
@endif
<a class="btn btn-line" href="{{ route('lost-stolen.reports.index') }}">بازگشت به لیست ←</a>
@endsection
