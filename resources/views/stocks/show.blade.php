@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">حركات المخزن</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('stocks.view', $store->id) }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="#">حركات الصنف</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col">
                 <div class="card-balance">
                    <h3>الكمية المتاحة</h3>
                    @php 
                        // إجمالي الحركات
                        $in = $stock->movements->where('type', 'in')->sum('quantity');
                        $out = $stock->movements->where('type', 'out')->sum('quantity');
                
                        // المتبقي
                        $remaining = $in - $out;
                
                        if ($stock->unit->symbol === 'g' || $stock->unit->symbol === 'k') {
                            // مخزن بالجرام → نعرض بالكيلو
                            $display_qty = $remaining / 1000;
                            $unit_label = 'كجم';
                
                            // لو أقرب لعدد صحيح → بدون فواصل عشرية
                            $display_qty = fmod($display_qty, 1) == 0
                                ? number_format($display_qty, 0)
                                : number_format($display_qty, 1);
                
                        } elseif ($stock->unit->symbol === 'cm' || $stock->unit->symbol === 'm') {
                            // مخزن بالمتر → نعرض بالمتر
                            $display_qty = $remaining;
                            $unit_label = 'متر';
                
                            $display_qty = fmod($display_qty, 1) == 0
                                ? number_format($display_qty, 0)
                                : number_format($display_qty, 2);
                
                        } else {
                            // وحدات أخرى (قطعة / علبة ...)
                            $display_qty = $remaining;
                            $unit_label = $stock->unit->name;
                
                            $display_qty = fmod($display_qty, 1) == 0
                                ? number_format($display_qty, 0)
                                : number_format($display_qty, 2);
                        }
                    @endphp 
                
                    <h4>{{ $display_qty }} {{ $unit_label }}</h4>                    
                </div>


                </div>
            </div>
        </div>
    </div>
    <section class="storeHouse">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">حركات الصنف {{ $stock->product->name }}</h3>
            </div>
            <div class="card-body">
                <form action="#" id="searchForm" method="POST">
                    @csrf
                    <input type="hidden" name="stock_id" value="{{ $stock->id }}">
                    <div class="row">
                        <div class="col-md-3 mb-1">
                            <label class="form-label">من</label>
                            <input type="date" class="form-control start_date" name="start_date" placeholder="YYY-MMM-DDD">
                        </div>
                        <div class="col-md-3 mb-1">
                            <label class="form-label">إلي</label>
                            <input type="date" class="form-control end_date" name="end_date" placeholder="YYY-MMM-DDD">
                        </div>
                        <div class="col-md-5 mb-1">
                            <label class="form-label">نوع الحركة</label>
                            <select name="moveType" class="form-select">
                                <option value="">اختر ...</option>
                                <option value="in">وارد</option>
                                <option value="out">صادر</option>
                            </select>
                        </div>
                        <div class="col-md-1 mb-1">
                            <button type="submit" class="btn btn-outline-success waves-effect mt-2">بحث</button>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                    @include('stocks.transaction_table')
                </div>
            </div>
            <div class="card-footer">
                {{ $stock_movments->links() }}
            </div>
        </div>
    </section>
@endsection

@section('js')
<script>
    $(document).ready(function(){
        // filter search 
        $(document).on('submit', '#searchForm', function(e){
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: "{{ route('transction.filter') }}",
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