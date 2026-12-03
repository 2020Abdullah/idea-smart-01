@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/vendors/css/forms/wizard/bs-stepper.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css-rtl/plugins/forms/form-wizard.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css-rtl/flatpickr.min.css') }}">
<style>
    .product-item input {
        width: 150px;
    }
    .bs-stepper-content .content {
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }

    .bs-stepper-content .content.active {
        display: block;
        opacity: 1;
    }
    @media (max-width: 768px){
        .cost-item input {
            width: fit-content;
        }
        .item-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
            background: #fff;
        }

        .item-card label {
            font-size: 13px;
            color: #666;
        }

        .item-card .form-control,
        .item-card .form-select {
            margin-bottom: 8px;
        }

        .item-card .remove-row {
            width: 100%;
        }
        .addItemsMobile.fixed {
            position: fixed;
            left: 20px;
            bottom: 20px;
            width: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
    }
</style>
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">تعديل الفاتورة رقم # {{ $invoice->code }}</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item"><a href="#">صفحة تعديل فواتير اللحامات</a></li>
                    <li class="breadcrumb-item active">{{ $invoice->code }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<section class="edit-invoice horizontal-wizard">
    <div class="bs-stepper horizontal-wizard-example linear">
        <!-- رأس الخطوات -->
        <div class="bs-stepper-header" role="tablist">
            <div class="step active" data-target="#invoice-details" role="tab" id="invoice-details-trigger">
                <button type="button" class="step-trigger">
                    <span class="bs-stepper-box">1</span>
                    <span class="bs-stepper-label">
                        <span class="bs-stepper-title">تفاصيل الفاتورة</span>
                        <span class="bs-stepper-subtitle">بيانات الفاتورة</span>
                    </span>
                </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#invoice-items" role="tab" id="invoice-items-trigger">
                <button type="button" class="step-trigger" disabled>
                    <span class="bs-stepper-box">2</span>
                    <span class="bs-stepper-label">
                        <span class="bs-stepper-title">أصناف الفاتورة</span>
                        <span class="bs-stepper-subtitle">إضافة الأصناف</span>
                    </span>
                </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#invoice-cost" role="tab" id="invoice-cost-trigger">
                <button type="button" class="step-trigger" disabled>
                    <span class="bs-stepper-box">3</span>
                    <span class="bs-stepper-label">
                        <span class="bs-stepper-title">التكاليف الإضافية</span>
                        <span class="bs-stepper-subtitle">إضافة تكاليف</span>
                    </span>
                </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#invoice-show" role="tab" id="invoice-show-trigger">
                <button type="button" class="step-trigger" disabled>
                    <span class="bs-stepper-box">4</span>
                    <span class="bs-stepper-label">
                        <span class="bs-stepper-title">عرض بيانات الفاتورة</span>
                        <span class="bs-stepper-subtitle">عرض البيانات</span>
                    </span>
                </button>
            </div>
        </div>

        <!-- الفورم -->
        <form method="POST" action="{{ route('supplier.sales.update') }}" id="invoiceForm">
            @csrf
            <input type="hidden" value="{{ $invoice->id }}" name="invoice_id">
            <input type="hidden" value="la7amat" name="category">
            <div class="bs-stepper-content">
                <!-- Step 1 -->
                <div id="invoice-details" class="content fade active" role="tabpanel">
                    <div class="content-header">
                        <h5 class="mb-0">تفاصيل الفاتورة</h5>
                        <small class="text-muted">ادخل تفاصيل الفاتورة.</small>
                    </div>
                    <div class="row">
                        <div class="mb-1 col-md-6">
                            <label class="form-label" for="name">المورد</label>
                            <select name="supplier_id" class="form-select select2 SupplierSelect" required>
                                <option value="">أختر المورد ...</option>

                                @foreach ($supplier_list as $s)
                                    <option value="{{ $s->id }}"
                                        {{ $invoice->supplier_id == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <div class="mb-1 col-md-6">
                            <label class="form-label" for="date">تاريخ الفاتورة</label>
                            <input type="text" value="{{ $invoice->date }}" class="form-control dateForm" name="date" id="date" required/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-1 col-md-6">
                            <label class="form-label">نوع الفاتورة</label>
                            <select name="invoice_type" class="form-select invoice_type" required>
                                <option value="">اختر ...</option>
                                <option value="cash" {{ $invoice->type == 'cash' ? 'selected' : '' }}>كاش</option>
                                <option value="credit" {{ $invoice->type == 'credit' ? 'selected' : '' }}>آجل</option>
                                <option value="opening_balance" {{ $invoice->type == 'opening_balance' ? 'selected' : '' }}>رصيد افتتاحي</option>
                            </select>  
                        </div>
                        <div class="mb-1 col-md-6">                    
                            <div class="form-group wallet_field mb-2">
                                <label for="wallet_id">-- اختر المحفظة --</label>
                                <select class="form-control" name="wallet_id" id="wallet_id">
                                    <option value="">-- اختر محفظة --</option>
                                    @foreach ($wallets as $w)
                                        <option value="{{ $w->id }}" 
                                            {{ isset($invoice) && $invoice->wallet_id == $w->id ? 'selected' : '' }}>
                                            {{ $w->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div id="invoice-items" class="content fade" role="tabpanel">
                    <div class="mb-2 d-none d-md-block">
                        <button type="button" class="addItems btn btn-success">
                            <i data-feather='plus-circle'></i> إضافة صنف جديد
                        </button>
                    </div>
                    <div class="table-items d-none d-md-block">
                        <div class="table-responsive">
                            <table class="table table-bordered product-table">
                                <thead>
                                    <tr>
                                        <th>المخزون</th>
                                        @role('admin')
                                            <th>التكلفة</th>
                                        @endrole
                                        <th>نوع اللحام</th>
                                        <th>مقاس اللحام</th>
                                        <th>سعر اللحام</th>
                                        <th>الإجمالي</th>
                                        <th>الضريبة</th>
                                        <th>الإجمالي بعد الضريبة</th>
                                        <th>حذف</th>
                                    </tr>
                                </thead>
                            
                                <tbody>
                                    @foreach ($invoice->items as $index => $item)
                                        <tr class="product-item">
                                            {{-- stock_id --}}
                                            <td>
                                                <select class="form-control select2 productSelect" name="items[{{ $index }}][stock_id]" required>
                                                    <option value="{{ $item->stock_id }}" selected>
                                                        {{ $item->stock->category->full_path ?? $item->stock->category->name }} / 
                                                        {{ $item->stock->product->name }}
                                                    </option>
                                                </select>
                            
                                                <input type="hidden" name="items[{{ $index }}][unit_id]" value="{{ $item->unit_id }}" class="unit" />
                                            </td>

                                            {{-- التكلفة --}}
                                            @role('admin')
                                                 <td>
                                                     <input type="text" class="form-control cost_stock" name="items[{{ $index }}][cost_stock]" value="{{ $item->cost_stock }}" />
                                                 </td>
                                             @else
                                                 <td style="display:none;">
                                                     <input type="hidden" class="form-control cost_stock" name="items[{{ $index }}][cost_stock]" value="{{ $item->cost_stock }}" />
                                                 </td>
                                             @endrole
                                            {{-- نوع اللحام --}}
                                            <td>
                                                @php
                                                    $types = ['hot' => 'لحام ساخن', 'cold' => 'لحام بارد'];
                                                @endphp
                                                <select class="form-control select2 la7amatType" name="items[{{ $index }}][type]" required>
                                                    <option value="">اختر نوع اللحام</option>
                                                    @foreach ($types as $key => $label)
                                                        <option value="{{ $key }}" {{ $item->type == $key ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                            

                                            {{-- المقاس --}}
                                            <td>
                                                <input type="text" class="form-control size" name="items[{{ $index }}][size]" value="{{ $item->size }}" />
                                            </td>
                            
                                            {{-- سعر اللحام --}}
                                            <td>
                                                <input type="text" class="form-control sale_price" name="items[{{ $index }}][sale_price]" value="{{ $item->sale_price }}" />
                                            </td>
                            
                                            {{-- الإجمالي قبل الضريبة --}}
                                            <td>
                                                <input type="text" class="form-control total_price_before_tax" name="items[{{ $index }}][total_price_before_tax]" value="{{ $item->total_price_before_tax }}" readonly />
                                            </td>
                            
                                            {{-- نسبة الضريبة --}}
                                            <td>
                                                <div class="input-group" style="width: 150px;">
                                                    <input type="number" step="0.01" class="form-control rate_value" name="items[{{ $index }}][tax_rate]" value="{{ $item->tax_rate }}" />
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </td>
                            
                                            {{-- الإجمالي بعد الضريبة --}}
                                            <td>
                                                <input type="text" class="form-control total_price_after_tax" name="items[{{ $index }}][total_price_after_tax]" value="{{ $item->total_price_after_tax }}" readonly />
                                            </td>
                            
                                            {{-- حذف الصف --}}
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-row">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            </td>
                                                    
                                            {{-- grams --}}
                                            <td style="display: none;">
                                                <input type="hidden" class="required_grams" name="items[{{$index}}][required_grams]" value="{{ $item->required_grams }}"/>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>                            
                        </div>
                    </div>
                    <!-- mobile design -->
                    <div class="mobile-items d-md-none">
                        <button type="button" class="addItemsMobile btn btn-success w-100 mb-2">
                            <i data-feather="plus-circle"></i> 
                            <span>إضافة تصنيف جديد</span>
                        </button>
                        <button type="button" class="addItemsMobile fixed btn btn-success">
                            <i data-feather="plus-circle" class="fa-2x"></i> 
                        </button>
                        <div class="items-wrapper">
                            @foreach($invoice->items as $index => $item)
                                <div class="item-card product-item">
                                    <div class="mb-1">
                                        <label>المخزون</label>
                                        <select class="form-control select2 productSelect" name="items[{{ $index }}][stock_id]" required>
                                            <option value="{{ $item->stock_id }}" selected>
                                                {{ $item->stock->category->full_path ?? $item->stock->category->name }} / 
                                                {{ $item->stock->product->name }}
                                            </option>
                                        </select>
                                        <input type="hidden" name="items[{{ $index }}][unit_id]" value="{{ $item->unit_id }}" class="unit" />
                                    </div>
                                    <div class="mb-1">
                                        @role('admin')
                                            <label>التكلفة</label>
                                            <input type="text" class="form-control w-100 cost_stock" name="items[{{ $index }}][cost_stock]" value="{{ $item->cost_stock }}" />
                                        @else
                                            <input type="hidden" class="form-control cost_stock" name="items[{{ $index }}][cost_stock]" value="{{ $item->cost_stock }}" />
                                        @endrole
                                    </div>
                                    <div class="mb-1">
                                        <label>نوع اللحام</label>
                                        @php
                                            $types = ['hot' => 'لحام ساخن', 'cold' => 'لحام بارد'];
                                        @endphp
                                        <select class="form-control select2 la7amatType" name="items[{{ $index }}][type]" required>
                                            <option value="">اختر نوع اللحام</option>
                                            @foreach ($types as $key => $label)
                                                <option value="{{ $key }}" {{ $item->type == $key ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-1">
                                        <label>مقاس اللحام</label>
                                        <input type="text" class="form-control w-100 size" name="items[{{ $index }}][size]" value="{{ $item->size }}" />
                                    </div>

                                    <div class="mb-1">
                                        <label>سعر اللحام</label>
                                        <input type="text" class="form-control w-100 sale_price" name="items[{{ $index }}][sale_price]" value="{{ $item->sale_price }}" />
                                    </div>

                                    <div class="mb-1">
                                        <label>الإجمالي قبل الضريبة</label>
                                        <input type="text" class="form-control w-100 total_price_before_tax" name="items[{{ $index }}][total_price_before_tax]" value="{{ $item->total_price_before_tax }}" readonly />
                                    </div>

                                    <div class="mb-1">
                                        <div class="input-group">
                                            <input type="number" step="0.01" class="form-control rate_value" name="items[{{ $index }}][tax_rate]" value="{{ $item->tax_rate }}" />
                                            <span class="input-group-text input-group-sm">%</span>
                                        </div>
                                    </div>

                                    <div class="mb-1">
                                        <label>الإجمالي بعد الضريبة</label>
                                        <input type="text" class="form-control w-100 total_price_after_tax" name="items[{{ $index }}][total_price_after_tax]" value="{{ $item->total_price_after_tax }}" readonly />
                                    </div>
                                    
                                    <div class="mb-1 d-none">
                                        <input type="hidden" class="required_grams" name="items[{{$index}}][required_grams]" value="{{ $item->required_grams }}"/>
                                    </div>

                                    <div class="mb-1">
                                        <button type="button" class="btn btn-danger remove-row mt-2">
                                            <i data-feather="trash-2"></i> حذف الصنف
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @if($invoice->type === 'opening_balance')
                        <div class="OpeningBalance">
                            <input type="text" class="form-control start_Balance" placeholder="قيمة الرصيد الإفتتاحي" name="start_Balance" inputmode="decimal" pattern="^\d*\.?\d*$" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                        </div>
                    @else 
                        <div class="OpeningBalance" style="display: none;">
                            <input type="text" class="form-control start_Balance" placeholder="قيمة الرصيد الإفتتاحي" name="start_Balance" inputmode="decimal" pattern="^\d*\.?\d*$" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                        </div>
                    @endif
                    <div class="all_total mt-2">
                        <div class="inv_before_discount">
                            <label class="form-label">إجمالي الفاتورة</label>
                            <input type="text" class="form-control inv_total" name="inv_total" value="{{ $invoice->final_total + $invoice->discount_amount }}" readonly>
                        </div>

                        <div class="form-check mt-2 mb-3">
                            <input 
                                class="form-check-input" 
                                type="checkbox" 
                                id="enable_discount" 
                                name="enable_discount" 
                                value="1"
                                {{ ($invoice->discount_amount > 0) ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="enable_discount">تفعيل الخصم</label>
                        </div>
                        
                        <div id="discount_fields" style="{{ ($invoice->discount_amount > 0) ? '' : 'display: none;' }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>نوع الخصم</label>
                                    <select name="discount_type" class="form-select discount_type">
                                        <option value="EGP" {{ $invoice->discount_type == 'EGP' ? 'selected' : '' }}>EGP</option>
                                        <option value="%" {{ $invoice->discount_type == '%' ? 'selected' : '' }}>%</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>قيمة الخصم</label>
                                    <input 
                                        type="text" 
                                        name="discount_value" 
                                        class="form-control discount_value" 
                                        value="{{ $invoice->discount_value }}"
                                    >
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">إجمالي الفاتورة النهائي</label>
                                    <input 
                                        type="text" 
                                        class="form-control final_total" 
                                        readonly 
                                        value="{{ $invoice->final_total }}"
                                    >
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" class="total_profit" name="total_profit" value="{{ $invoice->total_profit }}">
                        <input type="hidden" class="additional_cost" name="additional_cost" value="{{ $invoice->cost_price }}">
                    </div>
                </div>

                <!-- Step 3 -->
                <div id="invoice-cost" class="content fade" role="tabpanel">
                    <div class="table-cost d-none d-md-block">
                        <div class="mb-2">
                            <button type="button" class="addCost btn btn-success">
                                <i data-feather='plus-circle'></i>
                                <span>إضافة تكلفة</span>
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered cost-table">
                                <thead>
                                    <tr>
                                        <th>بند التكلفة</th>
                                        <th>من سيدفع التكلفة</th>
                                        <th>المبلغ</th>
                                        <th>حذف</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->costs as $index => $cost)
                                        <tr class="cost-item">
                                            <td>
                                                <select class="select2 costSelect" name="costs[{{ $index }}][exponse_item]">
                                                    @foreach ($exponse_list as $ex)
                                                        <option value="{{ $ex->id }}"
                                                        {{ $cost->expense_item_id == $ex->id ? 'selected' : '' }}>
                                                        {{ $ex->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
    
                                    <td>
                                        <select class="form-select effect_cost" name="costs[{{ $index }}][effect_cost]">
                                            <option value="supplier" {{ $cost->effect_cost === 'supplier' ? 'selected' : '' }}>
                                                المورد
                                            </option>
                                            <option value="warehouse" {{ $cost->effect_cost === 'warehouse' ? 'selected' : '' }}>
                                                 الخزنة
                                            </option>
                                        </select>
                                    </td>
    
                                    <td>
                                        <input type="text"
                                        class="form-control amount"
                                        name="costs[{{ $index }}][amount]"
                                        value="{{ number_format(abs($cost->amount), 2, '.', '') }}" />
                                    </td>
    
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm remove-row">
                                        <i data-feather="trash-2"></i>
                                        </button>
                                    </td>
                                    </tr>
                                    @endforeach
    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- mobile design -->
                    <div class="mobile-items-cost d-md-none">
                        <button type="button" class="addCostItemsMobile btn btn-success w-100 mb-2">
                            <i data-feather="plus-circle"></i> 
                            <span>إضافة تكلفة جديدة</span>
                        </button>
                        <div class="items-wrapper">
                            @foreach($invoice->costs as $index => $cost)
                                <div class="item-card cost-item">
                                    <div class="mb-1">
                                        <label>اختر بند التكلفة</label>
                                        <select class="select2 costSelect w-100" name="costs[{{ $index }}][exponse_item]">
                                            @foreach ($exponse_list as $ex)
                                                <option value="{{ $ex->id }}"
                                                {{ $cost->expense_item_id == $ex->id ? 'selected' : '' }}>
                                                {{ $ex->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-1">
                                        <label>من عليه التكاليف</label>
                                        <select class="form-select effect_cost w-100" name="costs[{{ $index }}][effect_cost]">
                                            <option value="supplier" {{ $cost->effect_cost === 'supplier' ? 'selected' : '' }}>
                                                المورد
                                            </option>
                                            <option value="warehouse" {{ $cost->effect_cost === 'warehouse' ? 'selected' : '' }}>
                                                 الخزنة
                                            </option>
                                        </select>
                                    </div>

                                    <div class="mb-1">    
                                        <label>المبلغ</label>
                                        <input type="text"
                                        class="form-control amount w-100"
                                        name="costs[{{ $index }}][amount]"
                                        value="{{ number_format(abs($cost->amount), 2, '.', '') }}" />
                                    </div> 

                                    <div class="mb-1">    
                                        <button type="button" class="btn btn-danger w-100 remove-cost mt-1">
                                            <i data-feather="trash-2"></i> 
                                            <span>حذف</span> 
                                        </button>
                                    </div>   


                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div id="invoice-show" class="content fade" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="mb-0">مراجعة بيانات الفاتورة</h4>
                        </div>
                        <div class="card-body">
                            <div id="invoice-summary"></div>
                            <div class="mt-1">
                                <label class="form-label">ملاحظات واى تفاصيل أخرى</label>
                                <textarea name="notes" class="form-control" cols="5" rows="5">{{ $invoice->notes }}</textarea>
                            </div>
                        </div>
                    </div>                      
                </div>
                <!-- أزرار التنقل -->
                <div class="d-flex justify-content-between mt-2">
                    <button type="button" class="btn btn-outline-secondary btn-prev">
                        <i data-feather='arrow-right'></i> السابق
                    </button>
                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-primary btnSubmit d-none" id="saveAndNewBtn">
                                <i data-feather='plus'></i>
                                <span>حفظ وإضافة جديد</span>
                        </button>
                        <button type="button" class="btn btn-primary btnSubmit btn-next" id="saveInvoiceBtn">
                            التالي <i data-feather='arrow-left'></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@section('js')
<script src="{{ asset('assets/js/flatpickr.js') }}"></script>
<script src="{{ asset('assets/vendors/js/forms/wizard/bs-stepper.min.js') }}"></script>
<script>
    $(document).ready(function(){
        // select2
        $('.select2').select2({
            dir: "rtl",
        });

        // flatpickr
        flatpickr(".dateForm", {
            dateFormat: "Y-m-d",
        });
    });
</script>
<script>
$(function(){
    var stepper = new Stepper(document.querySelector('.bs-stepper'));
    let currentStep = stepper._currentIndex;
    
    function isMobile() {
        return $(window).width() < 768;
    }
    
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
                        row.find('.purchase_price').val(response.price).prop('readonly', true);
                        calculateTotalPerMM(row);
                        calculateTotalPrice(row);
                    } else {
                        row.find('.purchase_price').val('').prop('readonly', false);
                        toastr.info("لا يوجد سعر مسجل لهذا المنتج مع المورد المختار");
                    }
                }
            });
        }
    }

    // دالة التحقق من الحقول 
    function validateField($field, message) {

        // إزالة أخطاء قديمة
        $field.removeClass("is-invalid");
        $field.next(".invalid-feedback").remove();

        let isRadioOrCheck = $field.attr('type') === 'radio' || $field.attr('type') === 'checkbox';

        // لو Radio أو Checkbox
        if (isRadioOrCheck) {
            let name = $field.attr('name');
            let checked = $('input[name="'+name+'"]:checked');

            if (checked.length === 0) {
                $field.last().addClass("is-invalid");
                $field.last().after('<span class="invalid-feedback alert alert-danger mt-1 d-block">' + message + '</span>');
                return false;
            }
            return true;
        }

        // لو input عادي
        let value = $field.val();
    
        if (!value || value.trim() === "") {
            $field.addClass("is-invalid");
            $field.after('<span class="invalid-feedback alert alert-danger mt-1">' + message + '</span>');
            return false;
        }
        return true;
    }
    
    $(document).on('input change', '.start_Balance', function(){
        calcAllTotal();
    });

    // تعطيل زر السابق مبدئياً
    $(".btn-prev").prop('disabled', true);
    
    // دالة لتحديث حالة الأزرار
    function updateButtons() {
        if (currentStep > 0) {
            $(".btn-prev").prop('disabled', false);
        } else {
            $(".btn-prev").prop('disabled', true);
        }
    }
    
    // تحديث عند التنقل لأي خطوة
    document.querySelector('.bs-stepper').addEventListener('shown.bs-stepper', function () {
        updateButtons();
    });
    
    // عند تفعيل أو إلغاء الخصم
    $('#enable_discount').on('change', function() {
        if ($(this).is(':checked')) {
            $('#discount_fields').slideDown(); // إظهار الحقول بسلاسة
        } else {
            // إخفاء الحقول وتصفير القيم
            $('#discount_fields').slideUp();
            $('.discount_type').val(''); // إلغاء نوع الخصم
            $('.discount_value').val('0'); // تصفير قيمة الخصم
            $('.discount_amount').val('0'); // تصفير المبلغ المطبق إن وجد
            $('.final_total').val($('.inv_total').val()); // إرجاع الإجمالي النهائي ليكون مثل الإجمالي قبل الخصم
        }
    
        // تحديث المراجعة مباشرة بعد التغيير
        updateInvoiceSummary();
    });
    
    
    $(document).on('change', '.invoice_type', function(e){
        if($(this).val() === 'opening_balance'){
            $(".OpeningBalance").show();
            $(".table-items").hide();
        }
        else {
            $(".OpeningBalance").hide();
            $(".table-items").show();
        }
    }) 
    
    function getItemsContainer() {
        return isMobile()
            ? $('.mobile-items .item-card')
            : $('.table-items .product-item');
    }
    
    function clearOppositeView() {
        if (isMobile()) {
            $('.table-items .product-table tbody').empty();
            $('.cost-table tbody').empty();
        } else {
            $('.mobile-items .items-wrapper').empty();
            $('.mobile-items-cost').empty();
        }
    }
    
    function validateItemRow(row) {
        let isValid = true;
    
        let product  = row.find('.productSelect');
        let type     = row.find('.la7amatType');
        let size     = row.find('.size');
        let price    = row.find('.sale_price');
    
        // reset
        product.removeClass('is-invalid');
        type.removeClass('is-invalid');
        size.removeClass('is-invalid');
        price.removeClass('is-invalid');
    
        if (!product.val()) {
            product.addClass('is-invalid');
            toastr.warning("من فضلك اختر المخزون.");
            return false;
        }
    
        if (!type.val()) {
            type.addClass('is-invalid');
            toastr.warning("من فضلك اختر نوع اللحام.");
            return false;
        }
    
        if (!size.val() || parseFloat(size.val()) <= 0) {
            size.addClass('is-invalid');
            toastr.warning("من فضلك أدخل مقاس اللحام.");
            return false;
        }
    
        if (!price.val() || parseFloat(price.val()) <= 0) {
            price.addClass('is-invalid');
            toastr.warning("من فضلك أدخل سعر بيع اللحام.");
            return false;
        }
    
        return true;
    }
    
    function validateItemCostRow(row) {
    
        let costItem = row.find('.costSelect');
        let payer    = row.find('.effect_cost');
        let amount   = row.find('.amount');
    
        // reset
        costItem.removeClass('is-invalid');
        payer.removeClass('is-invalid');
        amount.removeClass('is-invalid');
    
        if (!costItem.val()) {
            costItem.addClass('is-invalid');
            toastr.warning("من فضلك اختر بند التكلفة.");
            return false;
        }
    
        if (!payer.val()) {
            payer.addClass('is-invalid');
            toastr.warning("من فضلك اختر من سيدفع التكلفة.");
            return false;
        }
    
        if (!amount.val() || parseFloat(amount.val()) <= 0) {
            amount.addClass('is-invalid');
            toastr.warning("من فضلك أدخل مبلغ التكلفة.");
            return false;
        }
    
        return true;
    }
    
    $(document).on('click', '.btn-next', function (e) {
        e.preventDefault();
    
        let isValid = true;
        let invoice_type = $('.invoice_type').val();
    
        if (invoice_type === 'opening_balance'){
            $('.table-items').empty();
            $('.mobile-items').empty();
        }
    
        clearOppositeView();
    
        /* ===============================
        STEP 0 – معلومات الفاتورة
        =============================== */
        if (currentStep === 0) {
            let date = $('input[name="date"]');
            let invoice_type = $('.invoice_type');
    
            if (!validateField(date, "من فضلك اختر تاريخ الفاتورة")) {
                isValid = false;
            }
    
            if (!validateField(invoice_type, "من فضلك اختر نوع الفاتورة")) {
                isValid = false;
            }
        }
    
        /* ===============================
        STEP 1 – الأصناف
        =============================== */
        if (currentStep === 1) {
    
            if (invoice_type !== 'opening_balance') {
    
                let rows = getItemsContainer();
    
                if (rows.length === 0) {
                    toastr.warning("من فضلك أضف صنف واحد على الأقل.");
                    return false;
                }
    
                rows.each(function () {
                    if (!validateItemRow($(this))) {
                        isValid = false;
                        return false; 
                    }
                });
    
                if (!isValid) {
                    toastr.info("من فضلك أملئ الحقول المطلوبة.");
                    return false;
                }
    
            } else {
                if (!$('.final_total').val() || parseFloat($('.final_total').val()) === 0) {
                    toastr.warning("من فضلك أدخل قيمة الرصيد الإفتتاحي.");
                    return false;
                }
            }
        }
    
        /* ===============================
        STEP 2 – التكاليف
        =============================== */
        if (currentStep === 2 && invoice_type !== 'opening_balance') {
            let costRows = isMobile()
                ? $(".mobile-items-cost .item-card")
                : $(".table-cost .cost-table tbody tr");
    
            // ✅ لو مفيش أي تكاليف → عدّي
            if (costRows.length === 0) {
                // لا شيء
            } else {
    
                let isValid = true;
    
                costRows.each(function () {
                    if (!validateItemCostRow($(this))) {
                        isValid = false;
                        return false; // يوقف loop
                    }
                });
    
                if (!isValid) {
                    toastr.info('من فضلك أكمل بيانات بنود التكلفة أو احذف الصف غير المكتمل.');
                    return false;
                }
            }
        }
    
        /* ===============================
        NEXT STEP
        =============================== */
        if (isValid) {
            stepper.next();
            currentStep++;
    
            if (currentStep === 3) {
                updateInvoiceSummary();
    
                $('.btn-next')
                    .attr('type', 'submit')
                    .removeClass('btn-primary btn-next')
                    .addClass('btn-success saveInvoiceBtn')
                    .html("<i data-feather='check-circle'></i> حفظ الفاتورة");
    
                $('#saveAndNewBtn').removeClass('d-none').addClass('d-inline-block');
    
            } else {
                $('.saveInvoiceBtn')
                    .attr('type', 'button')
                    .removeClass('btn-success saveInvoiceBtn')
                    .addClass('btn-primary btn-next')
                    .html("التالي <i data-feather='arrow-left'></i>");
    
                $('#saveAndNewBtn').addClass('d-none');
            }
    
            feather.replace();
        }
    });
    
    // زر السابق
    $(document).on('click', '.btn-prev', function(e) {
        e.preventDefault();
        stepper.previous();
        currentStep--;
    
        // عند الرجوع نخفي زر حفظ وإضافة جديد
        $("#saveAndNewBtn").removeClass('d-inline-block').addClass('d-none');
    
        // ونعيد الزر الأساسي إلى “التالي”
        $('.saveInvoiceBtn')
            .attr('type', 'button')
            .attr('class', 'btn btn-primary btn-next')
            .html("التالي <i data-feather='arrow-left'></i>");
    
        feather.replace();
    });
    
    /* 
        الخطوة الثانية: إضافة أصناف الفاتورة
    */
    $(document).on('click', '.addItems', function () {
    
        // حساب رقم الصف الجديد
        let index = $('.product-item').length;
    
        // HTML الخاص بالصف الجديد
        let newRow = `
            <tr class="product-item">
                <td>
                    <select class="select2 productSelect" name="items[${index}][stock_id]">
                        <option value="">اختر الشحنة</option>
                    </select>
                    <input type="hidden" name="items[${index}][unit_id]" class="form-control unit" />
                </td>
                @role('admin')
                    <td>
                        <input type="text" class="form-control cost_stock" name="items[${index}][cost_stock]" readonly />
                    </td>
                @else
                    <td style="display:none;">
                        <input type="hidden" class="form-control cost_stock" name="items[${index}][cost_stock]" />
                    </td>
                @endrole
                <td>
                    <select class="select2 la7amatType" name="items[${index}][type]">
                        <option value="">اختر نوع اللحام</option>
                        <option value="hot">لحام ساخن</option>
                        <option value="cold">لحام بارد</option>
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control size" name="items[${index}][size]" />
                </td>
                <td>
                    <input type="text" class="form-control sale_price" name="items[${index}][sale_price]" />
                </td>
                <td>
                    <input type="text" class="form-control required_grams" name="items[${index}][required_grams]" readonly />
                </td>
                <td>
                    <input type="text" class="form-control total_price_before_tax" name="items[${index}][total_price_before_tax]" readonly/>
                </td>
                <td>
                    <div class="input-group" style="width: 150px;">
                        <input type="text" class="form-control rate_value" name="items[${index}][tax_rate]" placeholder="الضريبة">
                        <button class="btn btn-outline-primary" type="button">%</button>
                    </div>
                </td>
                <td>
                    <input type="text" class="form-control total_price_after_tax" name="items[${index}][total_price_after_tax]" readonly/>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row">
                        <i data-feather='trash-2'></i>
                    </button>
                </td>
            </tr>
        `;
    
        // إضافة الصف إلى الجدول
        $('.product-table tbody').append(newRow);
    
        // تفعيل أيقونات feather
        feather.replace();
    
        // جلب ستوك المخزن
        $.get('{{ route("getStockLa7amat") }}', function(response) {
            // جلب آخر select مضاف
            const lastProductSelect = $('.productSelect').last();
            if (response.status) {
                lastProductSelect.empty().append(`<option value="">اختر المخزون</option>`);
                response.data.forEach(item => {
                    lastProductSelect.append(`<option value="${item.id}">${item.category.full_path} / ${item.product.name}</option>`);
                });
            } else {
                lastProductSelect.html('<option>حدث خطأ في جلب المخزون</option>');
            }
        });
    
        // تفعيل select2
        $('.product-table tbody .select2').select2({
            dir: "rtl",
            width: '200px'
        });
    });
    
    /* إضافة اصناف الفاتورة من الموبايل  */
    $(document).on('click', '.addItemsMobile', function () {
    
        let index = $('.item-card').length;
    
        let card = `
            <div class="item-card product-item">
                <label>المخزون</label>
                <select class="form-select productSelect" name="items[${index}][stock_id]">
                    <option value="">اختر المخزون</option>
                </select>
                <input type="hidden" name="items[${index}][unit_id]" class="form-control unit" />
    
                @role('admin')
                    <label>التكلفة</label>
                    <input type="text" class="form-control cost_stock" name="items[${index}][cost_stock]" readonly />
                @else
                    <input type="hidden" class="form-control cost_stock" name="items[${index}][cost_stock]" />
                @endrole
    
                <label>نوع اللحام</label>
                <select class="form-select la7amatType" name="items[${index}][type]">
                    <option value="">اختر</option>
                    <option value="hot">لحام ساخن</option>
                    <option value="cold">لحام بارد</option>
                </select>
    
                <label>مقاس اللحام</label>
                <input type="text" class="form-control w-100 size" name="items[${index}][size]">
    
                <label>سعر اللحام</label>
                <input type="text" class="form-control w-100 sale_price" name="items[${index}][sale_price]">
    
                <label>الإجمالي قبل الضريبة</label>
                <input type="text" class="form-control w-100 total_price_before_tax" name="items[${index}][total_price_before_tax]" readonly/>
    
                <div class="input-group">
                    <input type="text" class="form-control rate_value" name="items[${index}][tax_rate]" placeholder="الضريبة">
                    <button class="btn btn-outline-primary" type="button">%</button>
                </div>
    
                <label>الإجمالي بعد الضريبة</label>
                <input type="text" class="form-control w-100 total_price_after_tax" name="items[${index}][total_price_after_tax]" readonly/>
    
                <button type="button" class="btn btn-danger remove-row mt-2">
                    <i data-feather="trash-2"></i> حذف الصنف
                </button>
            </div>
        `;
    
        $('.mobile-items .items-wrapper').append(card);
        feather.replace();
    
        // جلب المخزون
        $.get('{{ route("getStockLa7amat") }}', function(response) {
            // جلب آخر select مضاف
            let lastProductSelect = $('.productSelect').last();
            if(isMobile()){
                lastProductSelect = $('.mobile-items .productSelect').last()
            }
            else {
                lastProductSelect = $('.table-items .productSelect').last()
            }
            if (response.status) {
                lastProductSelect.empty().append(`<option value="">اختر المخزون</option>`);
                response.data.forEach(item => {
                    lastProductSelect.append(`<option value="${item.id}">${item.category.full_path} / ${item.product.name}</option>`);
                });
            } else {
                lastProductSelect.html('<option>حدث خطأ في جلب المخزون</option>');
            }
        });
    });
    
    // حذف الصف
    $(document).on('click', '.remove-row', function () {
        const row = $(this).closest('tr');
        $(this).closest('tr').remove();
        calcAllTotal(row);
        feather.replace();
    });
    
    
    /*
        الخطوة الثالثة: إضافة بنود التكلفة
    */
    $(document).on('click', '.addCost', function(e){
        let index = $('.cost-item').length;
        const exponseItems = @json($exponse_list);
        let options = `<option value="">اختر بند تكلفة</option>`;
        exponseItems.forEach(item => {
            options += `<option value="${item.id}">${item.name}</option>`;
        });
    
        let newRow = `
            <tr class="cost-item">
                <td>
                    <select class="select2 costSelect" name="costs[${index}][exponse_item]">
                        ${options}
                    </select>
                </td>
                <td>
                    <select class="form-select effect_cost" name="costs[${index}][effect_cost]">
                        <option value="supplier">المورد</option>
                        <option value="warehouse">الخزنة</option>
                    </select>                    
                </td>
                <td>
                    <input type="text" class="form-control amount" name="costs[${index}][amount]" />
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row">
                        <i data-feather='trash-2'></i>
                    </button>
                </td>
            </tr>
        `;
    
        // إضافة الصف إلى الجدول
        $('.cost-table tbody').append(newRow);
    
        $('.cost-table tbody .select2').select2({
            dir: "rtl",
            width: '200px'
        });
    
        // تفعيل أيقونات feather
        feather.replace();
    });
    
    $(document).on('click', '.addCostItemsMobile', function(e){
        let index = $('.cost-item').length;
        const exponseItems = @json($exponse_list);
        let options = `<option value="">اختر بند تكلفة</option>`;
        exponseItems.forEach(item => {
            options += `<option value="${item.id}">${item.name}</option>`;
        });
    
        let card = `
            <div class="item-card cost-item">
                <div class="mb-1">
                    <label>اختر بند التكلفة</label>
                    <select class="select2 costSelect" name="costs[${index}][exponse_item]">
                        ${options}
                    </select>
                </div>
                <div class="mb-1">
                    <label>من عليه التكاليف</label>
                    <select class="form-select effect_cost" name="costs[${index}][effect_cost]">
                        <option value="supplier">المورد</option>
                        <option value="warehouse">الخزنة</option>
                    </select>  
                </div>
    
                <div class="mb-1">    
                    <label>المبلغ</label>
                    <input type="text" class="form-control w-100 amount" name="costs[${index}][amount]" />
                </div>   
    
                <button type="button" class="btn btn-danger w-100 remove-cost mt-1">
                    <i data-feather="trash-2"></i> 
                    <span>حذف</span> 
                </button>
            </div>
        `;
    
        // إضافة الصف إلى الجدول
        $('.mobile-items-cost .items-wrapper').append(card);
    
        $('.mobile-items-cost .items-wrapper .select2').select2({
            dir: "rtl",
            width: '100%'
        });
    
        // تفعيل أيقونات feather
        feather.replace();
    });
    
    // حذف التكلفة 
    $(document).on('click', '.remove-cost', function () {
        $(this).closest('.cost-item').remove();
        calcAllTotal();
        feather.replace();
    });
    
    // get stock cost 
    $(document).on('change', '.productSelect', function () {
        let row = $(this).closest('tr');
        if(isMobile()){
            row = $(this).closest(".item-card");
        }
        const stockId = row.find('.productSelect option:selected').val();
    
        $.ajax({
            url: '{{ route("getStocks") }}',
            type: 'POST',
            data: {
                stock_id: stockId,
                _token: $('meta[name="csrf-token"]').attr('content') 
            },
            success: function (response) {
                if(response.status){
                    costPerGram = 0;
                    if(response.stock.unit.symbol === 'k'){
                        costPerGram += parseFloat(response.cost / 1000).toFixed(2);
                        row.find('.cost_stock').val(costPerGram);
                    }
                    else {
                        row.find('.cost_stock').val(response.cost);
                    }
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
        fetchSupplierPrice(row);
    });
    
    // change quantity,sale_price
    $(document).on('input change', '.size, .sale_price, .rate_value, .discount_value, .discount_type', function () {
        calcAllTotal();
    });
    
    function formatNumberValue(value, removeDecimal = false) {
        // إزالة الفواصل لو موجودة
        if (typeof value === 'string') {
            value = value.replace(/,/g, '');
        }
    
        // تحويل لرقم
        let num = parseFloat(value) || 0;
    
        // لو الرقم كبير جدًا
        const max = 9999999999999.99;
        if (num > max) {
            num = max;
        }
    
        if (removeDecimal) {
            // إزالة النقطة العشرية فقط للعرض
            return num.toFixed(2).replace('.', '');
        }
    
        // تنسيق الرقم بخانتين عشريتين
        return num.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    
    // دالة لحساب الجرامات المطلوبة بناءً على نوع اللحام والمقاس
    function calcRequiredGrams(row) {
        const type = row.find('.la7amatType').val();
        const size = parseFloat(row.find('.size').val()) || 0;
    
        let grams = 0;
        if (type === 'hot') {
            grams = (size / 100) * 1500;
        } else if (type === 'cold') {
            grams = (size / 100) * 800;
        }
    
        // حفظ القيمة في حقل مخفي أو في input text
            let gramsInput = row.find('.required_grams');
            if (gramsInput.length === 0) {
                // لو مش موجود نضيفه
                row.append(`
                    <input type="hidden" class="required_grams" name="items[${row.index()}][required_grams]" />
                `);
                gramsInput = row.find('.required_grams');
            }
    
            gramsInput.val(grams.toFixed(2));
            return grams;
    }
    
    // عندما يتغير نوع اللحام
    $(document).on('change', '.la7amatType', function () {
        let row = $(this).closest('tr');
        if(isMobile()){
            row = $(this).closest('.item-card');
        }
        calcRequiredGrams(row);
        const grams = parseFloat(row.find('.required_grams').val()) || 0;
    });
    
    // عندما يتغير المقاس
    $(document).on('input', '.size', function () {
        let row = $(this).closest('tr');
        if(isMobile()){
            row = $(this).closest('.item-card');
        }
        calcRequiredGrams(row);
        const grams = parseFloat(row.find('.required_grams').val()) || 0;
    });
    
    
    function calcAllTotal() {
    
        let totalInvoice   = 0; // إجمالي بعد الضريبة
        let totalBeforeTax = 0; // إجمالي قبل الضريبة
        let totalCost      = 0; // إجمالي تكلفة اللحام
        let finalTotal = 0;
        let invoice_type = $('.invoice_type').val();
    
        if(invoice_type !== 'opening_balance'){
    
            // ==================================================
            // حساب الأصناف
            // ==================================================
            let itemsSelector = isMobile()
                ? '.mobile-items .product-item'
                : 'tr.product-item';
    
            $(itemsSelector).each(function () {
                let row = $(this);
    
                let qtyGrams  = parseFloat(row.find('.required_grams').val()) || 0;
                let size      = parseFloat(row.find('.size').val()) || 0;
                let salePrice = parseFloat(row.find('.sale_price').val()) || 0;
                let costPerGm = Math.abs(parseFloat(row.find('.cost_stock').val()) || 0);
                let rateValue = parseFloat(row.find('.rate_value').val()) || 0;
    
                // تكلفة اللحام
                let itemCost = qtyGrams * costPerGm;
                totalCost += itemCost;
    
                // قبل الضريبة
                let rowBeforeTax = size * salePrice;
                totalBeforeTax += rowBeforeTax;
                row.find('.total_price_before_tax')
                    .val(formatNumberValue(rowBeforeTax));
    
                // بعد الضريبة
                let rowAfterTax = rowBeforeTax * (1 + rateValue / 100);
                totalInvoice += rowAfterTax;
                row.find('.total_price_after_tax')
                    .val(formatNumberValue(rowAfterTax));
            });
    
            // تقريب
            totalInvoice   = +totalInvoice.toFixed(2);
            totalBeforeTax = +totalBeforeTax.toFixed(2);
            totalCost      = +totalCost.toFixed(2);
    
            // ==================================================
            // الخصم (من قبل الضريبة)
            // ==================================================
            let discountAmount = 0;
            let enableDiscount = $('#enable_discount').is(':checked');
            let discountValue  = parseFloat($('.discount_value').val()) || 0;
            let discountType   = $('.discount_type').val();
    
            if (enableDiscount) {
                discountAmount = discountType === '%'
                    ? totalBeforeTax * (discountValue / 100)
                    : discountValue;
            }
    
            discountAmount = +discountAmount.toFixed(2);
    
            // ==================================================
            // تكاليف الخزنة فقط
            // ==================================================
            let totalWarehouseCost = 0;
    
            let costSelector = isMobile()
                ? '.mobile-items-cost .cost-item'
                : 'tr.cost-item';
    
            $(costSelector).each(function () {
                let row = $(this);
                let effectCost = row.find('.effect_cost').val();
                let amount = parseFloat(row.find('.amount').val()) || 0;
    
                if (effectCost === 'warehouse') {
                    totalWarehouseCost += amount;
                }
            });
    
            totalWarehouseCost = totalWarehouseCost.toFixed(2);
    
            // ==================================================
            // الحسابات النهائية
            // ==================================================
            finalTotal = totalInvoice - discountAmount;
    
            let finalProfit = (totalBeforeTax - totalCost - discountAmount) - totalWarehouseCost;
    
            finalTotal  = finalTotal.toFixed(2);
            finalProfit = finalProfit.toFixed(2);
    
            // ==================================================
            // تعبئة الحقول
            // ==================================================
            $('.inv_total').val(formatNumberValue(totalInvoice));
            $('.final_total').val(formatNumberValue(finalTotal));
            $('.cost_all_items').val(formatNumberValue(totalCost));
            $('.total_profit').val(formatNumberValue(finalProfit));
        }
        else {
            finalTotal = $('.start_Balance').val();
            $(".inv_total").val(formatNumberValue(finalTotal));
            $(".final_total").val(formatNumberValue(finalTotal));
        }
    
        
    
        // ==================================================
        // Debug (اختياري)
        // ==================================================
        /*
        console.table({
            totalBeforeTax,
            totalInvoice,
            totalCost,
            totalWarehouseCost,
            discountAmount,
            finalProfit
        });
        */
    }
    
    
    $(document).on('keyup change', '.amount, .effect_cost', function () {
        calcAllTotal();
    });
    
    // تحديث الفاتورة 
    function updateInvoiceSummary() {
    
        let html = '';
    
        // ============================
        // 1️⃣ تفاصيل الفاتورة الأساسية
        // ============================
        const supplier = $('select[name="supplier_id"] option:selected').text() || $('input[name="supplier_name"]').val();
        const date = $('input[name="date"]').val();
        const type = $('select[name="invoice_type"] option:selected').text();
        const wallet = $('#wallet_id option:selected').text().trim() === '-- اختر محفظة --' ? 'لا يوجد' : $('#wallet_id option:selected').text();
        const invoiceTypeValue = $('select[name="invoice_type"]').val();
    
        // حالة الرصيد الافتتاحي
        if (invoiceTypeValue === 'opening_balance') {
    
            const final_total_raw = $('.start_Balance').val() || 0;
    
            html += `
                <div class="card mb-2 border border-primary">
                    <div class="card-header mb-1 bg-light"><strong>تفاصيل الفاتورة</strong></div>
                    <div class="card-body">
                        <p><strong>المورد:</strong> ${supplier}</p>
                        <p><strong>تاريخ الفاتورة:</strong> ${date}</p>
                        <p><strong>نوع الفاتورة:</strong> ${type}</p>
                        <p><strong>المحفظة:</strong> ${wallet}</p>
                        <p><strong>إجمالي الرصيد الافتتاحي:</strong> ${final_total_raw} EGP</p>
                    </div>
                </div>
            `;
    
            $('#invoice-summary').html(html);
            return;
        }
    
        // ============================
        // 2️⃣ كارت تفاصيل الفاتورة
        // ============================
        html += `
            <div class="card mb-2 border border-primary">
                <div class="card-header mb-1 text-white bg-primary"><strong>تفاصيل الفاتورة</strong></div>
                <div class="card-body">
                    <p><strong>المورد:</strong> ${supplier}</p>
                    <p><strong>تاريخ الفاتورة:</strong> ${date}</p>
                    <p><strong>نوع الفاتورة:</strong> ${type}</p>
                    <p><strong>المحفظة:</strong> ${wallet}</p>
                </div>
            </div>
        `;
    
    
        // ============================
        // 3️⃣ جدول الأصناف — خاص باللحام
        // ============================
        let itemsHtml = '';
        if(isMobile()){
            $('.mobile-items .item-card').each(function () {
                const stock = $(this).find('.productSelect option:selected').text();
                const la7amatType = $(this).find('.la7amatType option:selected').text();
                const size = $(this).find('.size').val() || 0;
                const price = $(this).find('.sale_price').val() || 0;
                const total_before = $(this).find('.total_price_before_tax').val() || 0;
                const tax = $(this).find('.rate_value').val() || 0;
                const total_after = $(this).find('.total_price_after_tax').val() || 0;
    
                itemsHtml += `
                    <tr>
                        <td>${stock}</td>
                        <td>${la7amatType}</td>
                        <td>${size}</td>
                        <td>${price}</td>
                        <td>${total_before}</td>
                        <td>${tax}%</td>
                        <td>${total_after}</td>
                    </tr>
                `;
            });
        }
        else {
            $('tr.product-item').each(function () {
                const stock = $(this).find('.productSelect option:selected').text();
                const la7amatType = $(this).find('.la7amatType option:selected').text();
                const size = $(this).find('.size').val() || 0;
                const price = $(this).find('.sale_price').val() || 0;
                const total_before = $(this).find('.total_price_before_tax').val() || 0;
                const tax = $(this).find('.rate_value').val() || 0;
                const total_after = $(this).find('.total_price_after_tax').val() || 0;
    
                itemsHtml += `
                    <tr>
                        <td>${stock}</td>
                        <td>${la7amatType}</td>
                        <td>${size}</td>
                        <td>${price}</td>
                        <td>${total_before}</td>
                        <td>${tax}%</td>
                        <td>${total_after}</td>
                    </tr>
                `;
            });
        }
    
        if (!itemsHtml) {
            itemsHtml = `<tr><td colspan="7" class="text-center text-muted">لا توجد أصناف مضافة</td></tr>`;
        }
    
        html += `
            <div class="card mb-2 border border-primary">
                <div class="card-header bg-light"><strong>أصناف اللحام</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th>المخزون</th>
                                    <th>نوع اللحام</th>
                                    <th>المقاس</th>
                                    <th>السعر</th>
                                    <th>الإجمالي قبل الضريبة</th>
                                    <th>الضريبة</th>
                                    <th>الإجمالي بعد الضريبة</th>
                                </tr>
                            </thead>
                            <tbody>${itemsHtml}</tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
    
    
        // ============================
        // 4️⃣ بنود التكلفة
        // ============================
        let costsHtml = "";
        let totalSupplierCosts = 0;
    
        $('.cost-item').each(function () {
            const item = $(this).find('.costSelect option:selected').text();
            const srcVal = $(this).find('.effect_cost').val();
            const srcText = $(this).find('.effect_cost option:selected').text();
            const amount = parseFloat($(this).find('.amount').val()) || 0;
    
            if (srcVal === "supplier") {
                totalSupplierCosts += amount;
            }
    
            costsHtml += `
                <tr>
                    <td>${item}</td>
                    <td>${srcText}</td>
                    <td>${amount}</td>
                </tr>
            `;
        });
    
        if (!costsHtml) {
            costsHtml = `<tr><td colspan="3" class="text-center text-muted">لا توجد تكاليف مضافة</td></tr>`;
        }
    
        html += `
            <div class="card mb-2 border border-primary">
                <div class="card-header bg-light"><strong>التكاليف الإضافية</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th>البند</th>
                                    <th>الجهة</th>
                                    <th>المبلغ</th>
                                </tr>
                            </thead>
                            <tbody>${costsHtml}</tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
    
    
        // ============================
        // 5️⃣ الحسابات النهائية
        // ============================
    
        // تحويل كل الأرقام
        let inv_total = parseFloat(($('.inv_total').val() || "0").replace(/,/g, '')) || 0;
        let discount_value = parseFloat(($('.discount_value').val() || "0").replace(/,/g, '')) || 0;
        let final_total = parseFloat(($('.final_total').val() || "0").replace(/,/g, '')) || 0;
        let total_profit = parseFloat(($('.total_profit').val() || "0").replace(/,/g, '')) || 0;
    
        const discount_type = $('.discount_type').val();
        const enableDiscount = $('#enable_discount').is(':checked');
    
        // 🔥 إجمالي المورد النهائي
        let final_with_costs = final_total + totalSupplierCosts;
    
    
        // ========== مع خصم ==========
        if (enableDiscount) {
    
            let discountApplied = 0;
    
            if (discount_type === "%") {
                discountApplied = inv_total * (discount_value / 100);
            } else {
                discountApplied = discount_value;
            }
    
            html += `
                <div class="card mb-2 border border-primary">
                    <div class="card-header mb-1 bg-light"><strong>ملخص الخصم والإجماليات</strong></div>
                    <div class="card-body">
                        <p><strong>إجمالي قبل الخصم:</strong> ${inv_total} EGP</p>
                        <p><strong>نوع الخصم:</strong> ${discount_type === '%' ? 'نسبة مئوية' : 'قيمة ثابتة'}</p>
                        <p><strong>الخصم المطبق:</strong> ${discountApplied} EGP</p>
                        <p><strong>الإجمالي النهائي:</strong> ${formatNumberValue(final_with_costs)} EGP</p>
                    </div>
                </div>
            `;
    
        } else {
            // ========== بدون خصم ==========
            html += `
                <div class="card mb-2 border border-primary">
                    <div class="card-header mb-1 bg-light"><strong>ملخص الفاتورة</strong></div>
                    <div class="card-body">
                        <p><strong>الإجمالي النهائي شامل التكاليف:</strong> ${formatNumberValue(final_with_costs)} EGP</p>
                    </div>
                </div>
            `;
        }
    
    
        // ============================
        // 6️⃣ حساب الربح (للأدمِن)
        // ============================
    
        let totalWarehouseCosts = 0;
    
        if(isMobile()){
            $('.mobile-items-cost .cost-item').each(function () {
                if ($(this).find('.effect_cost').val() === 'warehouse') {
                    totalWarehouseCosts += parseFloat($(this).find('.amount').val()) || 0;
                }
            });
        }
        else {
            $('.cost-table .cost-item').each(function () {
                if ($(this).find('.effect_cost').val() === 'warehouse') {
                    totalWarehouseCosts += parseFloat($(this).find('.amount').val()) || 0;
                }
            });
        }
    
    
        html += `
            @role("admin")
                <div class="card mb-2 border border-success">
                    <div class="card-header mb-1 bg-success text-white"><strong>صافي الربح بعد خصم تكاليف الخزنة</strong></div>
                    <div class="card-body">
                        <p><strong>صافي الربح النهائي:</strong> ${(total_profit).toFixed(2)} EGP</p>
                    </div>
                </div>
            @endrole("admin")
        `;
    
    
        // ============================
        // تحديث HTML النهائي
        // ============================
        $('#invoice-summary').html(html);
    }
    
    
    let submitType = 'normal'; // القيمة الافتراضية
    
    $(document).on('click', '#saveInvoiceBtn', function() {
        submitType = 'normal'; // حفظ عادي مع الانتقال
    });
    
    $(document).on('click', '#saveAndNewBtn', function() {
        submitType = 'new'; // حفظ وإضافة فاتورة جديدة
    });
    
    $('#invoiceForm').on('submit', function(e) {
        e.preventDefault();
    
        let form = $(this);
        let formData = new FormData(this);
        let message = "";
    
        // لو كل شيء تمام → تنفيذ الحفظ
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
    
                        if (submitType === 'normal' && response.redirect) {
                            // حفظ عادي → الانتقال للصفحة المحددة
                            window.location.href = response.redirect;
                        } else if (submitType === 'new') {
                            // حفظ وإضافة جديدة → تفريغ الفورم فقط
                            form[0].reset();
                            $('.table tbody').empty();
                            setTimeout(function() {
                                location.reload();
                            }, 2000);
                        }
                    } else {
                        toastr.error(response.message || "حدث خطأ أثناء حفظ الفاتورة");
                    }
                },
                error: function(xhr) {
                    $("#loading-excute").hide(500);
                    $(".btnSubmit").prop("disabled", false);
                    console.log(xhr)
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(key, error){
                            toastr.error(error[0]);
                        });
                    } else {
                        toastr.error("حدث خطأ ما برجاء الإتصال بالدعم");
                    }
                },
                complete: function(){
                    $('#loading-excute').fadeOut(500);
                    $(".btnSubmit").prop("disabled", false);
                    feather.replace();
                }
            });
        }
    });
    $(document).on('input change', '.is-invalid', function () {
        $(this).removeClass('is-invalid');
    });
});

</script>
    
    
@endsection

