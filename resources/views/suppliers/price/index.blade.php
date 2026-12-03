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
        @if (isset($supplier))
            <h3 class="card-title">قائمة أسعار المورد : {{ $supplier->name }}</h3>
        @else
            <h3 class="card-title">قائمة اسعار الموردين</h3>
        @endif
        @if (isset($supplier))
            <div class="card-action">
                <a href="{{ route('supplier.price.add', $supplier->id) }}" class="btn btn-info waves-effect waves-float waves-light">
                    <i data-feather='check-circle'></i>
                    <span>إضافة أصناف جديدة للمورد</span>
                </a>
            </div>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        @if (!isset($supplier))
                            <th>اسم المورد</th>
                        @endif
                        <th>التصنيف</th>
                        <th>المنتج</th>
                        <th>السعر</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list_price as $price)
                        <tr class="price-item">
                            @if (!isset($supplier))
                                <td>{{ $price->supplier?->name ?? '-' }}</td>
                            @endif
                            <td>{{ $price->category?->name ?? '-' }}</td>
                            <td>{{ $price->product?->name ?? '-' }}</td>
                            <td>
                                <input type="text" class="form-control price"  data-id="{{ $price->id }}" name="price" value="{{ number_format($price->price, 2) }}" readonly>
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
        const priceInput = row.find('.price');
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
        const priceInput = row.find('.price');
        const newPrice = priceInput.val();
        const id = priceInput.data('id');
        const btn = $(this);

        $.ajax({
            url: "{{ route('supplier.price.update') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                price: newPrice
            },
            success: function (response) {
                if (response.status) {
                    priceInput.val(response.price).prop('readonly', true);
                    btn.removeClass('saveprice btn-success')
                       .addClass('editprice btn-primary')
                       .text('تعديل السعر');
                    row.find('.cancelprice').remove();
                    toastr.success(response.message)
                } else {
                    alert('حدث خطأ في التحديث');
                }
            }
        });
    });
});

</script>
@endsection