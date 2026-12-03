@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css-rtl/flatpickr.min.css') }}">
<style>
    .product-item .select2, .product-item input {
        min-width: 150px;
    }
    .select2-selection.is-invalid {
        border: 1px solid #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220,53,69,.25);
    }
</style>
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">تعديل إذن الإستلام ({{$good->code}})</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="#">الإذون الإستلام</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">إضافة إذن استلام بضاعة</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">تعديل الإذن ({{ $good->code }})</h3>
    </div>
    <form action="{{ route('good.update') }}" id="formSubmit" method="POST">
        @csrf
        <div class="card-body">
            <div class="mb-1">
                <label class="form-label">نوع الإذن</label>
                <select name="related_type" class="form-select related_type">
                    <option value="">-- اختر --</option>
                    <option value="supplier" {{ $good->related_type == App\Models\Supplier::class ? 'selected' : '' }}>مورد</option>
                    <option value="customer" {{ $good->related_type == App\Models\Customer::class ? 'selected' : '' }}>عميل</option>
                </select>
            </div>
            <div class="mb-1">
                <label class="form-label">المورد / العميل</label>
                <select name="related_id" class="select2 related_id" required>

                    <option value="">-- اختر --</option>

                    @if($good->related)
                        <option value="{{ $good->related->id }}" selected>
                            {{ $good->related->name }}
                        </option>
                    @endif

                </select>
            </div>
            <div class="mb-1">
                <label class="form-label">تاريخ الإذن</label>
                <input type="text" class="form-control dateForm" placeholder="تاريخ الإذن" name="date" value="{{ $good->date }}" required>
            </div>
            <div class="mb-1">
                <label class="form-label">كود الفاتورة</label>
                <div class="input-group">
                    <select name="invoice_code" class="select2 invoice_code" required>
                        <option value="">-- اختر --</option>

                        @foreach ($invoice_list as $inv)

                            <option value="{{ $inv->invoice_code ?? $inv->code }}"
                                @if($good->invoiceable && $good->invoiceable->id == $inv->id) selected @endif>
                                
                                {{ $inv->invoice_code ?? $inv->code }}

                            </option>

                        @endforeach
                    </select>
                    <button type="button" class="btn btn-outline-primary btn-sm getItems flex-grow-1">جلب الأصناف</button>
                </div>
            </div>
            <div class="mb-1">
                <div class="table-responsive">
                    <table class="table table-bordered items-table">
                        <thead>
                            <tr>
                                <th>التصنيف</th>
                                <th>المنتج</th>
                                <th>العرض</th>
                                <th>الكمية</th>
                                <th>الكمية المستلمة فعلياً</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($good->items as $index => $item)
                                <tr class="product-item">
                                    <td>
                                        <input type="hidden" name="items[{{$index}}][category_id]" value="{{$item->product->category->id}}">
                                        <input type="text" class="form-control" value="{{$item->product->category->name}}" readonly>
                                    </td>

                                    <td>
                                        <input type="hidden" name="items[{{$index}}][product_id]" value="{{$item->product_id}}">
                                        <input type="text" class="form-control" value="{{$item->product->name}}" readonly>
                                    </td>

                                    <td>
                                        <input type="text" class="form-control" name="items[{{$index}}][size]" value="{{$item->size}}" readonly>
                                    </td>

                                    <td>
                                        <input type="text" class="form-control" name="items[{{$index}}][invoice_qty]" value="{{$item->invoice_qty}}" readonly>
                                    </td>

                                    <td>
                                        <input type="text" class="form-control" name="items[{{$index}}][received_qty]" value="{{$item->received_qty}}">
                                    </td>

                                    <td>
                                        <input type="text" class="form-control" name="items[{{$index}}][notes]" value="{{$item->notes}}">
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-relief-success btnSubmit">حفظ الإذن</button>
        </div>
    </form>
</div>

@endsection

