@extends('layouts.app')
@section('title','جزئیات شناسانه — DRIKANA')
@section('content')
@php
  $statusLabels = ['active'=>'فعال','transferred'=>'انتقال یافته','retired'=>'از رده خارج','lost'=>'مفقود'];
  $ownerTypeLabels = ['user'=>'کاربر','vendor_store'=>'فروشگاه'];
  $acquisitionLabels = ['manufacture'=>'ساخت','purchase'=>'خرید','gift'=>'هدیه','inheritance'=>'ارث','repair_return'=>'بازگشت از تعمیر'];
  $transferLabels = ['sale'=>'فروش','gift'=>'هدیه','inheritance'=>'ارث','repair_return'=>'بازگشت از تعمیر'];
  $fromOwnerType = old('from_store_id') ? 'store' : 'user';
  $toOwnerType = old('to_store_id') ? 'store' : 'user';
@endphp
<div class="admin-page certificate-show-page">
  <header class="admin-header certificate-page-heading">
    <div>
      <span class="admin-eyebrow">گواهی اصالت و رهگیری</span>
      <h1>جزئیات شناسانه</h1>
      <p>مشخصات کالا، مالکیت و سوابق انتقال را مشاهده و مدیریت کنید.</p>
    </div>
    <div class="header-actions">
      <a class="btn btn-line" href="{{ route('origin.certificates.index') }}">بازگشت به فهرست</a>
      <a class="btn btn-gold" href="{{ route('origin.certificates.pdf',$certificate) }}">دانلود شناسنامه PDF</a>
    </div>
  </header>

  <section class="certificate-hero">
    <div class="certificate-hero-info">
      <div class="certificate-hero-topline">
        <span class="certificate-kicker"><svg class="certificate-icon"><use href="#icon-gem"></use></svg>شناسنامه دیجیتال کالا</span>
        <span class="certificate-status">{{ $statusLabels[$certificate->status] ?? $certificate->status }}</span>
      </div>
      <h2>{{ $certificate->product?->title ?: 'اطلاعات محصول ثبت نشده' }}</h2>
      <p>شناسه یکتای اصالت و رهگیری این کالا در سامانه DRIKANA</p>
      <div class="certificate-origin-id" dir="ltr">{{ $certificate->origin_id }}</div>
      <div class="certificate-hero-facts">
        <div><span>عیار</span><strong>{{ $certificate->karat ?: '—' }}</strong></div>
        <div><span>وزن</span><strong>{{ $certificate->weight }} <small>گرم</small></strong></div>
        <div><span>مالک فعلی</span><strong>{{ $currentOwner?->owned_by_name ?: 'ثبت نشده' }}</strong></div>
      </div>
    </div>
    <div class="certificate-hero-image">
      @if($certificate->image_path)
        <img src="{{ asset('storage/'.$certificate->image_path) }}" alt="تصویر {{ $certificate->origin_id }}">
      @else
        <div class="certificate-image-placeholder">
          <svg class="certificate-placeholder-icon"><use href="#icon-gem"></use></svg>
          <span>تصویر شناسنامه ثبت نشده</span>
        </div>
      @endif
    </div>
  </section>

  <section class="certificate-panel certificate-spec-panel">
    <div class="certificate-section-heading">
      <div><span class="admin-eyebrow">اطلاعات ثبت‌شده</span><h2>مشخصات شناسنامه</h2></div>
      <span class="certificate-section-mark"><svg class="certificate-icon"><use href="#icon-file-check"></use></svg></span>
    </div>
    <dl class="certificate-details-grid">
      <div><dt>شماره سریال</dt><dd dir="ltr">{{ $certificate->serial ?: '—' }}</dd></div>
      <div><dt>شماره گواهی داخلی</dt><dd>{{ $certificate->certificate_number ?: '—' }}</dd></div>
      <div><dt>دسته کالا</dt><dd>{{ $certificate->category?->name ?: '—' }}</dd></div>
      <div><dt>تاریخ صدور</dt><dd>{{ $certificate->created_at?->format('Y/m/d H:i') ?: '—' }}</dd></div>
      <div><dt>نام سازنده</dt><dd>{{ $certificate->manufacturer_name ?: '—' }}</dd></div>
      <div><dt>نشانه یا کد رایج</dt><dd>{{ $certificate->hallmark ?: '—' }}</dd></div>
      <div><dt>تاریخ ساخت</dt><dd>{{ $certificate->manufacturing_date?->format('Y/m/d') ?: '—' }}</dd></div>
      <div><dt>نوع مالک فعلی</dt><dd>{{ $currentOwner ? ($ownerTypeLabels[$currentOwner->owned_by_type] ?? $currentOwner->owned_by_type) : '—' }}</dd></div>
    </dl>
    @if($certificate->notes)
      <div class="certificate-notes"><strong>توضیحات تکمیلی</strong><p>{{ $certificate->notes }}</p></div>
    @endif
  </section>

  <section class="certificate-panel certificate-incident-panel">
    <div class="certificate-section-heading">
      <div><span class="admin-eyebrow">هشدارهای رهگیری</span><h2>گزارش‌های مفقودی و سرقت این کالا</h2></div>
      <span class="certificate-count">{{ $incidentReports->count() }} گزارش</span>
    </div>
    <div class="table-responsive certificate-table-wrap">
      <table class="certificate-history-table">
        <thead><tr><th>شماره گزارش</th><th>نوع</th><th>وضعیت</th><th>تاریخ حادثه</th><th>گزارش‌دهنده</th><th>عملیات</th></tr></thead>
        <tbody>
          @forelse($incidentReports as $report)
            <tr>
              <td>{{ $report->report_number }}</td>
              <td>{{ $report->incidentTypeLabel() }}</td>
              <td><span class="status-chip {{ $report->status==='found' ? 'success' : 'neutral' }}">{{ $report->statusLabel() }}</span></td>
              <td>{{ $report->incident_date?->format('Y/m/d') ?? '—' }}</td>
              <td>{{ $report->reporter?->name ?? 'کاربر حذف‌شده' }}</td>
              <td class="table-actions">
                <a class="action-btn" href="{{ route('lost-stolen.reports.show',$report) }}">جزئیات</a>
                @if($report->canBeMarkedFound())
                  <form method="POST" action="{{ route('lost-stolen.reports.found',$report) }}">@csrf<button class="action-btn" type="submit">ثبت پیدا شدن</button></form>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="certificate-table-empty">برای این شناسنامه گزارشی از مفقودی یا سرقت ثبت نشده است.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($incidentReports->contains(fn($report)=>in_array($report->status,\App\Models\IncidentReport::PUBLIC_WARNING_STATUSES,true)))
      <div class="certificate-lookup-warning incident-found-action" role="alert">برای این کالا گزارش فعال مفقودی یا سرقت ثبت شده و هنگام استعلام عمومی هشدار نمایش داده می‌شود.</div>
    @endif
  </section>

  <section class="certificate-panel">
    <div class="certificate-section-heading">
      <div><span class="admin-eyebrow">سوابق شناسنامه</span><h2>تاریخچه مالکیت</h2></div>
      <span class="certificate-count">{{ $certificate->ownerships->count() }} سابقه</span>
    </div>
    <div class="table-responsive certificate-table-wrap">
      <table class="certificate-history-table">
        <thead><tr><th>مالک</th><th>نوع مالک</th><th>روش حصول</th><th>تاریخ حصول</th><th>شماره فاکتور</th></tr></thead>
        <tbody>
          @forelse($certificate->ownerships as $ownership)
            <tr>
              <td><strong>{{ $ownership->owned_by_name ?: '—' }}</strong></td>
              <td>{{ $ownerTypeLabels[$ownership->owned_by_type] ?? $ownership->owned_by_type }}</td>
              <td>{{ $acquisitionLabels[$ownership->acquisition_method] ?? $ownership->acquisition_method ?: '—' }}</td>
              <td>{{ $ownership->acquired_at ? \Illuminate\Support\Carbon::parse($ownership->acquired_at)->format('Y/m/d') : '—' }}</td>
              <td>{{ $ownership->invoice_ref ?: '—' }}</td>
            </tr>
          @empty
            <tr><td class="certificate-table-empty" colspan="5">هنوز سابقه‌ای برای مالکیت این شناسانه ثبت نشده است.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <section class="certificate-panel">
    <div class="certificate-section-heading">
      <div><span class="admin-eyebrow">گردش مالکیت</span><h2>تاریخچه انتقال</h2></div>
      <span class="certificate-count">{{ $certificate->transfers->count() }} انتقال</span>
    </div>
    <div class="table-responsive certificate-table-wrap">
      <table class="certificate-history-table">
        <thead><tr><th>از مالک</th><th>به مالک</th><th>نوع انتقال</th><th>مبلغ</th><th>تاریخ</th><th>شماره سند</th></tr></thead>
        <tbody>
          @forelse($certificate->transfers as $transfer)
            <tr>
              <td>{{ $transfer->fromUser?->name ?? $transfer->fromStore?->name ?? '—' }}</td>
              <td>{{ $transfer->toUser?->name ?? $transfer->toStore?->name ?? '—' }}</td>
              <td>{{ $transferLabels[$transfer->transfer_type] ?? $transfer->transfer_type }}</td>
              <td>{{ $transfer->price !== null ? number_format($transfer->price).' تومان' : '—' }}</td>
              <td>{{ $transfer->transferred_at ? \Illuminate\Support\Carbon::parse($transfer->transferred_at)->format('Y/m/d H:i') : '—' }}</td>
              <td>{{ $transfer->document_ref ?: '—' }}</td>
            </tr>
          @empty
            <tr><td class="certificate-table-empty" colspan="6">هنوز انتقالی برای این شناسانه ثبت نشده است.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <div class="certificate-forms-grid">
    <section class="certificate-panel certificate-form-panel">
      <div class="certificate-section-heading">
        <div><span class="admin-eyebrow">به‌روزرسانی مالکیت</span><h2>افزودن مالک جدید</h2></div>
        <span class="certificate-section-mark"><svg class="certificate-icon"><use href="#icon-user"></use></svg></span>
      </div>
      <form method="POST" action="{{ route('origin.certificates.ownership.store',$certificate) }}" class="admin-form-grid certificate-form">
        @csrf
        <div class="field">
          <label for="owned-by-type">نوع مالک</label>
          <select name="owned_by_type" id="owned-by-type">
            <option value="user" @selected(old('owned_by_type','user') === 'user')>کاربر</option>
            <option value="vendor_store" @selected(old('owned_by_type') === 'vendor_store')>فروشگاه</option>
          </select>
        </div>
        <div class="field certificate-owner-user">
          <label for="ownership-user">انتخاب کاربر</label>
          <select name="user_id" id="ownership-user">
            <option value="">انتخاب کاربر</option>
            @foreach($users as $user)<option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }}</option>@endforeach
          </select>
        </div>
        <div class="field certificate-owner-store" @if(old('owned_by_type','user') !== 'vendor_store') hidden @endif>
          <label for="ownership-store">انتخاب فروشگاه</label>
          <select name="vendor_store_id" id="ownership-store">
            <option value="">انتخاب فروشگاه</option>
            @foreach($stores as $store)<option value="{{ $store->id }}" @selected(old('vendor_store_id') == $store->id)>{{ $store->name }}</option>@endforeach
          </select>
        </div>
        <div class="field">
          <label for="ownership-name">نام مالک در شناسنامه</label>
          <input id="ownership-name" name="owned_by_name" value="{{ old('owned_by_name') }}" required>
        </div>
        <div class="field">
          <label for="acquired-at">تاریخ حصول</label>
          <input id="acquired-at" name="acquired_at" type="date" value="{{ old('acquired_at') }}" required>
        </div>
        <div class="field">
          <label for="acquisition-method">روش حصول</label>
          <input id="acquisition-method" name="acquisition_method" value="{{ old('acquisition_method','خرید') }}" required>
        </div>
        <div class="field field-wide">
          <label for="invoice-ref">شماره فاکتور</label>
          <input id="invoice-ref" name="invoice_ref" value="{{ old('invoice_ref') }}">
        </div>
        <div class="certificate-form-submit field-wide"><button class="btn btn-gold" type="submit">ثبت مالکیت</button></div>
      </form>
    </section>

    <section class="certificate-panel certificate-form-panel">
      <div class="certificate-section-heading">
        <div><span class="admin-eyebrow">ثبت رویداد جدید</span><h2>انتقال مالکیت</h2></div>
        <span class="certificate-section-mark"><svg class="certificate-icon"><use href="#icon-receipt"></use></svg></span>
      </div>
      <form method="POST" action="{{ route('origin.certificates.transfer.store',$certificate) }}" class="admin-form-grid certificate-form">
        @csrf
        <div class="field">
          <label for="transfer-type">نوع انتقال</label>
          <input id="transfer-type" name="transfer_type" value="{{ old('transfer_type','فروش') }}" required>
        </div>
        <div class="field">
          <label for="transfer-price">مبلغ (تومان)</label>
          <input id="transfer-price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}">
        </div>
        <div class="field">
          <label for="from-owner-type">انتقال از</label>
          <select id="from-owner-type" class="certificate-party-type" data-party="from">
            <option value="user" @selected($fromOwnerType === 'user')>کاربر</option>
            <option value="store" @selected($fromOwnerType === 'store')>فروشگاه</option>
          </select>
        </div>
        <div class="field certificate-party-field" data-party-kind="from-user">
          <label for="from-user">کاربر مبدأ</label>
          <select id="from-user" name="from_user_id">
            <option value="">انتخاب کاربر</option>
            @foreach($users as $user)<option value="{{ $user->id }}" @selected(old('from_user_id') == $user->id)>{{ $user->name }}</option>@endforeach
          </select>
        </div>
        <div class="field certificate-party-field" data-party-kind="from-store" hidden>
          <label for="from-store">فروشگاه مبدأ</label>
          <select id="from-store" name="from_store_id" disabled>
            <option value="">انتخاب فروشگاه</option>
            @foreach($stores as $store)<option value="{{ $store->id }}" @selected(old('from_store_id') == $store->id)>{{ $store->name }}</option>@endforeach
          </select>
        </div>
        <div class="field">
          <label for="to-owner-type">انتقال به</label>
          <select id="to-owner-type" class="certificate-party-type" data-party="to">
            <option value="user" @selected($toOwnerType === 'user')>کاربر</option>
            <option value="store" @selected($toOwnerType === 'store')>فروشگاه</option>
          </select>
        </div>
        <div class="field certificate-party-field" data-party-kind="to-user">
          <label for="to-user">کاربر مقصد</label>
          <select id="to-user" name="to_user_id">
            <option value="">انتخاب کاربر</option>
            @foreach($users as $user)<option value="{{ $user->id }}" @selected(old('to_user_id') == $user->id)>{{ $user->name }}</option>@endforeach
          </select>
        </div>
        <div class="field certificate-party-field" data-party-kind="to-store" hidden>
          <label for="to-store">فروشگاه مقصد</label>
          <select id="to-store" name="to_store_id" disabled>
            <option value="">انتخاب فروشگاه</option>
            @foreach($stores as $store)<option value="{{ $store->id }}" @selected(old('to_store_id') == $store->id)>{{ $store->name }}</option>@endforeach
          </select>
        </div>
        <div class="field field-wide">
          <label for="document-ref">شماره سند</label>
          <input id="document-ref" name="document_ref" value="{{ old('document_ref') }}">
        </div>
        <div class="field field-wide">
          <label for="transfer-notes">یادداشت</label>
          <textarea id="transfer-notes" name="notes" rows="3">{{ old('notes') }}</textarea>
        </div>
        <div class="certificate-form-submit field-wide"><button class="btn btn-dark" type="submit">ثبت انتقال</button></div>
      </form>
    </section>
  </div>
</div>
<script>
const ownerTypeSelect=document.getElementById('owned-by-type');
const ownerUserField=document.querySelector('.certificate-owner-user');
const ownerStoreField=document.querySelector('.certificate-owner-store');
const toggleOwnerFields=()=>{const storeSelected=ownerTypeSelect.value==='vendor_store';ownerUserField.hidden=storeSelected;ownerUserField.querySelector('select').disabled=storeSelected;ownerStoreField.hidden=!storeSelected;ownerStoreField.querySelector('select').disabled=!storeSelected;};
ownerTypeSelect.addEventListener('change',toggleOwnerFields);
toggleOwnerFields();
document.querySelectorAll('.certificate-party-type').forEach(typeSelect=>{
  const togglePartyFields=()=>{
    const party=typeSelect.dataset.party;
    document.querySelectorAll('[data-party-kind^="'+party+'-"]').forEach(field=>{
      const active=field.dataset.partyKind===party+'-'+typeSelect.value;
      field.hidden=!active;
      field.querySelector('select').disabled=!active;
    });
  };
  typeSelect.addEventListener('change',togglePartyFields);
  togglePartyFields();
});
</script>
@endsection
