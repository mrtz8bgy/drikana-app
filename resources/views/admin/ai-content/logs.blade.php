@extends('layouts.app')
@section('title','لاگ‌های تولید محتوا AI — DRIKANA')
@section('content')
<div class="card">
  <h2>📜 لاگ‌های تولید محتوا AI</h2>
  <p>هر صدا به API هوش مصنوعی (Mock) در اینجا ثبت می‌شود.</p>

  <table>
    <thead><tr>
      <th>کاربر</th><th>Provayder</th><th>نوع پرامپت</th><th>وضعیت</th><th>مقاله</th><th>تاریخ</th><th>عملیات</th>
    </tr></thead>
    <tbody>
    @foreach($logs as $log)
    <tr>
      <td>{{ $log->user ? $log->user->name : '—' }}</td>
      <td>{{ $log->provider }}</td>
      <td>{{ $log->prompt_type }}</td>
      <td><span class="badge badge-{{ $log->status === 'completed' ? 'gold' : 'red' }}">{{ $log->status }}</span></td>
      <td>{{ $log->article ? $log->article->title : '—' }}</td>
      <td>{{ $log->created_at }}</td>
      <td>
        <form method="POST" action="{{ route('admin.ai-content.logs.destroy', $log) }}" style="display:inline" onsubmit="return confirm('از حذف لاگ مطمئن هستید؟')">
          @csrf @method('DELETE')
          <button class="btn btn-line btn-sm">حذف</button>
        </form>
      </td>
    </tr>
    @endforeach
    </tbody>
  </table>
  {{ $logs->links() }}
</div>
@endsection
