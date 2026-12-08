@extends('layouts.app')
@section('title','محصولات — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">فروشگاه و انبار</span><h1>محصولات</h1><p>ثبت، مشاهده، ویرایش و مدیریت تمام محصولات طلا و جواهر</p></div><a class="btn btn-gold" href="{{ route('marketplace.products.create') }}">＋ محصول جدید</a></div>
  <div class="table-card"><div class="table-responsive"><table><thead><tr><th>محصول</th><th>دسته</th><th>فروشگاه</th><th>عیار / وزن</th><th>وضعیت</th><th>عملیات</th></tr></thead><tbody>
  @forelse($products as $p)
    <tr>
      <td><strong>{{ $p->title }}</strong><small>{{ $p->sku ?: $p->slug }}</small></td>
      <td>{{ $p->category?->parent ? $p->category->parent->name.' / ' : '' }}{{ $p->category?->name ?? '—' }}</td><td>{{ $p->store?->name ?? '—' }}</td>
      <td>{{ $p->karat }} عیار · {{ $p->weight }} گرم</td>
      <td><span class="status-chip {{ $p->status==='published'?'success':'neutral' }}">{{ $p->status==='published'?'منتشرشده':'پیش‌نویس' }}</span></td>
      <td><div class="table-actions"><a class="action-btn" href="{{ route('marketplace.products.show',$p) }}">مشاهده</a><a class="action-btn" href="{{ route('marketplace.products.edit',$p) }}">ویرایش</a><form method="POST" action="{{ route('marketplace.products.destroy',$p) }}" onsubmit="return confirm('محصول حذف شود؟')">@csrf @method('DELETE')<button class="action-btn danger" type="submit">حذف</button></form></div></td>
    </tr>
  @empty
    <tr><td colspan="6"><div class="empty-state"><strong>محصولی ثبت نشده است</strong><span>برای شروع یک محصول جدید ایجاد کنید.</span></div></td></tr>
  @endforelse
  </tbody></table></div></div>
  {{ $products->links() }}
</div>
@endsection
