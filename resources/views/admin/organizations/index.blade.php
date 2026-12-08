@extends('layouts.app')
@section('title','سازمان‌ها — DRIKANA')
@section('content')
<div class="card">
  <h2>🏢 سازمان‌ها و Free Integrated Organizations</h2>
  <a class="btn btn-gold" href="{{ route('admin.organizations.create') }}">+ سازمان جدید</a>

  <table>
    <thead><tr>
      <th>نام</th><th>نوع</th><th>کد ملی / ثبت</th><th>مدیر</th><th>وضعیت</th><th>تعداد کاربران</th><th>عملیات</th>
    </tr></thead>
    <tbody>
    @foreach($organizations as $org)
    <tr>
      <td><strong>{{ $org->name }}</strong></td>
      <td>{{ $org->type }}</td>
      <td>{{ $org->national_id ?? '-' }} / {{ $org->registration_no ?? '-' }}</td>
      <td>{{ $org->manager_name ?? '-' }}</td>
      <td><span class="badge badge-{{ $org->status === 'active' ? 'gold' : ($org->status === 'pending' ? 'line' : 'red') }}">{{ $org->status }}</span></td>
      <td>{{ $org->users_count }}</td>
      <td>
        <a href="{{ route('admin.organizations.show', $org) }}">مشاهده</a>
        <a href="{{ route('admin.organizations.edit', $org) }}">ویرایش</a>
        <form method="POST" action="{{ route('admin.organizations.destroy', $org) }}" style="display:inline" onsubmit="return confirm('آیا از حذف سازمان مطمئن هستید؟')">
          @csrf @method('DELETE')
          <button class="btn btn-line">حذف</button>
        </form>
      </td>
    </tr>
    @endforeach
    </tbody>
  </table>
  {{ $organizations->links() }}
</div>
@endsection
