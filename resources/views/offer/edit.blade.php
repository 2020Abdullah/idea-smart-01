@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css-rtl/flatpickr.min.css') }}">
<style>
    .product-item .select2, .product-item input {
        min-width: 150px;
    }
</style>
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">تعديل عرض السعر</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="#">عروض الأسعار</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">تعديل عرض السعر </a>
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
        <h3 class="card-title">تعديل عرض سعر للعميل ({{ $customer->name }})</h3>
    </div>
    <form action="{{ route('customer.offer.update') }}" id="formSubmit" method="POST">
        @csrf
        <input type="hidden" class="offer_id" name="offer_id" value="{{ $offer->id }}">
        <div class="card-body">
            <div class="mb-1">
                <label class="form-label">العميل</label>
                @if (isset($customer))
                    <input type="hidden" class="customer_id" name="customer_id" value="{{ $customer->id }}">
                    <input type="text" class="form-control" value="{{ $customer->name }}" readonly>
                @else
                    <select name="customer_id" class="form-select CustomerSelect" required>
                        <option value="">أختر العميل ...</option>
                        @foreach ($customer_list as $customer)
                            <option value="{{ $customer->id }}" 
                                {{ isset($offer) && $offer->customer_id == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="mb-1">
                <label class="form-label">تاريخ العرض</label>
                <input type="text" class="form-control dateForm" placeholder="تاريخ عرض السعر" name="date" value="{{ $offer->date }}">
            </div>
            <div class="mb-1">
                <label class="form-label">اسم الشركة *</label>
                <input type="text" class="form-control com_name" placeholder="ادخل اسم الشركة" name="com_name" value="{{ $offer->com_name }}">
            </div>
            <div class="mb-1">
                <label class="form-label">نوع الدفع *</label>
                <select name="payment_method" class="form-select payment_method">
                    <option value="">-- اختر --</option>
                    <option value="cash" {{ isset($offer) && $offer->payment_method == 'cash' ? 'selected' : '' }}>كاش</option>
                    <option value="credit" {{ isset($offer) && $offer->payment_method == 'credit' ? 'selected' : '' }}>آجل بشيك</option>
                </select>
            </div>
            <div class="mb-1">
                <label class="form-label">طريقة التسليم *</label>
                <select name="work_type" class="form-select work_type">
                    <option value="">-- اختر --</option>
                    <option value="تسليم مخازننا" {{ isset($offer) && $offer->work_type == 'تسليم مخازننا' ? 'selected' : '' }}>تسليم مخازننا</option>
                    <option value="تسليم الموقع" {{ isset($offer) && $offer->work_type == 'تسليم الموقع' ? 'selected' : '' }}>تسليم الموقع</option>
                </select>
            </div>
            <div class="mb-1">
                <label class="form-label">ضريبة القيمة المضافة *</label>
                <input type="number" class="form-control tex_rate" name="tex_rate" value="{{ $offer->tex_rate }}">
            </div>
            <div class="mb-1">
                <button type="button" class="addItems btn btn-primary">
                    <i data-feather='plus-circle'></i> 
                    <span>إضافة منتج جديد</span>
                </button>
            </div>
            <div class="mb-1">
                <div class="items-container"></div>
                <!-- عنصر مخفي لتخزين بيانات العناصر القديمة -->
                <input type="hidden" id="oldItemsData" value='@json($items)'>
            </div>
            <div class="mb-1">
                <input type="text" class="form-control final_total" placeholder="إجمالي العرض" name="final_total" value="{{ $offer->final_total }}" readonly />
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-relief-success btnSubmit">حفظ البيانات</button>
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

    function getCategory(){
        let categorySelect = $('.categorySelect').last();
        $.get('{{ route("getAllHierarchicalCategories") }}', function(response) {
            if (response.status) {
                categorySelect.empty().append(`<option value="">اختر تصنيف</option>`);
                response.data.forEach(item => {
                    categorySelect.append(`<option value="${item.id}">${item.full_path}</option>`);
                });
            } else {
                categorySelect.html('<option>حدث خطأ في جلب التصنيفات</option>');
            }
        });
    }

    $(document).on('change', '.categorySelect' ,function() {
            let categoryId = $(this).val();
            let productSelect = $('.productSelect').last();

            if (categoryId) {
                $.ajax({
                    url: '{{ route("getProducts") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        category_id: categoryId
                    },
                    success: function(response) {
                        productSelect.empty().append(`<option value="">اختر منتج</option>`);
                        response.data.forEach(item => {
                            productSelect.append(`<option value="${item.id}">${item.name}</option>`);
                        });
                    }
                });
            }
            else {
                select.empty().append(`<option value="">اختر منتج</option>`);
            }
    });

    function ensureDesktopTable() {
        if ($('.product-table').length === 0) {
            let table = `
                <div class="table-responsive">
                    <table class="table table-bordered product-table">
                        <thead>
                            <tr>
                                <th>التصنيف</th>
                                <th>المنتج</th>
                                <th>الطول</th>
                                <th>العرض</th>
                                <th>العدد</th>
                                <th>سعر الوحدة</th>
                                <th>الإجمالي</th>
                                <th>حذف</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>    
                </div>
            `;
            $('.items-container').html(table);
        }
    }

    function ensureMobileCards() {
        if ($('.mobile-items').length === 0) {
            $('.items-container').html(`<div class="mobile-items"></div>`);
        }
    }

    $(document).on('click', '.addItems', function () {

        let index = $('.product-item').length;

        // 🔹 موبايل
        if (isMobile()) {
            ensureMobileCards();

            let card = `
                <div class="card p-2 mb-2 product-item">
                    <div class="mb-1">
                        <label>التصنيف</label>
                        <select class="select2 categorySelect" name="items[${index}][category_id]"></select>
                    </div>

                    <div class="mb-1">
                        <label>المنتج</label>
                        <select class="select2 productSelect" name="items[${index}][product_id]"></select>
                    </div>

                    <div class="mb-1">
                        <label>الطول</label>
                        <input type="text" class="form-control item_length" name="items[${index}][item_length]">
                    </div>

                    <div class="mb-1">
                        <label>العرض</label>
                        <input type="text" class="form-control item_width" name="items[${index}][item_width]">
                    </div>
            
                    <div class="mb-1">
                        <label>العدد</label>
                        <input type="text" class="form-control w-100 item_num" name="items[${index}][item_num]">
                    </div>

                    <div class="mb-1">
                        <label>سعر بيع الوحدة</label>
                        <input type="text" class="form-control w-100 item_price_unit" name="items[${index}][item_price_unit]">
                    </div>

                    <div class="mb-1">
                        <label>الإجمالي</label>
                        <input type="text" class="form-control w-100 total_item_price" name="items[${index}][total_item_price]">
                    </div>

                    <div class="mb-1">
                        <button type="button" class="btn btn-danger mt-1 w-100 remove-row">حذف</button>
                    </div>

                </div>
            `;

            $('.mobile-items').append(card);
        }

        // 🔹 ديسكتوب
        else {
            ensureDesktopTable();

            let newRow = `
                <tr class="product-item">
                    <td><select class="select2 categorySelect" name="items[${index}][category_id]"></select></td>
                    <td><select class="select2 productSelect" name="items[${index}][product_id]"></select></td>
                    <td><input type="text" class="form-control item_length" name="items[${index}][item_length]"></td>
                    <td><input type="text" class="form-control item_width" name="items[${index}][item_width]"></td>
                    <td><input type="text" class="form-control item_num" name="items[${index}][item_num]"></td>
                    <td><input type="text" class="form-control item_price_unit" name="items[${index}][item_price_unit]"></td>
                    <td><input type="text" class="form-control total_item_price" name="items[${index}][total_item_price]" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-row">حذف</button></td>
                </tr>
            `;

            $('.product-table tbody').append(newRow);
        }

        getCategory();

        $('.select2').select2({
            dir: "rtl",
            width: '100%'
        });

        feather.replace();
    });

    $(document).on('click', '.remove-row', function () {
        $(this).closest('.product-item').remove();
        calcAllTotal();
        feather.replace();
    });

    function formatNumberValue(value) {
        // إزالة الفواصل
        if (typeof value === 'string') {
            value = value.replace(/,/g, '');
        }

        // تحويل لرقم
        let num = parseFloat(value) || 0;

        // لو الرقم كبير جدًا، نخليه ضمن حد معين (مثلاً 9999999999999.99)
        const max = 9999999999999.99;
        if (num > max) {
            num = max;
        }

        // إعادة الرقم منسق بخانتين عشريتين
        return num.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function calcAllTotal() {
        let totalInvoice = 0;   // إجمالي الفاتورة

        $('.product-item').each(function () {
            let row = $(this);

            // تحديد الكمية المستخدمة فعليًا حسب نوع المنتج
            let categoryName = row.find('.categorySelect option:selected').text();
            let qty = 1;

            if (categoryName.includes('سيور')) {
                qty = parseFloat(row.find('.item_length').val()) || 0; // حساب طول السيور
            } 

            // سعر بيع الوحدة
            let item_price_unit = parseFloat(row.find('.item_price_unit').val()) || 0; 

            // العدد
            let item_num = parseFloat(row.find('.item_num').val()) || 0;

            // حساب الإجمالي
            let total_item_price = (qty * item_price_unit) * item_num;
            row.find('.total_item_price').val(formatNumberValue(total_item_price));

            // تجميع الإجماليات
            totalInvoice += total_item_price;
        });

        // تقريب القيم
        totalInvoice = parseFloat(totalInvoice.toFixed(2));

        // تعبئة الحقل النهائي
        $(".final_total").val(formatNumberValue(totalInvoice));
    }

    $(document).on('input change', '.item_num, .item_price_unit, .item_length' ,function(){
        calcAllTotal();
    })

    // إعادة رسم العناصر القديمة عند فتح صفحة التعديل
    let oldItems = $('#oldItemsData').val();
    if(oldItems){
        oldItems = JSON.parse(oldItems);

        oldItems.forEach((item, index) => {

            // عنصر التصنيف جاهز ومختار
            let categoryOption = `
                <option value="${item.category_id}" selected>
                    ${item.category_name}
                </option>
            `;

            // عنصر المنتج جاهز ومختار
            let productOption = `
                <option value="${item.product_id}" selected>
                    ${item.product_name}
                </option>
            `;

            // 📱 موبايل
            if (isMobile()) {
                ensureMobileCards();

                let card = `
                    <div class="card p-2 mb-2 product-item">

                        <div class="mb-1">
                            <label>التصنيف</label>
                            <select class="select2 categorySelect" name="items[${index}][category_id]">
                                ${categoryOption}
                            </select>
                        </div>

                        <div class="mb-1">
                            <label>المنتج</label>
                            <select class="select2 productSelect" name="items[${index}][product_id]">
                                ${productOption}
                            </select>
                        </div>

                        <div class="mb-1">
                            <label>الطول</label>
                            <input type="text" class="form-control item_length" name="items[${index}][item_length]" value="${item.item_length}">
                        </div>

                        <div class="mb-1">
                            <label>العرض</label>
                            <input type="text" class="form-control item_width" name="items[${index}][item_width]" value="${item.item_width}">
                        </div>

                        <div class="mb-1">
                            <label>العدد</label>
                            <input type="text" class="form-control item_num" name="items[${index}][item_num]" value="${item.item_num}">
                        </div>

                        <div class="mb-1">
                            <label>سعر الوحدة</label>
                            <input type="text" class="form-control item_price_unit" name="items[${index}][item_price_unit]" value="${item.item_price_unit}">
                        </div>

                        <div class="mb-1">
                            <label>الإجمالي</label>
                            <input type="text" class="form-control total_item_price" name="items[${index}][total_item_price]" value="${item.total_item_price}" readonly>
                        </div>

                        <button type="button" class="btn btn-danger w-100 remove-row">حذف</button>
                    </div>
                `;

                $('.mobile-items').append(card);
            }

            // 💻 ديسكتوب
            else {
                ensureDesktopTable();

                let row = `
                    <tr class="product-item">
                        <td>
                            <select class="select2 categorySelect" name="items[${index}][category_id]">
                                ${categoryOption}
                            </select>
                        </td>
                        <td>
                            <select class="select2 productSelect" name="items[${index}][product_id]">
                                ${productOption}
                            </select>
                        </td>
                        <td><input type="text" class="form-control item_length" name="items[${index}][item_length]" value="${item.item_length}"></td>
                        <td><input type="text" class="form-control item_width" name="items[${index}][item_width]" value="${item.item_width}"></td>
                        <td><input type="text" class="form-control item_num" name="items[${index}][item_num]" value="${item.item_num}"></td>
                        <td><input type="text" class="form-control item_price_unit" name="items[${index}][item_price_unit]" value="${item.item_price_unit}"></td>
                        <td><input type="text" class="form-control total_item_price" name="items[${index}][total_item_price]" value="${item.total_item_price}" readonly></td>
                        <td><button type="button" class="btn btn-danger btn-sm remove-row">حذف</button></td>
                    </tr>
                `;

                $('.product-table tbody').append(row);
            }
        });

        $('.select2').select2({ dir: "rtl", width: '100%' });
        calcAllTotal();
    }

        function validateItemRow(row) {
        let isValid = true;

        let category  = row.find('.categorySelect');
        let product   = row.find('.productSelect');
        let length    = row.find('.item_length');
        let width     = row.find('.item_width');
        let qty       = row.find('.item_num');
        let price     = row.find('.item_price_unit');

        row.find('.is-invalid').removeClass('is-invalid');

        if (!category.val()) 
        { 
            category.next('.select2-container').find('.select2-selection').addClass('is-invalid');
            isValid = false; 
        }
        if (!product.val())  
        { 
            product.next('.select2-container').find('.select2-selection').addClass('is-invalid');
            isValid = false; 
        }
        if (!length.val() || parseFloat(length.val()) < 0) 
        { 
            length.addClass('is-invalid'); isValid = false; 
        }
        if (!width.val() || parseFloat(width.val()) < 0) 
        {
             width.addClass('is-invalid'); isValid = false; 
        }
        if (!qty.val() || parseFloat(qty.val()) < 0) 
        { 
            qty.addClass('is-invalid'); isValid = false; 
        }
        if (!price.val() || parseFloat(price.val()) <= 0) 
        { 
            price.addClass('is-invalid'); isValid = false; 
        }

        let finalTotal = parseFloat($('.final_total').val()) || 0;

        if (finalTotal <= 0) {
            toastr.warning("إجمالي العرض لا يمكن أن يكون صفر");
            isValid = false;
        }

        return isValid;
    }

    function removeSelect2Invalid(el) {
        el.next('.select2-container').find('.select2-selection')
        .removeClass('is-invalid');
    }

    // إزالة الخطأ فور الكتابة أو التغيير
    $(document).on('input change', 'input, select', function () {
        let field = $(this);

        if (field.hasClass('is-invalid')) {
            field.removeClass('is-invalid');
            field.next('.invalid-feedback').remove();
        }
    });

    $(document).on('select2:select change', '.categorySelect, .productSelect', function () {
        if ($(this).val()) {
            removeSelect2Invalid($(this));
        }
    });

    function validateAllItems() {
        let valid = true;

        $('.product-item').each(function () {
            if (!validateItemRow($(this))) {
                valid = false;
            }
        });

        if (!valid) {
            toastr.error("تأكد من إدخال كل بيانات الأصناف بشكل صحيح");
        }

        return valid;
    }

    function validateOfferForm() {
        let isValid = true;

        if (!$('.dateForm').val()) {
            $('.dateForm').addClass('is-invalid');
            toastr.warning("يجب إدخال تاريخ عرض السعر");
            isValid = false;
        }

        if (!$('.com_name').val()) {
            $('.com_name').addClass('is-invalid');
            toastr.warning("يجب إدخال اسم الشركة");
            isValid = false;
        }

        if (!$('.payment_method').val()) {
            $('.payment_method').addClass('is-invalid');
            toastr.warning("يجب إدخال نوع الدفع");
            isValid = false;
        }

        if (!$('.work_type').val()) {
            $('.work_type').addClass('is-invalid');
            toastr.warning("يجب إدخال طريقة التسليم");
            isValid = false;
        }

        if (!$('[name="customer_id"]').val()) {
            $('[name="customer_id"]').addClass('is-invalid');
            toastr.warning("أضف العميل الذى تريد عمل عرض السعر له");
            isValid = false;
        }

        if ($('.product-item').length === 0) {
            toastr.warning("أضف صنف واحد على الأقل");
            isValid = false;
        }

        return isValid;
    }

    $(document).on('submit', '#formSubmit', function(e){
        if (!validateOfferForm() || !validateAllItems()) {
            e.preventDefault();
            $(this).find('.btnSubmit').attr('disabled', false);
        }
        else {
            $(this).find('.btnSubmit').attr('disabled', true);
        }
    });


});
</script>
<script>
    $('.select2').select2({
       dir: "rtl",
       width: '100%'
   });
</script>
@endsection