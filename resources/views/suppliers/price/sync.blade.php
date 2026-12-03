@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">ربط التصنيفات بالمورد</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('supplier.price.map', ['supplier_id' => $supplier->id]) }}">قائمة السعر</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">ربط التصنيفات بالمورد</a>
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
        <h3 class="card-title">تصنيفات المورد {{ $supplier->name }}</h3>
        <div class="card-action">
            <button type="button" class="addItems btn btn-success waves-effect waves-float waves-light">
                إضافة تصنيف جديد للمورد 
            </button>
        </div>
    </div>
    <form action="{{ route('supplier.price.sync') }}" id="formSubmit" method="POST">
        @csrf
        <input type="hidden" value="{{ $supplier->id }}" name="supplier_id">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-items">
                    <thead>
                        <tr>
                            <th>التصنيف</th>
                            <th>المنتج</th>
                            <th>الوحدة</th>
                            <th>سعر الوحدة</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>            
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" disabled class="btnSubmit btn btn-success waves-effect waves-float waves-light">
                حفظ البيانات 
            </button>
        </div>
    </form>
</div>

@endsection

@section('js')
<script>
    $(function(){
         // دالة لإنشاء صف جديد
        function addPriceRow() {

            let index = $('.price-item').length;

            let newRow = `
                <tr class="price-item">
                    <td>
                        <select class="select2 categorySelect" name="prices[${index}][category_id]">
                            <option value="">جاري التحميل...</option>
                        </select>
                    </td>
                    <td>
                        <select class="select2 productSelect" name="prices[${index}][product_id]">
                            <option value="">جارى التحميل ...</option>
                        </select>
                    </td>
                    <td>
                        <select class="select2 unitSelect" name="prices[${index}][unit]">
                            <option value="">جاري التحميل...</option>
                        </select>
                    </td> 
                    <td>
                        <input type="number" class="form-control" name="prices[${index}][price]" />
                    </td> 
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-row">
                            <i data-feather='trash-2'></i>
                        </button>
                    </td>
                </tr>
            `;

            $('.table-responsive tbody').append(newRow);

            if(index >= 0){
                $(".btnSubmit").prop('disabled', false);
            }
            else {
                $(".btnSubmit").prop('disabled', true);
            }

            feather.replace();

            const lastCategorySelect = $('.categorySelect').last();
            const lastUnitSelect = $('.unitSelect').last();

            // جلب التصنيفات
            $.get('{{ route("getAllHierarchicalCategories") }}', function(response) {
                if (response.status) {
                    lastCategorySelect.empty().append(`<option value="">اختر تصنيف</option>`);
                    response.data.forEach(item => {
                        lastCategorySelect.append(`<option value="${item.id}">${item.full_path}</option>`);
                    });
                }
            });

            // جلب الوحدات
            $.get('{{ route("getUnits") }}', function(response) {
                if (response.status) {
                    lastUnitSelect.empty().append(`<option value="">اختر الوحدة</option>`);
                    response.data.forEach(item => {
                        lastUnitSelect.append(`<option value="${item.name}">${item.name}</option>`);
                    });
                } else {
                    lastUnitSelect.html('<option>حدث خطأ في جلب الوحدات</option>');
                }
            });

            // تفعيل select2
            $('.table-responsive tbody .select2').select2({
                dir: "rtl",
                width: '200px'
            });
        }

        // عشان نمنع تكرار نفس الحدث كل مرة
        $(document).off('click', '.addItems').on('click', '.addItems', function (e) {
            e.preventDefault();
            addPriceRow();
        });

        // عند اختيار تصنيف، جلب المنتجات
        $(document).on('change', '.categorySelect' ,function() {
            const categoryId = $(this).val();
            const row = $(this).closest('tr');
            const select = row.find('.productSelect');

            if (categoryId) {
                $.ajax({
                    url: '{{ route("getProducts") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        category_id: categoryId
                    },
                    success: function(response) {
                        select.empty().append(`<option value="">اختر منتج</option>`);
                        response.data.forEach(item => {
                            select.append(`<option value="${item.id}">${item.name}</option>`);
                        });
                    }
                });
            }
            else {
                select.empty().append(`<option value="">اختر منتج</option>`);
            }
        });

        // حذف الصف
        $(document).on('click', '.remove-row', function () {
            $(this).closest('tr').remove();

            let index = $('.price-item').length;

            feather.replace();

            if(index == 0){
                $(".btnSubmit").prop('disabled', true);
            }
        });
    })
</script>
@endsection