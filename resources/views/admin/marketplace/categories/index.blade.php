@extends('layouts.app')
@section('title','دسته‌بندی کالاها — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">کاتالوگ کالا</span><h1>دسته‌بندی کالاها</h1><p>مدیریت دسته‌های اصلی و زیرمجموعه‌های طلا و جواهر</p></div><a class="btn btn-gold" href="{{ route('marketplace.categories.create') }}">＋ دسته جدید</a></div>
  <div class="table-card"><div class="table-responsive"><table><thead><tr><th>تصویر</th><th>نام دسته</th><th>اسلاگ</th><th>ترتیب</th><th>وضعیت</th><th>تعداد محصول</th><th>عملیات</th></tr></thead><tbody>
  @forelse($categories as $category)
  <tr><td><img class="category-admin-image" src="{{ $category->imageUrl() }}" alt="{{ $category->name }}"></td><td><strong>{{ $category->parent ? $category->parent->name.' / ' : '' }}{{ $category->name }}</strong></td><td>{{ $category->slug }}</td><td>{{ $category->sort_order }}</td><td><span class="status-chip {{ $category->is_active?'success':'neutral' }}">{{ $category->is_active?'فعال':'غیرفعال' }}</span></td><td>{{ $category->products_count }}</td><td><div class="table-actions"><a class="action-btn" href="{{ route('marketplace.categories.edit',$category) }}">ویرایش</a><form method="POST" action="{{ route('marketplace.categories.destroy',$category) }}" onsubmit="return confirm('دسته حذف شود؟')">@csrf @method('DELETE')<button class="action-btn danger">حذف</button></form></div></td></tr>
  @empty
  <tr><td colspan="7"><div class="empty-state"><strong>دسته‌ای ثبت نشده است</strong></div></td></tr>
  @endforelse
  </tbody></table></div></div>{{ $categories->links() }}
</div>
@endsection
