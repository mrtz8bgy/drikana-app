@extends('layouts.app')
@section('title','Mock Adapter — DRIKANA')
@section('content')
<div class="card">
  <h2>🔌 Mock Adapter — شبیه‌سازی ارتباط با API خارجی</h2>
  <p style="color:#d33"><strong>هشدار:</strong> تمام پاسخ‌های زیر Mock (شبیه‌سازی) هستند و تا زمان وجود API رسمی / контракт / مجازت قانونی معتبر نیستند.</p>

  <div style="background:#f5f5f5;padding:1rem;border-radius:8px;margin-bottom:1rem">
    <h3 style="margin-top:0">تست آداپتور</h3>
    <form method="POST" action="{{ route('admin.mock-adapter.test') }}">
      @csrf
      <div class="form-group" style="display:inline-block;margin-right:1rem">
        <label>آداپتور *</label>
        <select name="adapter" required>
          @foreach($adapters as $key => $info)
            <option value="{{ $key }}">{{ $info['name'] }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="display:inline-block;margin-right:1rem">
        <label>نقطه پایگاه *</label>
        <select name="endpoint" required>
          @foreach($adapters as $key => $info)
            @foreach($info['endpoints'] as $ep => $label)
              <option value="{{ $ep }}">{{ $label }}</option>
            @endforeach
          @endforeach
        </select>
      </div>
      <div class="form-group" style="display:inline-block;margin-right:1rem">
        <label>سازمان (اختیاری)</label>
        <select name="organization_id">
          <option value="">-- بدون سازمان --</option>
          @foreach($organizations as $organization)
            <option value="{{ $organization->id }}">{{ $organization->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="margin-top:.5rem">
        <label>Payload (JSON)</label>
        <textarea name="payload" rows="3" placeholder='{"incident_number":"LST-2026-000100"}'></textarea>
      </div>
      <button class="btn btn-gold" type="submit">اجرای تست Mock</button>
    </form>
  </div>

  @if(session('mock_result'))
  <div class="card">
    <h3>نتیجه تست</h3>
    <pre>{{ json_encode(session('mock_result'), JSON_UNESCAPED_UNICODE + JSON_PRETTY_PRINT) }}</pre>
  </div>
  @endif

  <div class="card">
    <h3>آداپتورهای موجود</h3>
    <table>
      <thead><tr><th>آداپتور</th><th>توضیحات</th><th>نقطه‌های پایگاه</th></tr></thead>
      <tbody>
      @foreach($adapters as $key => $info)
      <tr>
        <td><strong>{{ $info['name'] }}</strong></td>
        <td>{{ $info['description'] }}</td>
        <td>
          @foreach($info['endpoints'] as $ep => $label)
            <span class="badge">{{ $ep }}</span>
          @endforeach
        </td>
      </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>

@if(session('mock_result'))
<script>
  console.log('Mock result:', {{ json_encode(session('mock_result')) }});
</script>
@endif
@endsection
