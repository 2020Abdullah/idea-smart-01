@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">صفحة الجرد</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">صفحة إنشاء جرد جديد</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- show all errors -->
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <div class="alert alert-danger">
            <div class="alert-body">
                <span>{{$error}}</span>
            </div>
        </div>
    @endforeach
@endif
<div class="card">
    <div class="card-header">
        <h3 class="card-title">معلومات الجرد</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <div class="mb-1">
                    <label class="form-label">تاريخ الجرد</label>
                    <input type="date" class="form-control dateForm" placeholder="تاريخ الجرد">
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-1">
                    <label class="form-label">اختر المخزن</label>
                    <select name="store_type" class="form-select store_type">
                        <option value="" selected>-- اختر المخزن --</option>
                        @foreach ($store_list as $store)
                            <option value="{{ $store->id }}">{{ $store->name }}</option>                            
                        @endforeach
                    </select>
                </div>
            </div>                
            <div class="col-md-3">
                <div class="mb-1">
                    <label class="form-label">الصنف</label>
                    <select name="cate_type" class="form-select cate_type" disabled>
                        <option value="" selected>-- اختر المخزن اولاً --</option>
                    </select>
                </div>
            </div>                
            <div class="col-md-3">
                <div class="mt-2">
                    <button type="button" class="btn btn-primary getData">عرض المخزون</button>
                </div>
            </div>                
        </div>
    </div>
</div>
<form action="#" method="POST">
    @csrf
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">المنتجات والأصناف</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-products">
                    <thead>
                        <tr>
                            <th>المخزن</th>
                            <th>الصنف</th>
                            <th>العرض</th>
                            <th>وحدة القياس</th>
                            <th>الكمية في النظام</th>
                            <th>الكمية الدفترية (الكمية الفعلية)</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>        
            </div>
            <div class="mt-1">
                <label class="form-label">ملاحظات (اختيارى)</label>
                <textarea class="form-control note" cols="5" rows="5" placeholder="ملاحظات أثناء الجرد ..."></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-success saveBtn" disabled>حفظ الجرد</button>
        </div>
    </div>
</form>

@endsection

@section('js')
<script>
$(function(){


    // active ajax 
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('change', '.store_type' ,function(e){
        $.ajax({
            url: "{{ route('getCateByStore') }}",
            method: 'POST',
            data: {
                store_id: $(".store_type").val(),
            },
            beforeSend: function () {
                $('#loading-excute').fadeIn(500);
            },
            success: function (response) {     
                $(".cate_type").empty();
                $(".cate_type").append(`<option value="">اختر تصنيف</option>`);

                response.data.forEach(item => {

                    $(".cate_type").append(`
                        <option value="${item.category.id}">
                            ${item.category.full_path}
                        </option>
                    `);

                });

                $(".cate_type").prop('disabled', false);

                $('.cate_type').select2({
                    dir: "rtl",
                });
            },
            error: function(xhr){
                console.log(xhr);
            },
            complete: function(){
                $('#loading-excute').fadeOut(500);
                feather.replace();
            }
        });
    });

    $(document).on('click', '.getData' ,function(e){
        let store_type = $(".store_type").val();
        if(!store_type){
            e.preventDefault();
            toastr.error("تأكد من اختيار المخزن المراد جرده !");
            return
        }
        $.ajax({
            url: "{{ route('getDataStocks') }}",
            method: 'POST',
            data: {
                store_id: $(".store_type").val(),
                cate_id: $(".cate_type").val(),
            },
            beforeSend: function () {
                $('#loading-excute').fadeIn(500);
            },
            success: function (response) {     
                let tbody = $(".table-products tbody");

                tbody.empty();

                response.data.forEach(stock => {

                    let quantity =
                        (parseFloat(stock.total_in) || 0) -
                        (parseFloat(stock.total_out) || 0);
                    let sizeText = 'لا يوجد';

                    if (stock.unit && stock.unit.name === 'سنتيمتر') {
                        sizeText = `${stock.size} سم`;
                    }

                    tbody.append(`
                        <tr>
                            <input type="hidden" class="stock_id" value="${stock.id}" /> 
                            <td>${$(".store_type option:selected").text()}</td>

                            <td>${stock.category ? stock.category.full_path + '/ ' + stock.product.name : ''}</td>

                            <td>${sizeText}</td>

                            <td>${stock.unit ? stock.unit.name : ''}</td>

                            <td class="system_qty">${quantity}</td>

                            <td>
                                <input type="number"
                                    class="form-control actual_qty"
                                    value="${quantity}">
                            </td>
                        </tr>
                    `);
                });
                $(".saveBtn").attr('disabled', false);

            },
            error: function(xhr){
                console.log(xhr);
            },
            complete: function(){
                $('#loading-excute').fadeOut(500);
                feather.replace();
            }
        });

    });
    
    $(document).on('click', '.saveBtn', function (e) {
        e.preventDefault();

        let items = [];

        $(".table-products tbody tr").each(function () {

            items.push({
                stock_id: $(this).find(".stock_id").val(),
                system_qty: $(this).find(".system_qty").text(),
                actual_qty: $(this).find(".actual_qty").val()
            });

        });

        $.ajax({
            url: "{{ route('saveAdjustment') }}",
            method: 'POST',
            data: {
                store_id: $(".store_type").val(),
                date: $(".dateForm").val(),
                note: $(".note").val(),
                items: items
            },
            beforeSend: function () {
                $('#loading-excute').fadeIn(500);
            },

            success: function (response) {
                toastr.success(response.message);

                setTimeout(function () {
                    window.location.href = "{{ route('adjustment.view') }}";
                }, 1000);
            },

            error: function (xhr) {
                console.log(xhr);
            },

            complete: function () {
                $('#loading-excute').fadeOut(500);
            }
        });

    });

});
</script>
@endsection