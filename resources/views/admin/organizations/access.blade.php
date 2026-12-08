@extends('layouts.app')
@section('title','دسترسی بخش‌ای سازمان‌ها — DRIKANA')
@section('content')
<div class="card">
  <h2>🔐 مدیریت دسترسی‌های بخش‌ای سازمان‌ها</h2>
  <p>برای هر سازمان، مشخص کنید کدام بخش‌های سیستم را می‌تواند مشاهده/ویرایش/صادرات کند.</p>

  @foreach($organizations as $org)
  <div style="margin-bottom:2rem; border:1px solid #333; padding:1rem; border-radius:8px">
    <h3 style="margin-top:0">{{ $org->name }} <small>({{ $org->type }})</small></h3>
    <form method="POST" action="{{ route('admin.organizations.access.update', $org) }}">
      @csrf
      <table>
        <thead>
          <tr>
            <th>بخش</th>
            <th>مشاهده</th>
            <th>ویرایش</th>
            <th>صادرات</th>
            <th>وضعیت</th>
          </tr>
        </thead>
        <tbody>
        @php $access = []; @endphp
        @foreach($org->sectionAccess as $a) @php $access[$a->section] = $a; @endphp @endforeach
        @foreach($sections as $section => $label)
        <tr>
          <td>{{ $label }}</td>
          <td>
            <input type="checkbox" name="sections[{{ $section }}][can_view]" {{ (isset($access[$section]) && $access[$section]->can_view) ? 'checked' : '' }}>
          </td>
          <td>
            <input type="checkbox" name="sections[{{ $section }}][can_edit]" {{ (isset($access[$section]) && $access[$section]->can_edit) ? 'checked' : '' }}>
          </td>
          <td>
            <input type="checkbox" name="sections[{{ $section }}][can_export]" {{ (isset($access[$section]) && $access[$section]->can_export) ? 'checked' : '' }}>
          </td>
          <td>
            <select name="sections[{{ $section }}][status]">
              <option value="active" {{ (isset($access[$section]) && $access[$section]->status==='active') ? 'selected' : '' }}>فعال</option>
              <option value="suspended" {{ (isset($access[$section]) && $access[$section]->status==='suspended') ? 'selected' : '' }}>متوقف</option>
            </select>
          </td>
        </tr>
        @endforeach
        </tbody>
      </table>
      <button class="btn btn-gold" type="submit">ذخیره تنظیمات {{ $org->name }}</button>
    </form>
  </div>
  @endforeach
</div>
@endsection
