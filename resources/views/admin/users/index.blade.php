@extends('layouts.app')
@section('title','کاربران — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">مدیریت دسترسی‌ها</span><h1>کاربران</h1><p>افزودن، مشاهده، ویرایش و مدیریت حساب‌های کاربری</p></div>
    <a class="btn btn-gold" href="{{ route('admin.users.create') }}">＋ کاربر جدید</a>
  </div>
  <div class="admin-toolbar">
    <form method="GET" class="search-inline">
      <span>⌕</span><input name="q" value="{{ request('q') }}" placeholder="جستجو نام، ایمیل یا موبایل...">
      <button class="btn btn-line" type="submit">جستجو</button>
    </form>
  </div>
  <div class="table-card">
    <div class="table-responsive">
      <table>
        <thead><tr><th>کاربر</th><th>ایمیل</th><th>نوع</th><th>وضعیت</th><th>نقش‌ها</th><th>عملیات</th></tr></thead>
        <tbody>
        @forelse($users as $u)
          <tr>
            <td><strong>{{ $u->name }}</strong><small>{{ $u->mobile ?: 'بدون موبایل' }}</small></td>
            <td>{{ $u->email }}</td>
            <td><span class="status-chip neutral">{{ ['admin'=>'مدیر','store-manager'=>'مدیر فروشگاه','customer'=>'مشتری','vendor'=>'فروشنده','maker'=>'سازنده','repairer'=>'تعمیرکار'][$u->user_type] ?? $u->user_type }}</span></td>
            <td><span class="status-chip {{ $u->status==='active'?'success':'danger' }}">{{ $u->status==='active'?'فعال':'معلق' }}</span></td>
            <td>@foreach($u->roles as $r)<span class="badge">{{ $r->name }}</span>@endforeach</td>
            <td><div class="table-actions">
              <a class="action-btn" href="{{ route('admin.users.show',$u) }}" title="مشاهده">مشاهده</a>
              <a class="action-btn" href="{{ route('admin.users.edit',$u) }}" title="ویرایش">ویرایش</a>
              @if($u->id !== auth()->id())
              <form method="POST" action="{{ route('admin.users.destroy',$u) }}" onsubmit="return confirm('کاربر حذف شود؟')">@csrf @method('DELETE')<button class="action-btn danger" type="submit">حذف</button></form>
              @endif
            </div></td>
          </tr>
        @empty
          <tr><td colspan="6"><div class="empty-state"><strong>کاربری یافت نشد</strong><span>می‌توانید یک کاربر جدید ایجاد کنید.</span></div></td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  {{ $users->links() }}
</div>
@endsection
