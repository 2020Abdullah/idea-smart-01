@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">قائمة الأسعار</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">قائمة الأسعار</a>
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
        @if (isset($customer))
            <h3 class="card-title">قائمة أسعار العميل : {{ $customer->name }}</h3>
        @else
            <h3 class="card-title">قائمة اسعار العملاء</h3>
        @endif
        @if (isset($customer))
            <div class="card-action">
                <a href="{{ route('customer.price.add', $customer->id) }}" class="btn btn-info waves-effect waves-float waves-light">
                    <i data-feather='check-circle'></i>
                    <span>إضافة أصناف جديدة للعميل</span>
                </a>
            </div>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        @if (!isset($customer))
                            <th>اسم العميل</th>
                        @endif
                        <th>التصنيف</th>
                        <th>المنتج</th>
                        <th>سعر التكلفة</th>
                        <th>سعر البيع</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list_price as $price)
                        <tr class="price-item">
                            @if (!isset($customer))
                                <td>{{ $price->customer?->name ?? '-' }}</td>
                            @endif
                            <td>{{ $price->category?->name ?? '-' }}</td>
                            <td>{{ $price->product?->name ?? '-' }}</td>
                            <td>
                                <input type="text" class="form-control price_cost"  data-id="{{ $price->id }}" name="price_cost" value="{{ number_format($price->price_cost, 2) }}" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control price_sale"  data-id="{{ $price->id }}" name="price_sale" value="{{ number_format($price->price_sale, 2) }}" readonly>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary editprice">تعديل السعر</button>
                            </td>
                        </tr>
                        @empty
                        <tr class="text-center">
                            <td colspan="5">لا يوجد أسعار مسجلة</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>            
        </div>
    </div>
    <div class="card-footer">
        {{ $list_price->links() }}
    </div>
</div>

@endsection

@section('js')
<script>
$(function () {
    // عند الضغط على تعديل
    $(document).on('click', '.editprice', function (e) {
        e.preventDefault();
        const row = $(this).closest('tr');
        const priceInput = row.find('.price_sale');
        const oldValue = priceInput.val();

        priceInput.prop('readonly', false).focus();
        $(this).removeClass('editprice btn-primary')
               .addClass('saveprice btn-success')
               .text('حفظ');

        // إضافة زر إلغاء
        if (row.find('.cancelprice').length === 0) {
            row.find('td:last').append(`
                <button type="button" class="btn btn-sm btn-secondary cancelprice">إلغاء</button>
            `);
        }

        // عند الضغط Enter
        priceInput.off('keypress').on('keypress', function (e) {
            if (e.which === 13) {
                row.find('.saveprice').trigger('click');
            }
        });

        // زر الإلغاء
        row.find('.cancelprice').off('click').on('click', function () {
            priceInput.val(oldValue).prop('readonly', true);
            row.find('.saveprice').removeClass('saveprice btn-success')
                                  .addClass('editprice btn-primary')
                                  .text('تعديل السعر');
            $(this).remove();
        });
    });

    // عند الضغط على حفظ
    $(document).on('click', '.saveprice', function (e) {
        e.preventDefault();
        const row = $(this).closest('tr');
        const priceInput = row.find('.price_sale');
        const newPrice = priceInput.val();
        const id = priceInput.data('id');
        const btn = $(this);

        $.ajax({
            url: "{{ route('customer.price.update') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                price_sale: newPrice,
            },
            success: function (response) {
                if (response.status) {
                    priceInput.val(response.price_sale).prop('readonly', true);
                    btn.removeClass('saveprice btn-success')
                    .addClass('editprice btn-primary')
                    .text('تعديل السعر');
                    row.find('.cancelprice').remove();
                    toastr.success(response.message);
                } else {
                    toastr.error('حدث خطأ في التحديث');
                }
            },
            error: function(xhr){
                console.log(xhr);
            }
        });

    });
});

</script>
@endsection