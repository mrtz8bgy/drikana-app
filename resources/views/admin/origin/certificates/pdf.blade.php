<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<style>
@page { margin: 20mm 16mm; }
body { font-family: dejavusans, sans-serif; direction: rtl; text-align: right; color:#172019; font-size:10pt; line-height:1.8; }
.header { width:100%; border-bottom:3px solid #b99355; padding-bottom:12px; margin-bottom:18px; }
.brand { color:#9d7840; font-size:22pt; font-weight:bold; text-align:right; }
.title { color:#172019; font-size:14pt; font-weight:bold; text-align:left; }
.photo { width:180px; height:130px; object-fit:cover; border:1px solid #ddd4c2; margin:10px 0; }
.details { width:100%; border-collapse:collapse; table-layout:fixed; }
.details td { width:50%; border:1px solid #ddd4c2; padding:8px 10px; vertical-align:top; }
.label { display:block; color:#777; font-size:8pt; }
.value { display:block; color:#172019; font-size:10pt; font-weight:bold; overflow-wrap:anywhere; }
.section-title { margin:18px 0 7px; color:#896b36; font-size:12pt; font-weight:bold; }
.notes { width:100%; border:1px solid #ddd4c2; padding:9px 10px; white-space:pre-wrap; }
.ownership { width:100%; border-collapse:collapse; table-layout:fixed; margin-top:8px; }
.ownership th,.ownership td { width:20%; border:1px solid #ddd4c2; padding:6px; text-align:right; vertical-align:top; font-size:8pt; }
.ownership th { background:#f2eadb; color:#57482c; }
.footer { margin-top:22px; border-top:1px solid #ddd4c2; padding-top:8px; color:#777; font-size:8pt; }
</style>
</head>
<body lang="fa" dir="rtl">
<table class="header" dir="rtl">
  <tr><td class="brand">DRIKANA</td><td class="title">گواهی شناسنامه دیجیتال محصول</td></tr>
</table>
@if($certificate->image_path)
<img class="photo" src="{{ public_path('storage/'.$certificate->image_path) }}" alt="تصویر محصول">
@endif
<table class="details" dir="rtl">
  <tbody>
    <tr>
      <td><span class="label">شماره شناسانه</span><span class="value">{{ $certificate->origin_id }}</span></td>
      <td><span class="label">شماره گواهی داخلی</span><span class="value">{{ $certificate->certificate_number ?: '—' }}</span></td>
    </tr>
    <tr>
      <td><span class="label">محصول</span><span class="value">{{ $certificate->product?->title ?: '—' }}</span></td>
      <td><span class="label">دسته کالا</span><span class="value">{{ $certificate->category?->name ?: '—' }}</span></td>
    </tr>
    <tr>
      <td><span class="label">عیار</span><span class="value">{{ $certificate->karat ?: '—' }}</span></td>
      <td><span class="label">وزن</span><span class="value">{{ $certificate->weight }} گرم</span></td>
    </tr>
    <tr>
      <td><span class="label">سازنده</span><span class="value">{{ $certificate->manufacturer_name ?: '—' }}</span></td>
      <td><span class="label">نشانه / کد رایج</span><span class="value">{{ $certificate->hallmark ?: '—' }}</span></td>
    </tr>
    <tr>
      <td><span class="label">تاریخ ساخت</span><span class="value">{{ $certificate->manufacturing_date?->format('Y/m/d') ?: '—' }}</span></td>
      <td><span class="label">مالک فعلی</span><span class="value">{{ $certificate->currentOwner()?->owned_by_name ?: '—' }}</span></td>
    </tr>
  </tbody>
</table>
<div class="section-title">توضیحات تکمیلی</div>
<div class="notes">{{ $certificate->notes ?: '—' }}</div>
<div class="section-title">تاریخچه مالکیت</div>
<table class="ownership" dir="rtl">
  <thead><tr><th>مالک</th><th>نوع</th><th>روش حصول</th><th>تاریخ</th><th>شماره سند</th></tr></thead>
  <tbody>
  @forelse($certificate->ownerships as $owner)
    <tr><td>{{ $owner->owned_by_name }}</td><td>{{ $owner->owned_by_type }}</td><td>{{ $owner->acquisition_method }}</td><td>{{ $owner->acquired_at }}</td><td>{{ $owner->invoice_ref ?: '—' }}</td></tr>
  @empty
    <tr><td colspan="5">سابقه مالکیتی ثبت نشده است.</td></tr>
  @endforelse
  </tbody>
</table>
<div class="footer">صدور این گزارش: {{ now()->format('Y/m/d H:i') }} · شناسانه دیجیتال DRIKANA</div>
</body>
</html>
