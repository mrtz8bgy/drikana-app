@extends('layouts.app')
@section('title','ثبت گزارش مفقودی یا سرقت — DRIKANA')
@section('content')
<h1>ثبت گزارش حادثه</h1>
@if($certs->isEmpty())
  <div class="certificate-lookup-not-found" role="status">شناسنامه‌ای برای انتخاب وجود ندارد. ابتدا از بخش «شناسنامه‌ها» یک شناسانه صادر کنید.</div>
  <a class="btn btn-line" href="{{ route('origin.certificates.create') }}">صدور شناسنامه</a>
@endif
<form method="POST" action="{{ route('lost-stolen.reports.store') }}">@csrf
<label>انتخاب کالا (بر اساس شناسانه)</label>
<select name="origin_certificate_id" required onchange="loadCertificateInfo(this)" @disabled($certs->isEmpty())>
  <option value="">انتخاب کالا از فهرست شناسانه‌ها</option>
  @forelse($certs as $c)
    <option value="{{ $c->id }}" data-origin="{{ $c->origin_id }}" data-title="{{ $c->product?->title ?? '—' }}" data-karat="{{ $c->karat ?? '—' }}" data-weight="{{ $c->weight ?? 0 }}">
      {{ $c->origin_id }} — {{ $c->product?->title ?? 'بدون نام' }}
    </option>
  @empty
    <option value="" disabled>شناسنامه‌ای برای انتخاب وجود ندارد</option>
  @endforelse
</select>
<div id="certificate-info" style="margin:15px 0;padding:15px;background:var(--surface2);border:1px solid var(--line);border-radius:12px;display:none">
  <h3>اطلاعات شناسانه</h3>
  <table>
    <tr><th>شناسه شناسانه</th><td id="info-origin-id">—</td></tr>
    <tr><th>نام کالا</th><td id="info-title">—</td></tr>
    <tr><th>عیار</th><td id="info-karat">—</td></tr>
    <tr><th>وزن</th><td id="info-weight">— گرم</td></tr>
  </table>
</div>
<label>نوع حادثه</label>
<select name="incident_type" required>
  <option value="lost">مفقودی</option>
  <option value="stolen">سرقت</option>
</select>
<label>تاریخ وقوع حادثه</label><input name="incident_date" type="date" required>
<label>ساعت تقریبی</label><input name="incident_time" type="time" required>
<label>استان</label><input name="province" required>
<label>شهر</label><input name="city" required>
<label>منطقه</label><input name="area">
<label>آدرس دقیق محل وقوع</label><textarea name="exact_address" rows="2" required></textarea>
<label>موقعیت جغرافیایی ( العرض، طول )</label><input name="geolocation" placeholder="مثلاً 35.6892, 51.3890">
<label>شرح کامل اتفاق</label><textarea name="incident_description" rows="4" required></textarea>
<label>شرایط و نحوه وقوع</label><textarea name="circumstances" rows="3"></textarea>
<label>آخرین محل مشاهده کالا</label><input name="last_seen_location">
<label>ارزش تقریبی کالا (تومان)</label><input name="approximate_value" type="number" step="0.01">
<label>نام گزارش‌دهنده</label><input name="reporter_name" required>
<label>تلفن گزارش‌دهنده</label><input name="reporter_phone" required>
<label>کلانتری یا مرجع ثبت‌کننده</label><input name="police_station">
<label>شماره گزارش پلیس</label><input name="police_report_number">
<label>یادداشت تکمیلی</label><textarea name="additional_notes" rows="2"></textarea>
<label><input type="checkbox" name="is_draft" value="1" {{ old('is_draft','1')?'checked':'' }} style="width:auto"> ذخیره به‌صورت پیش‌نویس</label>
<button class="btn btn-gold" style="margin-top:12px" @disabled($certs->isEmpty())>ثبت گزارش</button>
</form>
<script>
function loadCertificateInfo(select) {
  const opt = select.options[select.selectedIndex];
  const info = document.getElementById('certificate-info');
  if (opt.value) {
    document.getElementById('info-origin-id').textContent = opt.dataset.origin;
    document.getElementById('info-title').textContent = opt.dataset.title;
    document.getElementById('info-karat').textContent = opt.dataset.karat;
    document.getElementById('info-weight').textContent = opt.dataset.weight;
    info.style.display = 'block';
  } else {
    info.style.display = 'none';
  }
}
</script>
@endsection
