@extends('layouts.app')
@section('title','لاگ‌های Mock Adapter — DRIKANA')
@section('content')
<div class="card">
  <h2>📜 لاگ‌های صداهای Mock Adapter</h2>
  <p>تمام صداهای شبیه‌سازی شده به API‌های خارجی (پلیس، بانک مرکزی، اصناف...) در اینجا ثبت می‌شود.</p>

  <table>
    <thead><tr>
      <th>آداپتور</th><th>نقطه پایگاه</th><th>متد</th><th>وضعیت</th><th>سازمان</th><th>درخواست</th><th>پاسخ</th><th>تاریخ</th>
    </tr></thead>
    <tbody>
    @foreach($logs as $log)
    <tr>
      <td>{{ $log->adapter_name }}</td>
      <td>{{ $log->endpoint }}</td>
      <td>{{ $log->method }}</td>
      <td><span class="badge badge-{{ $log->status === 'success' ? 'gold' : 'red' }}">{{ $log->status }}</span></td>
      <td>{{ $log->organization ? $log->organization->name : '—' }}</td>
      <td>{{ $log->request_payload ?? '—' }}</td>
      <td>{{ $log->response_payload ?? '—' }}</td>
      <td>{{ $log->created_at }}</td>
    </tr>
    @endforeach
    </tbody>
  </table>
  {{ $logs->links() }}
</div>
@endsection
