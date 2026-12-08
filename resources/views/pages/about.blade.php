@extends('layouts.app')
@section('title','درباره ما — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">هویت برند</span><h1>درباره DRIKANA</h1><p>اصالت، ظرافت و اعتماد در هر قطعه</p></div></div>
  <div class="cms-content"><p>{{ $content }}</p></div>
</div>
@endsection
