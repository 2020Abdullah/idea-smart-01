@extends('layouts.app')

@section('css')
<style>
    .storeHouse .card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
</style>
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">مخزن رئيسي</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="#">ستوك المخزن</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<section class="storeHouse">
    <div class="row">
        @foreach ($stores as $store)
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-header">
                        @if ($store->name === 'مخزن التوريدات')
                            <img class="img-fluid" src="{{ asset('assets/images/icons/toridate.png') }}" alt="img">                    
                        @else     
                            <img class="img-fluid" src="{{ asset('assets/images/icons/la7amat.jpg') }}" alt="img">                    
                        @endif
                    </div>
                    <div class="card-body">
                        <h3>{{ $store->name }}</h3>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('stocks.view', $store->id) }}" class="w-100 btn btn-primary">ادخل المخزن</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