@section('js')
<script src="{{ asset('assets/js/flatpickr.js') }}"></script>
<script>
$(function(){

    flatpickr(".dateForm", {
        dateFormat: "Y-m-d",
    });

    function isMobile() {
        return $(window).width() < 768;
    }

    // عند اختيار نوع الإذن يغير اسم الطرف

    $(document).on('change', '.related_type' ,function(){

        let type = $(this).val();

        $.ajax({
            url: "{{ route('getRelatedList') }}",
            method: "POST",
            data:{
                _token: "{{ csrf_token() }}",
                type: type
            },
            success:function(res){

                let select = $('.related_id');
                select.empty();
                select.append(`<option value="">-- اختر --</option>`);

                res.data.forEach(function(item){
                    select.append(`<option value="${item.id}">${item.name}</option>`);
                });

            }
        });

    });

    // عند اختيار نوع الإذن يجلب كل اكواد الفواتير الخاصة به

    $(document).on('change', '.related_id' ,function(){

        let related_type = $(".related_type").val();
        let related_id = $(this).val();

        $.ajax({
            url: "{{ route('getInvList') }}",
            method: "POST",
            data:{
                _token: "{{ csrf_token() }}",
                related_type: related_type,
                related_id: related_id,
            },
            success:function(res){

                console.log(res);

                let select = $('.invoice_code');
                select.empty();
                select.append(`<option value="">-- اختر --</option>`);

                if(related_type === 'supplier'){
                    res.data.forEach(function(item){
                        item.invoices.forEach(function(inv){
                            select.append(`<option value="${inv.invoice_code}">${inv.invoice_code}</option>`);
                        })
                    });
                }
                else {
                    res.data.forEach(function(item){
                        item.invoices.forEach(function(inv){
                            select.append(`<option value="${inv.code}">${inv.code}</option>`);
                        })
                    });
                }
            }
        });

    });

    // جلب أصناف الفاتورة المختارة

    $(document).on('click', '.getItems', function(e){
        let code = $('.invoice_code').val();
        let type = $('.related_type').val();

        if (!code || !type) return;

        $.ajax({
            url: "{{ route('getItemByInvCode') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                code: code,
                type: type,
            },
            beforeSend: function () {
                $('#loading-excute').fadeIn(500);
            },
            success: function (response) {

                let invoice = response;

                console.log(invoice)

                let tbody = $('.items-table tbody');
                tbody.empty();

                invoice.data.items.forEach(function (item, index) {

                    let row = `
                        <tr class="product-item">
                            <td>
                                <input type="hidden" class="form-control category_id" name="items[${index}][category_id]" value="${item.category_id}">
                                <input type="text" class="form-control category_name" value="${item.category}" readonly>
                            </td>
                            <td>
                                <input type="hidden" class="form-control product_id" name="items[${index}][product_id]" value="${item.product_id}">
                                <input type="text" class="form-control product_name" value="${item.product_name}" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control size" name="items[${index}][size]" value="${item.size}" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control invoice_qty" name="items[${index}][invoice_qty]" value="${item.quantity}" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control received_qty" name="items[${index}][received_qty]" value="${item.quantity}">
                            </td>
                            <td>
                                <input type="text" class="form-control notes" name="items[${index}][notes]" value="">
                            </td>
                        </tr>
                    `;

                    tbody.append(row);

                    index++;
                });

            },
            error: function(xhr){
                console.log(xhr)
            },
            complete: function(){
                $('#loading-excute').fadeOut(500);
                feather.replace();
            }
        });
    })

    $(document).on('submit', '#formSubmit', function(e){
        let table_items = $('.items-table .product-item');
        let date = $('.date');
        let related_id = $('.related_id');
        let related_type = $('.related_type');
        if(table_items.length === 0){
            e.preventDefault();
            toastr.error("تأكد من عمل جلب أصناف الفاتورة");
            return
        }
        if(!date.val()){
            e.preventDefault();
            toastr.error("تأكد من إدخال تاريخ الإذن");
            return
        }
        if(!related_id.val() || related_type.val()){
            e.preventDefault();
            toastr.error("تأكد من اختيار الجهة مورد أم عميل");
            return
        }
    })
})

</script>
<script>
    $('.select2').select2({
       dir: "rtl",
       width: '100%'
   });
    $('.invoice_code').select2({
       dir: "rtl",
       width: '90%'
   });
</script>
@endsection