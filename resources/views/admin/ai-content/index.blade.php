@extends('layouts.app')
@section('title','تولید محتوا با AI — DRIKANA')
@section('content')
<div class="card">
  <h2>🤖 تولید محتوا با هوش مصنوعی (AI)</h2>
  <p style="color:#d33"><strong>هشدار:</strong> تمام محتوای تولیدشده توسط AI با علامت «تولید شده توسط AI» vermeld می‌شود و محض Illustrative است. AI هرگز وزن، قیراط، قیمت واقعی، شماره شناسنامه، اصالت، یا مالک کالا را حدس نمی‌زند.</p>

  <div style="background:#f8f9fa;padding:1rem;border-radius:8px;margin-bottom:1.5rem">
    <h3 style="margin-top:0">تولید مقاله جدید</h3>
    <form method="POST" action="{{ route('admin.ai-content.generate') }}">
      @csrf
      <div class="form-group" style="display:inline-block;margin-right:1rem">
        <label>Provayder AI *</label>
        <select name="provider" required>
          @foreach($providers as $key => $info)
            <option value="{{ $key }}">{{ $info['name'] }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="display:inline-block;margin-right:1rem">
        <label>موضوع مقاله *</label>
        <input type="text" name="topic" required placeholder="مثلاً: شناسایی طلا اصیل vs مصنوعی">
      </div>
      <div class="form-group" style="display:inline-block;margin-right:1rem">
        <label>عنوان (اختیاری)</label>
        <input type="text" name="title" placeholder="اگر خالی بگذارید، از موضوع استفاده می‌شود">
      </div>
      <div class="form-group" style="display:inline-block;margin-right:1rem">
        <label>دسته‌بندی</label>
        <select name="category_id">
          <option value="">بدون دسته</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="display:inline-block;margin-right:1rem;margin-top:1.5rem">
        <label>وضعیت *</label>
        <select name="status" required>
          <option value="draft">پیش‌نویس</option>
          <option value="published">منتشر شده</option>
        </select>
      </div>
      <button class="btn btn-gold" style="margin-top:1rem">تولید مقاله با AI</button>
    </form>
  </div>

  <div class="card">
    <h3>📄 مقاله‌های تولیدشده توسط AI</h3>
    @if($aiArticles->isNotEmpty())
    <table>
      <thead><tr>
        <th>عنوان</th><th>Provayder</th><th>وضعیت</th><th>نویسنده</th><th>تاریخ</th><th>عملیات</th>
      </tr></thead>
      <tbody>
      @foreach($aiArticles as $a)
      <tr>
        <td><strong>{{ $a->title }}</strong><br><small class="text-muted">{{ $a->excerpt ?? '-' }}</small></td>
        <td>{{ $a->ai_provider ?? '—' }}</td>
        <td><span class="badge badge-{{ $a->status === 'published' ? 'gold' : 'line' }}">{{ $a->status }}</span></td>
        <td>{{ $a->author ? $a->author->name : '—' }}</td>
        <td>{{ $a->created_at }}</td>
        <td>
          <a href="{{ route('admin.articles.edit', $a) }}">ویرایش</a>
        </td>
      </tr>
      @endforeach
      </tbody>
    </table>
    {{ $aiArticles->links() }}
    @else
    <p>هنوز مقاله‌ای توسط AI تولید نشده است.</p>
    @endif
  </div>
</div>
@endsection
