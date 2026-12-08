@extends('layouts.app')
@section('title','داشبورد — DRIKANA')
@section('content')
<h1>داشبورد {{ $user->name }}</h1>
<div class="grid">
  <div class="card"><strong>نقش‌ها:</strong> @foreach($user->roles as $r)<span class="badge">{{ $r->name }}</span> @endforeach</div>
  <div class="card"><strong>مجوزها:</strong> {{ $permissions === ['*'] ? 'دسترسی کامل (مدیر کل)' : (implode('، ', $permissions) ?: '—') }}</div>
  <div class="card"><strong>وضعیت:</strong> {{ $user->status }} · {{ $user->user_type }}</div>
</div>
@endsection
