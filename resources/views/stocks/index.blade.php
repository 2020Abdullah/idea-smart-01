@extends('layouts.app')

@section('css')
<style>
    .card-balance {
        padding: 10px;
        box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
        text-align: center;
    }
    .card-balance h3 {
        padding: 10px;
    }
</style>
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">{{ $store->name }}</h2>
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
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">المخزون</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('stock.filter') }}" id="searchForm" method="POST">
                @csrf
                <input type="hidden" name="store_id" value="{{ $store->id }}">
                <div class="row">
                    <div class="col-md-4 mb-1">
                        <label class="form-label">من</label>
                        <input type="date" class="form-control start_date" name="start_date"
                               value="{{ $filters['start_date'] ?? '' }}">
                    </div>
                    <div class="col-md-4 mb-1">
                        <label class="form-label">إلى</label>
                        <input type="date" class="form-control end_date" name="end_date"
                               value="{{ $filters['end_date'] ?? '' }}">
                    </div>
                    <div class="col-md-4 mb-1">
                        <label class="form-label">التصنيف</label>
                        <select name="category_id" class="select2 form-select">
                            <option value="">اختر ...</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" 
                                    {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-1">
                        <label class="form-label">المنتج</label>
                        <select name="product_id" class="select2 form-select">
                            <option value="">اختر ...</option>
                            @foreach ($products as $prod)
                                <option value="{{ $prod->id }}" 
                                    {{ ($filters['product_id'] ?? '') == $prod->id ? 'selected' : '' }}>
                                    {{ $prod->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-1">
                        <label class="form-label">الطول</label>
                        <input type="text" class="form-control length" name="length">
                    </div>
                    <div class="col-md-4 mb-1">
                        <label class="form-label">العرض</label>
                        <input type="text" class="form-control size" name="size">
                    </div>
                    <div class="col-md-1 mb-1">
                        <button type="submit" class="btn btn-outline-success waves-effect mt-2">بحث</button>
                    </div>
                </div>
            </form>
            <div class="table-responsive">
                @include('stocks.stock_table')
            </div>
        </div>
        <div class="card-footer">
            {{ $stocks->links() }}
        </div>
    </div>
</section>
@endsection

@section('js')
<script>
     $(document).ready(function(){
        $('.select2').select2({
            dir: "rtl",
            width: '100%'
        });
        
        // filter search 
        $(document).on('submit', '#searchForm', function(e){
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: "{{ route('stock.filter') }}",
                method: 'POST',
                data: formData,
                beforeSend: function () {
                    $('#loading-excute').fadeIn(500);
                },
                success: function (response) {
                    $('.table-responsive').html(response);
                },
                error: function(xhr){
                    console.log(xhr);
                },
                complete: function(){
                    $('#loading-excute').fadeOut(500);
                    feather.replace();
                }
            });
        })
    })
</script>
@endsection
