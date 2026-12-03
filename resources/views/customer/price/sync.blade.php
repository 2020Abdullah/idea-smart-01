@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">ربط التصنيفات بالعميل</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('customer.price.map', ['customer_id' => $customer->id]) }}">قائمة السعر</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">ربط التصنيفات بالعميل</a>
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
        <h3 class="card-title">تصنيفات العميل {{ $customer->name }}</h3>
        <div class="card-action">
            <button type="button" class="addItems btn btn-success waves-effect waves-float waves-light">
                إضافة تصنيف جديد للعميل 
            </button>
        </div>
    </div>
    <form action="{{ route('customer.price.sync') }}" id="formSubmit" method="POST">
        @csrf
        <input type="hidden" value="{{ $customer->id }}" name="customer_id">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-items">
                    <thead>
                        <tr>
                            <th>التصنيف</th>
                            <th>المنتج</th>
                            <th>سعر التكلفة</th>
                            <th>سعر البيع</th>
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
                        <input type="text" readonly class="form-control price_cost" name="prices[${index}][price_cost]" />
                    </td> 
                    <td>
                        <input type="number" class="form-control price_sell" name="prices[${index}][price_sale]" />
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

            // جلب التصنيفات
            $.get('{{ route("getAllHierarchicalCategories") }}', function(response) {
                if (response.status) {
                    lastCategorySelect.empty().append(`<option value="">اختر تصنيف</option>`);
                    response.data.forEach(item => {
                        lastCategorySelect.append(`<option value="${item.id}">${item.full_path}</option>`);
                    });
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

        $(document).on('change', '.productSelect', function() {
            const productId = $(this).val();
            const row = $(this).closest('tr');
            const categoryId = row.find('.categorySelect').val();
            const costInput = row.find('.price_cost');
            const selectedText = $(this).find("option:selected").text(); 

            if (productId && categoryId) {
                $.ajax({
                    url: '{{ route("getProductCost") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        category_id: categoryId,
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.status) {
                            costInput.val(response.data.cost_share ?? 0);
                        } else {
                            costInput.val('');
                            alert(response.message);
                        }
                    }
                });

            } else {
                costInput.val('');
                weldingInput.prop("readonly", true).val(0);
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

        $('#formSubmit').on('submit', function(e) {
            e.preventDefault(); // منع الإرسال الافتراضي

            let isValid = true;

            // مر على كل الصفوف
            $('.table-items .price-item').each(function() {
                let cost = parseFloat($(this).find('.price_cost').val()) || 0;  // سعر التكلفة
                let sell = parseFloat($(this).find('.price_sell').val()) || 0;  // سعر البيع

                if (sell <= cost) {
                    isValid = false;
                    toastr.error('سعر البيع يجب أن يكون أكبر من سعر التكلفة للمنتج');
                    return false; // يخرج من الـ each
                }
            });

            if (!isValid) {
                return; // يوقف التنفيذ
            }

            // لو كل شيء سليم → ابعت الفورم
            this.submit();
        });

    })
</script>
@endsection