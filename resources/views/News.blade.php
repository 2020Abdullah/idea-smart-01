@extends('layouts.app')

@section('css')
<style>
.card.border-primary {
    background-color: #f8f9ff;
}

</style>
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">صفحة تحديثات البرنامج</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">الإشعارات</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    @forelse($news as $key => $item)
        <div class="col-md-6 col-lg-4">
            <div class="card mb-2 
                {{ $item['is_read'] == false ? 'border-primary shadow-sm' : '' }}">

                <div class="card-body">
                    {{-- العنوان --}}
                    <h4 class="card-title">
                        {{ $item['title'] }}

                        @if($item['is_read'] == false)
                            <span class="badge bg-primary ms-1">جديد</span>
                        @endif
                    </h4>

                    {{-- الوصف --}}
                    <div class="card-text mt-1">
                        {!! $item['info'] !!}
                    </div>

                    <hr>

                    {{-- معلومات إضافية --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i data-feather="calendar"></i>
                            {{ $item['date'] }}
                        </small>

                        <a href="{{ route('news.read', $key) }}"
                           class="btn btn-sm btn-outline-primary">
                            تعليم كمقروء
                        </a>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center">
            <div class="alert alert-info">
                لا توجد إشعارات حتى الآن
            </div>
        </div>
    @endforelse
</div>
@endsection