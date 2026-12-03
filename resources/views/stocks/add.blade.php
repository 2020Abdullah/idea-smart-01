@extends('layouts.app')

@section('css')
<style>
    .table input, .table select {
        width: 200px!important;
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
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('stocks.view', $store->id) }}">المخزن</a></li>
                    <li class="breadcrumb-item active">إضافة إذن جرد</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<section class="add-stock">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">إذن الجرد</h3>
        </div>
        <form action="{{ route('stock.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="table-items">
                    <div class="mb-2">
                        <button type="button" class="addItems btn btn-success">
                            <i data-feather='plus-circle'></i> 
                            <span>إضافة إذن جديد</span>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered product-table">
                            <thead>
                                <th>التصنيف</th>
                                <th>المنتج</th>
                                <th>الطول</th>
                                <th>العرض</th>
                                <th>الكمية</th>
                                <th>نوع الإذن</th>
                                <th>حذف</th>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-success">حفظ</button>
            </div>
        </form>
    </div>
</section>
@endsection

@section('js')
<script>
    let initialData = @json($data);
</script>
<script>
function addRow(data = {}) {
    let index = $('.product-item').length;

    let newRow = `
        <tr class="product-item">
            <td>
                <input type="hidden" class="form-control category_id"
                    name="items[${index}][category_id]"
                    value="${data.category?.id ?? ''}" readonly />

                <input type="text" class="form-control category_name"
                    value="${data.category?.name ?? ''}" readonly />
            </td>

            <td>
                <input type="hidden" class="form-control product_id"
                    name="items[${index}][product_id]"
                    value="${data.product?.id ?? ''}" readonly />

                <input type="text" class="form-control product_name"
                    value="${data.product?.name ?? ''}" readonly />
            </td>

            <td>
                <input type="text" class="form-control length"
                    name="items[${index}][length]"
                    value="${data.length ?? ''}" readonly />
            </td>

            <td>
                <input type="text" class="form-control size"
                    name="items[${index}][size]"
                    value="${data.size ?? ''}" readonly />
            </td>

            <td>
                <input type="text" class="form-control quantity"
                    name="items[${index}][quantity]" />
            </td>

            <td>
                <select class="form-select type"
                    name="items[${index}][movement_source]">
                    <option value="inventory_surplus">إذن فائض جرد</option>
                    <option value="inventory_shortage">إذن عجز جرد</option>
                </select>
            </td>

            <td>
                <button type="button" class="btn btn-danger btn-sm remove-row">
                    <i data-feather='trash-2'></i>
                </button>
            </td>
        </tr>
    `;

    $('.product-table tbody').append(newRow);
    feather.replace();
}

function removeRow(row){
    row.closest('tr').remove();
    feather.replace();
}

$(document).on('click', '.addItems', function () {
    if (initialData.category || initialData.product) {
        addRow(initialData);
    }
});

$(document).on('click', '.remove-row', function () {
    const row = $(this).closest('tr');
    removeRow(row);
});

</script>
@endsection
