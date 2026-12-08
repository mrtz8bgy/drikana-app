@extends('layouts.app')
@section('title','مدیریت اسلایدر — DRIKANA')
@section('content')
<div class="card">
  <h2>🖼️ مدیریت اسلایدر سایت</h2>
  <a class="btn btn-gold" href="{{ route('admin.sliders.create') }}">+ اسلایدر جدید</a>

  <table>
    <thead><tr>
      <th>#</th><th>تصویر</th><th>عنوان</th><th>زیرعنوان</th><th>لینک</th><th>ترتیب</th><th>فعالی</th><th>عملیات</th>
    </tr></thead>
    <tbody>
    @foreach($sliders as $s)
    <tr>
      <td>{{ $s->id }}</td>
      <td>
        <img src="{{ $s->imageUrl() ?? asset('images/article-gold-purity.jpg') }}" alt="Slider" style="width:60px;height:40px;object-fit:cover;border-radius:6px;border:1px solid var(--line)">
      </td>
      <td>{{ $s->title ?? '-' }}</td>
      <td>{{ \Illuminate\Support\Str::limit($s->subtitle ?? '', 40) }}</td>
      <td>{{ \Illuminate\Support\Str::limit($s->link ?? '-', 30) }}</td>
      <td>{{ $s->sort_order }}</td>
      <td><span class="badge badge-{{ $s->is_active ? 'gold' : 'line' }}">{{ $s->is_active ? 'فعال' : 'غیرفعال' }}</span></td>
      <td>
        <a href="{{ route('admin.sliders.edit', $s) }}">ویرایش</a>
        <form method="POST" action="{{ route('admin.sliders.destroy', $s) }}" style="display:inline" onsubmit="return confirm('از حذف اسلایدر مطمئن هستید؟')">
          @csrf @method('DELETE')
          <button class="btn btn-line">حذف</button>
        </form>
      </td>
    </tr>
    @endforeach
    </tbody>
  </table>
  {{ $sliders->links() }}
</div>
@endsection
