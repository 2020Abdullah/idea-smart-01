@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css-rtl/flatpickr.min.css') }}">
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
            <h2 class="content-header-title float-start mb-0">إضافة فاتورة مورد</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="#">بيانات الفاتورة</a>
                    </li>
                    <li class="breadcrumb-item active">
                        إضافة فاتورة جديدة
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<section class="addInvoice">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">إضافة فاتورة مورد</h3>
        </div>
        <form action="{{ route('supplier.invoice.store') }}" id="invoiceForm" method="POST">
            @csrf
            <input type="hidden" name="method" class="method">
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label" for="name">المورد</label>
                    @if (isset($supplier))
                        <input type="hidden" class="form-control supplier_id" name="supplier_id" value="{{ $supplier->id }}" required>
                        <input type="text" class="form-control" value="{{ $supplier->name }}" readonly>
                    @else
                        <select name="supplier_id" class="form-select supplier_id SupplierSelect">
                            <option value="">أختر المورد ...</option>
                            @foreach ($suppliers_list as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    @error('supplier_id')
                        <div class="alert alert-danger mt-1" role="alert">
                            <h4 class="alert-heading">خطأ</h4>
                            <div class="alert-body">
                                {{ @$message }}
                            </div>
                        </div>
                    @enderror
                </div>
                <div class="mb-2">
                    <label class="form-label" for="phone">تاريخ الفاتورة</label>
                    <input type="date" placeholder="تاريخ الفاتورة" class="form-control invoice_date dateForm @error('invoice_date') is-invalid @enderror" name="invoice_date" required/>
                    @error('invoice_date')
                        <div class="alert alert-danger mt-1" role="alert">
                            <h4 class="alert-heading">خطأ</h4>
                            <div class="alert-body">
                                {{ @$message }}
                            </div>
                        </div>
                    @enderror
                </div>
                <div class="mb-2">
                    <label class="form-label">نوع الفاتورة</label>
                    <select name="invoice_type" class="form-select invoice_type @error('invoice_type') is-invalid @enderror" required>
                        <option value="">اختر ...</option>
                        <option value="cash">كاش</option>
                        <option value="credit">آجل</option>
                        <option value="opening_balance">رصيد افتتاحي</option>
                    </select>
                    @error('invoice_type')
                        <div class="alert alert-danger mt-1" role="alert">
                            <h4 class="alert-heading">خطأ</h4>
                            <div class="alert-body">
                                {{ @$message }}
                            </div>
                        </div>
                    @enderror
                </div>
                <div class="mb-1 wallet_container">
                    <label class="form-label">اختر محفظة (اختيارى)</label>
                    <select name="wallet_id" class="form-control wallet_id">
                        <option value="">اختر محفظة ...</option>
                        @foreach ($wallet_list as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>              
                        @endforeach
                    </select>
                </div>
                <div class="mb-1 opening_balance_container" style="display: none;">
                    <label class="form-label">قيمة الرصيد الإفتتاحي</label>
                    <input type="number" class="form-control opening_balance_value" name="opening_balance_value">
                </div>
                <div class="mb-2">
                    <button type="button" disabled class="addItems btn-icon-content btn btn-success waves-effect waves-float waves-light">
                        <i data-feather='plus-circle'></i>
                        <span>إضافة صنف جديد</span> 
                    </button>
                </div>
                <div class="mb-2">  
                    <div class="table-items">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <th>التصنيف</th>
                                    <th>المنتج</th>
                                    <th>وحدة القياس</th>
                                    <th>العرض</th>
                                    <th>الطول</th>
                                    <th>سعر الشراء للوحدة</th>
                                    <th>السعر للمتر</th>
                                    <th>الكمية</th>
                                    <th>الإجمالي</th>
                                    <th>سعر تكلفة الوحدة</th>
                                    <th>حذف</th>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="all_total text-center mt-1">
                        <span>إجمالي الفاتورة :</span>
                        <strong>0</strong> 
                        <span>EGP</span>
                        <input type="hidden" class="total_amount_invoice" name="total_amount_invoice">
                    </div>
                </div>
                <div id="costs-wrapper">
                    <button type="button" class="btn btn-primary waves-effect waves-float waves-light mb-1" id="add-cost" disabled>+ أضف تكلفة</button>                
                </div>
                <div class="mb-2">
                    <label class="form-label">مجموع التكاليف</label>
                    <input type="text" class="form-control additional_cost" name="additional_cost" readonly>
                </div>
                <div class="mb-2">
                    <label class="form-label">إجمالي الفاتورة شامل سعر التكلفة</label>
                    <input type="text" class="form-control total_amount" value="0" name="total_amount" readonly>
                </div>
                <div class="mb-2">
                    <label class="form-label">ملاحظات (اختيارى)</label>
                    <textarea class="form-control" cols="5" rows="5" name="notes"></textarea>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btnSubmit btn btn-relief-success">حفظ الفاتورة</button>
            </div>
        </form>
    </div>
</section>


@endsection

@section('js')
<script src="{{ asset('assets/js/flatpickr.js') }}"></script>
<script>
$(function () {

    $('.SupplierSelect').select2({
        dir: "rtl",
        width: '100%'
    });

    function fetchSupplierPrice(row) {
        let supplier_id = $('.supplier_id').val(); // المورد المختار من الفاتورة
        let category_id = row.find('.categorySelect').val();
        let product_id  = row.find('.productSelect').val();

        if (supplier_id && category_id && product_id) {
            $.ajax({
                url: "{{ route('supplier.price.get') }}", // لازم تكون عامله في الـ routes
                method: "GET",
                data: {
                    supplier_id: supplier_id,
                    category_id: category_id,
                    product_id: product_id,
                },
                success: function(response) {
                    if (response.price) {
                        row.find('.purchase_price').val(response.price);
                        calculateTotalPerMM(row);
                        calculateTotalPrice(row);
                    } else {
                        row.find('.purchase_price').val('');
                        toastr.info("لا يوجد سعر مسجل لهذا المنتج مع المورد المختار");
                    }
                }
            });
        }
    }

    $(document).on('change', '.productSelect', function () {
        const row = $(this).closest('tr');
        fetchSupplierPrice(row);
    });


    flatpickr(".dateForm", {
        dateFormat: "Y-m-d",
    });


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // تحديث رصيد الفاتورة في حالة الرصيد الإفتتاحي
    $(document).on('input', '.opening_balance_value' ,function(){
        let opening_balance = $(this).val();
        $(".all_total strong").text(opening_balance);
        $('.total_amount').val(opening_balance);
    })

    let costIndex = 1;
    $('#add-cost').click(function () {
        const exponseItems = @json($exponse_list);
        let options = `<option value="">اختر بند تكلفة</option>`;
        exponseItems.forEach(item => {
            options += `<option value="${item.id}">${item.name}</option>`;
        });

        const newCost = `
            <div class="row cost-item mb-1">
                <div class="col-md-6 mb-1">
                    <select name="costs[${costIndex}][exponse_id]" class="select2 cost-select">
                        ${options}
                    </select>
                </div>
                <div class="col-md-4 mb-1">
                    <input type="number" name="costs[${costIndex}][amount]" class="form-control costValue" placeholder="القيمة">
                </div>
                <div class="col-md-2 mb-1">
                    <button type="button" class="btn btn-danger remove-cost">حذف</button>
                </div>
            </div>
        `;

        $('#costs-wrapper').append(newCost);
        costIndex++;
        $('.cost-select').select2({
            dir: "rtl",
            width: '100%'
        });
    });


    $(document).on('click', '.remove-cost', function () {
        $(this).closest('.cost-item').remove();
        const row = $(this).closest('tr');
        calcAll(row);
    });

    // عند تغيير وحدة القياس لكل صف
    $(document).on('change', '.unitSelect', function() {
        const row = $(this).closest('tr');
        const unitText = $(this).find('option:selected').text().trim();

        if(unitText === 'قطعة') {
            row.find('.size').val(0); 
            row.find('.length').val(0); 
        } 
        else if (unitText === 'جرام' || unitText === 'كيلو'){
            row.find('.size').val(0).prop('readonly', true); 
            row.find('.length').val(0).prop('readonly', true); 
        }
        else {
            row.find('.size').prop('readonly', false); 
            row.find('.length').val(0).prop('readonly', false); 
        }

        // إعادة حساب الأسعار بعد تغيير الوحدة
        // calculateTotalPerMM(row);
        // calculateTotalPrice(row);
        calcAll(row);
    });


    $(document).on('change', '.categorySelect', function() {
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


    // $(document).on('input change', '.additional_cost, .unitSelect , .quantity, .length ,.purchase_price, .size', function () {
    //     let row = $(this).closest('tr');
    //     calcAll(row);
    // });

    function formatNumberValue(value) {
        // إزالة الفواصل
        if (typeof value === 'string') {
            value = value.replace(/,/g, '');
        }

        // تحويل لرقم
        let num = parseFloat(value) || 0;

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

    $(document).on('input', '.opening_balance_value', function(e){
        $(".total_amount_invoice").val($(this).val());
    })

    function calcAll(row) {
        //----------------------------------------------
        // 1) جلب قيم الصف
        //----------------------------------------------
        let length = parseFloat(row.find('.length').val()) || 0;      // الطول (متر)
        let quantity = parseFloat(row.find('.quantity').val()) || 0;  // الكمية
        let purchase_price = parseFloat(row.find('.purchase_price').val()) || 0; 
        let size = parseFloat(row.find('.size').val()) || 0;          // العرض
        let unit = row.find('.unitSelect');
        let symbol = (unit.find('option:selected').text() || '').trim(); // نوع الوحدة

        //----------------------------------------------
        // 2) حساب إجمالي التكاليف الإضافية لجميع الأصناف
        //----------------------------------------------
        let additionalCost = 0;
        $('.costValue').each(function () {
            additionalCost += parseFloat($(this).val()) || 0;
        });
        $('.additional_cost').val(additionalCost);

        //----------------------------------------------
        // 3) تحديد هل المنتج بالقطعة أم بالمتر
        //----------------------------------------------
        let pricePerMeter = 0;
        let total_price = 0;

        if (symbol === "سنتيمتر" && size > 0) {
            pricePerMeter = size * purchase_price;  // سعر المتر
            row.find('.pricePerMeter').val(pricePerMeter);
        } else {
            pricePerMeter = 0; // منتج بالقطعة
            row.find('.pricePerMeter').val(0);
        }

        //----------------------------------------------
        // 4) حساب تكلفة الصنف الأساسية (قبل التكاليف الثابتة)
        //----------------------------------------------

        let baseCostPerUnit = purchase_price;
        let metersCount = 0;

        if (pricePerMeter > 0) {
            metersCount = length * quantity;
            baseCostPerUnit = pricePerMeter;
            total_price = length * pricePerMeter * quantity;
        }
        else if (symbol === 'كيلو') {
            total_price = purchase_price * quantity;
        }
        else {
            total_price = purchase_price * quantity;
        }

        //----------------------------------------------
        // 4.5) توزيع التكاليف الإضافية بشكل عادل (المعادلة الجديدة)
        //----------------------------------------------

        // 1) حساب إجمالي كل الأسطر (مجموع total_price لكل صف)
        let grandTotal = 0;
        $('tr.product-item').each(function () {
            let p = parseFloat($(this).find('.total_price').val().replace(/,/g, '')) || 0;
            grandTotal += p;
        });

        // 2) نصيب هذا الصنف من التكلفة الإضافية
        let share = 0;
        if (grandTotal > 0) {
            share = additionalCost * (total_price / grandTotal);
        }

        // 3) توزيع نصيب الصنف على وحداته (كيلو / متر / قطعة)
        let finalCostPerUnit = baseCostPerUnit;

        if (pricePerMeter > 0 && metersCount > 0) {
            finalCostPerUnit = baseCostPerUnit + (share / metersCount);
        }
        else if (symbol === 'كيلو' && quantity > 0) {
            finalCostPerUnit = baseCostPerUnit + (share / (quantity));
        }
        else if (quantity > 0) {
            finalCostPerUnit = baseCostPerUnit + (share / quantity);
        }

        //----------------------------------------------
        // 5) كتابة سعر التكلفة النهائية + إجمالي الصنف
        //----------------------------------------------
        row.find('.cost_stock').val(formatNumberValue(finalCostPerUnit));
        row.find('.total_price').val(formatNumberValue(total_price));

        //----------------------------------------------
        // 6) حساب إجمالي الفاتورة
        //----------------------------------------------
        let invoiceTotal = 0;
        $('tr.product-item').each(function () {
            let price = parseFloat($(this).find('.total_price').val().replace(/,/g, '')) || 0;
            invoiceTotal += price;
        });

        let finalTotal = invoiceTotal + additionalCost;

        //----------------------------------------------
        // 7) إظهار النتائج
        //----------------------------------------------
        $('.all_total strong').text(formatNumberValue(invoiceTotal));
        $('.all_total .total_amount_invoice').val(formatNumberValue(invoiceTotal));
        $('.total_amount').val(formatNumberValue(finalTotal));
    }

    function recalcAllProducts() {
        //-----------------------------------------------------
        // 1) جمع جميع التكاليف الإضافية من حقول costValue
        //-----------------------------------------------------
        let additionalCost = 0;

        $('.costValue').each(function () {
            additionalCost += parseFloat($(this).val()) || 0;
        });

        $('.additional_cost').val(additionalCost);

        //-----------------------------------------------------
        // 2) إعادة حساب جميع الأصناف
        //-----------------------------------------------------
        $('tr.product-item').each(function () {
            calcAll($(this)); 
        });
    }

    // إعادة الحساب عند أي تغيير
    $(document).on('input change', 
        '.unitSelect, .quantity, .length, .purchase_price, .size', 
        function () {
            let row = $(this).closest('tr');
            calcAll(row);
        }
    );

    $(document).on('input change', '.costValue', function () {
        recalcAllProducts();   // ⬅ يعيد الحساب لجميع الأصناف
    });

    function calculateTotalCost(){
        let costtotal = 0;
        $('.costValue').each(function() {
            let costValue = parseInt($(this).val());
            costtotal += costValue;
        });
        $('.additional_cost').val(costtotal);
        calculateTotalInvoice();
    }

    function calculateTotalPerMM(row) {
        let pricePerMM = 0;
        let category = row.find('.categorySelect');
        let unit = row.find('.unitSelect');
        
        let CatText = category.is('select') 
            ? category.find('option:selected').text() 
            : category.text();

        let symbol = unit.find('option:selected').text().trim();

        let quantity = parseFloat(row.find('.quantity').val()) || 0;
        let length = parseFloat(row.find('.length').val()) || 0;
        let purchase_price = parseFloat(row.find('.purchase_price').val()) || 0;
        let size = parseFloat(row.find('.size').val()) || 0;

        if(symbol === 'سنتيمتر'){
            pricePerMM = size * purchase_price;
        }
        else {
            pricePerMM = 0;
        }
        row.find('.pricePerMeter').val(pricePerMM);  
    }

    function calculateTotalPrice(row){
        let total_price = 0;
        let unit = row.find('.unitSelect');
        let symbol = unit.find('option:selected').text();
        let length = parseFloat(row.find('.length').val()) || 0;
        let quantity = parseFloat(row.find('.quantity').val()) || 0;
        let pricePerMM = parseFloat(row.find('.pricePerMeter').val()) || 0;
        let purchase_price = parseFloat(row.find('.purchase_price').val()) || 0;

        if(pricePerMM !== 0){
            total_price = (length * pricePerMM) * quantity;
        }
        else {
            total_price = quantity * purchase_price;
        }
        row.find('.total_price').val(formatNumberValue(total_price));
        calcAll(row);
    }

    function calculateTotalInvoice() {
        let total_amount = 0;
        let all_total = 0;
        // جمع إجماليات كل صنف
        $('tr.product-item').each(function () {
            let price = parseFloat($(this).find('.total_price').val().replace(/,/g, '')) || 0;
            total_amount += price;
            all_total += price;
        });

        // جمع التكلفة الإضافية
        let additionalCost = parseInt($('.additional_cost').val()) || 0;
        total_amount += additionalCost;

        // عرض النتيجة
        $('.total_amount').val(formatNumberValue(total_amount));
        $('.all_total strong').text(formatNumberValue(all_total));
        $('.all_total .total_amount_invoice').val(formatNumberValue(all_total));
    }

    let isFormChanged = false;

    // إضافة صنف جديد
    $(document).on('click', '.addItems', function () {
        isFormChanged = true;

        // حساب رقم الصف الجديد
        let index = $('.product-item').length;

        // HTML الخاص بالصف الجديد
        let newRow = `
            <tr class="product-item">
                <td>
                    <select class="select2 categorySelect" name="items[${index}][category_id]">
                        <option value="">جاري التحميل...</option>
                    </select>
                </td>
                <td>
                    <select class="select2 productSelect" name="items[${index}][product_id]">
                        <option value="">اختر منتج</option>
                    </select>
                </td>
                <td>
                    <select class="select2 unitSelect" name="items[${index}][unit_id]">
                        <option value="">جاري التحميل...</option>
                    </select>
                </td> 
                <td>
                    <input type="number" name="items[${index}][size]" class="form-control size" step="any">
                </td>
                <td><input type="text" name="items[${index}][length]"class="form-control length" value="0" step="any"></td>
                <td><input type="text" name="items[${index}][purchase_price]" class="form-control purchase_price" step="any"></td>
                <td><input type="text" name="items[${index}][pricePerMeter]" value="0"  class="form-control pricePerMeter" step="any" readonly></td>
                <td><input type="text" name="items[${index}][quantity]"class="form-control quantity" value="1" step="any"></td>
                <td><input type="text" name="items[${index}][total_price]" class="form-control total_price" step="any" readonly></td>
                <td><input type="text" name="items[${index}][cost_stock]" class="form-control cost_stock" step="any" readonly></td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row">
                        <i data-feather='trash-2'></i>
                    </button>
                </td>
            </tr>
        `;

        // إضافة الصف إلى الجدول
        $('.table-responsive tbody').append(newRow);

        // تفعيل أيقونات feather
        feather.replace();

        // جلب آخر select مضاف
        const lastCategorySelect = $('.categorySelect').last();
        const lastUnitSelect = $('.unitSelect').last();

        // جلب التصنيفات
        $.get('{{ route("getAllHierarchicalCategories") }}', function(response) {
            if (response.status) {
                lastCategorySelect.empty().append(`<option value="">اختر تصنيف</option>`);
                response.data.forEach(item => {
                    lastCategorySelect.append(`<option value="${item.id}">${item.full_path}</option>`);
                });
            } else {
                lastCategorySelect.html('<option>حدث خطأ في جلب التصنيفات</option>');
            }
        });

        // جلب الوحدات
        $.get('{{ route("getUnits") }}', function(response) {
            if (response.status) {
                lastUnitSelect.empty().append(`<option value="">اختر الوحدة</option>`);
                response.data.forEach(item => {
                    lastUnitSelect.append(`<option value="${item.id}">${item.name}</option>`);
                });
            } else {
                lastUnitSelect.html('<option>حدث خطأ في جلب الوحدات</option>');
            }
        });

        // تفعيل الـ select2
        $('.table-responsive tbody .select2').select2({
            dir: "rtl",
            width: '200px'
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

    });

    function reindexItems() {
        $('.product-item').each(function(index) {
            $(this).find('select, input').each(function() {
                const name = $(this).attr('name');
                if (name) {
                    // استبدل الرقم السابق بالرقم الجديد index
                    const newName = name.replace(/items\[\d+\]/, `items[${index}]`);
                    $(this).attr('name', newName);
                }
            });
        });
    }

    // حذف الصف
    $(document).on('click', '.remove-row', function () {
        $(this).closest('tr').remove();
        reindexItems();
        calculateTotalInvoice();
        feather.replace();
    });

    // تفعيل الـ select2
    $('.table-responsive tbody .select2').select2({
        dir: "rtl",
        width: '300px'
    });

    // change type invoice 
    $(document).on('change', '.invoice_type', function(){
        let invoice_type = $(this).find('option:selected').val();
        let balance = parseInt($(this).find('option:selected').attr('data-balance')) || 0;
        let total_amount = parseFloat($('.total_amount').val()) || 0;

        if(invoice_type === 'cash'){
            $(".addItems").attr('disabled', false);
            $(".opening_balance_container").hide(500);
            $("#add-cost").attr('disabled', false);
        }
        else if(invoice_type === 'credit') {
            $(".addItems").attr('disabled', false);
            $(".opening_balance_container").hide(500);
            $("#add-cost").attr('disabled', false);
        }
        else {
            $(".addItems").attr('disabled', true);
            $(".opening_balance_container").show(500);
            $("#add-cost").attr('disabled', true);
            $('.table-items tbody').empty();
        }
    })

    $('#invoiceForm').on('submit', function(e) {
        e.preventDefault();

        let form = $(this);
        let formData = new FormData(this);
        let invoice_type = form.find('select[name="invoice_type"]').val();
        let isValid = true;
        let message = "";

        // ✅ تحقق من الحقول الأساسية (ماعدا الرصيد الافتتاحي)
        if (invoice_type !== 'opening_balance') {
            let invoice_date = $(".invoice_date").val();
            let supplier_id = $(".supplier_id").val();

            if (!invoice_date) {
                toastr.info('يجب ملئ حقل التاريخ');
                return;
            }
            if (!supplier_id) {
                toastr.info('يجب اختيار مورد');
                return;
            }
        }

        // ✅ حالة الرصيد الافتتاحي
        if (invoice_type === 'opening_balance') {
            let opening_balance_value = $(".opening_balance_value").val();
            if (!opening_balance_value || opening_balance_value == 0) {
                toastr.info('يجب ملئ حقل الرصيد الإفتتاحي');
                return;
            }
        } else {
            //  تحقق من وجود أصناف
            if ($('.product-item').length === 0) {
                toastr.info("يجب إضافة صنف واحد على الأقل إلى الفاتورة قبل الحفظ.");
                return;
            }

            //  تحقق من كل صنف
            $('.product-item').each(function(index, row) {
                let category = $(row).find('.categorySelect').val();
                let product = $(row).find('.productSelect').val();
                let unit = $(row).find('.unitSelect').val();
                let quantity = $(row).find('.quantity').val();
                let purchasePrice = $(row).find('.purchase_price').val();

                if (!category || !product || !unit || quantity <= 0 || purchasePrice <= 0) {
                    isValid = false;
                    message = "تأكد من إدخال جميع البيانات المطلوبة لكل صنف (تصنيف، منتج، وحدة، كمية، وسعر الشراء).";
                    return false; // وقف اللوب
                }
            });

            if (!isValid) {
                toastr.info(message);
                return;
            }

            // ✅ تحقق من التكاليف (لو فيه)
            if ($('.cost-item').length > 0) {
                let hasEmptyCost = false;

                $('.cost-item').each(function() {
                    let val = parseFloat($(this).find('.costValue').val()) || 0;
                    if (val <= 0) {
                        hasEmptyCost = true;
                        return false;
                    }
                });

                if (hasEmptyCost) {
                    toastr.info("يجب إدخال قيمة صحيحة لكل بند تكلفة قبل حفظ الفاتورة.");
                    return;
                }
            }
        }

        // ✅ كل شيء تمام → تأكيد الحفظ
        if (confirm("هل أنت متأكد من حفظ البيانات؟")) {
            $.ajax({
                url: form.attr('action'),
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function () {
                    $("#loading-excute").fadeIn(500);
                    $(".btnSubmit").prop("disabled", true);
                },
                success: function(response) {
                    $("#loading-excute").hide();
                    $(".btnSubmit").prop("disabled", false);

                    if (response.success) {
                        toastr.success(response.message);
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            form[0].reset();
                            $('.table tbody').empty(); // تفريغ الأصناف
                        }
                    } else {
                        toastr.error(response.message || "حدث خطأ أثناء حفظ الفاتورة");
                    }
                },
                error: function(xhr) {
                    $("#loading-excute").hide(500);
                    $(".btnSubmit").prop("disabled", false);

                    // ✅ معالجة كل أنواع الأخطاء بشكل ذكي
                    if (xhr.responseJSON) {
                        // خطأ مخصص مثل حالة الرصيد الافتتاحي
                        if (xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        }
                        // أخطاء الفالديشن
                        else if (xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(key, error){
                                toastr.error(error[0]);
                            });
                        }
                    } else {
                        toastr.error("فشل الاتصال بالسيرفر");
                    }
                },
                complete: function() {
                    $('#loading-excute').fadeOut(500);
                    $(".btnSubmit").prop("disabled", false);
                    feather.replace();
                }
            });
        }

    });



    // راقب الحقول إذا المستخدم غيّر أي حاجة
    $('form input, form select, form textarea').on('change input', function () {
        isFormChanged = true;
    });

    // راقب الروابط داخل الـ sidebar أو التابات
    $('.nav-item a').on('click', function (e) {
        if (isFormChanged) {
            e.preventDefault(); // منع التنقل

            if (confirm("لديك تغييرات غير محفوظة، هل أنت متأكد من مغادرة الصفحة؟")) {
                isFormChanged = false;
                window.location.href = $(this).attr('href');
            }
        }
    });

    // مغادرة الصفحة (مثل إعادة تحميل أو إغلاق التبويب)
    // window.onbeforeunload = function () {
    //     if (isFormChanged) {
    //         return "لديك تغييرات غير محفوظة، هل تريد فعلاً مغادرة الصفحة؟";
    //     }
    // };


});
</script>

@endsection 