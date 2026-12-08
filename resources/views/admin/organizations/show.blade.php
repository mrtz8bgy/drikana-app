@extends('layouts.app')
@section('title','سازمان: {{ $organization->name }} — DRIKANA')
@section('content')
<div class="card">
  <h2>🏢 {{ $organization->name }}</h2>
  <p><strong>نوع:</strong> {{ $organization->type }}</p>
  <p><strong>کد ملی:</strong> {{ $organization->national_id ?? '-' }}</p>
  <p><strong>شماره ثبت:</strong> {{ $organization->registration_no ?? '-' }}</p>
  <p><strong>آدرس:</strong> {{ $organization->address ?? '-' }}</p>
  <p><strong>مدیر:</strong> {{ $organization->manager_name ?? '-' }}</p>
  <p><strong>وضعیت:</strong> <span class="badge badge-{{ $organization->status === 'active' ? 'gold' : ($organization->status === 'pending' ? 'line' : 'red') }}">{{ $organization->status }}</span></p>

  <a class="btn btn-line" href="{{ route('admin.organizations.edit', $organization) }}">ویرایش سازمان</a>
  <a class="btn btn-gold" href="{{ route('admin.organizations.access.index') }}">مدیریت دسترسی‌های بخش‌ای</a>
</div>

<div class="card">
  <h3>👥 کاربران عضو سازمان</h3>
  @if($organization->users->isNotEmpty())
    <table>
      <thead><tr><th>نام</th><th>ایمیل</th><th>نقش در سازمان</th><th>تاریخ عضویت</th><th>عملیات</th></tr></thead>
      <tbody>
      @foreach($organization->users as $u)
      <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>{{ $u->pivot->role_in_org }}</td>
        <td>{{ $u->pivot->joined_at ?? '-' }}</td>
        <td>
          <form method="POST" action="{{ route('admin.organizations.detachUser', [$organization, $u]) }}" style="display:inline" onsubmit="return confirm('از حذف کاربر مطمئن هستید؟')">
            @csrf @method('DELETE')
            <button class="btn btn-line btn-sm">حذف</button>
          </form>
        </td>
      </tr>
      @endforeach
      </tbody>
    </table>
  @else
    <p>هیچ کاربری به این سازمان attached نشده است.</p>
  @endif

  <div class="form-group" style="margin-top:1rem">
    <form method="POST" action="{{ route('admin.organizations.attachUser', $organization) }}">
      @csrf
      <label>افزودن کاربر جدید به سازمان</label>
      <select name="user_id" required>
        <option value="">-- انتخاب کاربر --</option>
        @foreach($availableUsers as $u)
          <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
        @endforeach
      </select>
      <select name="role_in_org" required>
        <option value="member">member</option>
        <option value="officer">officer</option>
        <option value="manager">manager</option>
        <option value="auditor">auditor</option>
      </select>
      <button class="btn btn-gold btn-sm" type="submit">افزودن</button>
    </form>
  </div>
</div>

<div class="card">
  <h3>📜 لاگ‌های Mock Adapter</h3>
  @if($organization->mockAdapterLogs->isNotEmpty())
    <table>
      <thead><tr><th>آداپتور</th><th>نقطه پایگاه</th><th>متد</th><th>وضعیت</th><th>تاریخ</th></tr></thead>
      <tbody>
      @foreach($organization->mockAdapterLogs as $log)
      <tr>
        <td>{{ $log->adapter_name }}</td>
        <td>{{ $log->endpoint }}</td>
        <td>{{ $log->method }}</td>
        <td><span class="badge badge-{{ $log->status === 'success' ? 'gold' : 'red' }}">{{ $log->status }}</span></td>
        <td>{{ $log->created_at }}</td>
      </tr>
      @endforeach
      </tbody>
    </table>
  @else
    <p>هیچ لاگی ثبت نشده است.</p>
  @endif
</div>
@endsection
