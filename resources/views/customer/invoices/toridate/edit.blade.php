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
            width: 100%;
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
                    <li class="breadcrumb-item"><a href="#">صفحة تعديل فواتير التوريدات</a></li>
                    <li class="breadcrumb-item active">{{ $invoice->code }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="content-header-right text-md-end col-md-3 col-12 d-block">
    <div class="mb-1 breadcrumb-right">
        <a href="{{ url()->previous() }}" class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle waves-effect waves-float waves-light">
            <i data-feather='x-circle'></i>
            <span>إلغاء</span>
        </a>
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
        <form method="POST" action="{{ route('customer.invoice.update') }}" id="invoiceForm">
            @csrf
            <input type="hidden" value="{{ $invoice->id }}" name="invoice_id">
            <input type="hidden" value="toridate" name="category">
            <div class="bs-stepper-content">
                <!-- Step 1 -->
                <div id="invoice-details" class="content fade active" role="tabpanel">
                    <div class="content-header">
                        <h5 class="mb-0">تفاصيل الفاتورة</h5>
                        <small class="text-muted">ادخل تفاصيل الفاتورة.</small>
                    </div>
                    <div class="row">
                        <div class="mb-1 col-md-6">
                            <label class="form-label" for="name">العميل</label>
                            <select name="customer_id" class="form-select select2 CustomerSelect" required>
                                <option value="">أختر العميل ...</option>

                                @foreach ($customer_list as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ $invoice->customer_id == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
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
                    @if ($invoice->type !== 'opening_balance')
                        <div class="table-items d-none d-md-block">
                            <div class="mb-2">
                                <button type="button" class="addItems btn btn-success">
                                    <i data-feather='plus-circle'></i> إضافة صنف جديد
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered product-table">
                                     <thead>
                                        <th>المخزون</th>
                                        <th>الكمية المتاحة في المخزن</th>
                                        @role('admin')
                                            <th>التكلفة</th>
                                        @endrole
                                        <th>العرض</th>
                                        <th>الطول</th>
                                        <th>الكمية</th>
                                        <th>سعر البيع</th>
                                        <th>الإجمالي</th>
                                        <th>الضريبة</th>
                                        <th>الإجمالي بعد الضريبة</th>
                                        @role('admin')
                                            <th>هامش الربح للوحدة</th>
                                            <th>إجمالي هامش الربح</th>
                                        @endrole
                                        <th>حذف</th>
                                    </thead>
                                
                                    <tbody>
                                        @foreach ($invoice->items as $index => $item)
                                            <tr class="product-item">
                                                {{-- stock_id --}}
                                                <td>
                                                    <select class="select2 productSelect" name="items[{{ $index }}][stock_id]" style="min-width:200px;" required>
                                                        <option value="{{ $item->stock_id }}" selected>
                                                            {{ $item->stock->category->full_path ?? $item->stock->category->name }} / 
                                                            {{ $item->stock->product->name }}
                                                        </option>
                                                    </select>
                                                    <input type="hidden" name="items[{{ $index }}][unit_id]" value="{{ $item->unit_id }}" class="unit" />
                                                    <input type="hidden" class="form-control unit_symbol" value="{{ $item->unit->symbol }}"/>
                                                </td>

                                                {{-- الكمية المتاحة --}}
                                                <td>
                                                    <input type="text" class="form-control stock_available" name="items[{{ $index }}][stock_available]" value="{{ $item->stock_available }}" readonly />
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
                                                {{-- العرض --}}

                                                <td>
                                                    <input type="text" class="form-control size" name="items[{{ $index }}][size]" value="{{ $item->size ?? 0}}" @if(str_contains($item->stock->category->full_path, 'بكر')) readonly @endif  />
                                                </td>

                                                {{-- الطول --}}

                                                <td>
                                                    <input type="text" class="form-control length" name="items[{{ $index }}][length]" value="{{ $item->length ?? 0}}" @if(str_contains($item->stock->category->full_path, 'بكر')) readonly @endif />
                                                </td>
                                
                                                {{-- الكمية --}}
                                                <td>
                                                    <input type="text" class="form-control quantity" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" required />
                                                </td>
                                
                                                {{-- سعر البيع --}}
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

                                                @role('admin')
                                                    {{-- هامش الربح للوحدة --}}
                                                    <td>
                                                        <input type="text" class="form-control profit_unit" name="items[{{ $index }}][profit_unit]" value="{{ $item->profit_unit }}" readonly />
                                                    </td>

                                                    {{-- إجمالي هامش الربح --}}
                                                    <td>
                                                        <input type="text" class="form-control total_profit_item" name="items[{{ $index }}][total_profit_item]" value="{{ $item->total_profit_item }}" readonly />
                                                    </td>
                                                @endrole

                                                {{-- حذف الصف --}}
                                                <td class="text-center">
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
                                            <input type="hidden" class="form-control unit_symbol" value="{{ $item->unit->symbol }}"/>
                                        </div>
                                        <div class="mb-1">
                                            <label>الكمية المتاحة في المخزن</label>
                                            <input type="text" class="form-control stock_available" name="items[{{ $index }}][stock_available]" value="{{ $item->stock_available }}" readonly />
                                        </div>
                                        @role('admin')
                                            <div class="mb-1">
                                                <label>التكلفة</label>
                                                <input type="text" class="form-control cost_stock" name="items[{{ $index }}][cost_stock]" value="{{ $item->cost_stock }}" />
                                            </div>
                                        @else 
                                            <input type="hidden" class="form-control cost_stock" name="items[{{ $index }}][cost_stock]" value="{{ $item->cost_stock }}" />
                                        @endrole

                                        <div class="mb-1">
                                            <label>العرض</label>
                                            <input type="text" class="form-control size" name="items[{{ $index }}][size]" value="{{ $item->size ?? 0}}" @if(str_contains($item->stock->category->full_path, 'بكر')) readonly @endif  />
                                        </div>

                                        <div class="mb-1">
                                            <label>الطول</label>
                                            <input type="text" class="form-control length" name="items[{{ $index }}][length]" value="{{ $item->length ?? 0}}" @if(str_contains($item->stock->category->full_path, 'بكر')) readonly @endif />
                                        </div>

                                        <div class="mb-1">
                                            <label>الكمية</label>
                                            <input type="text" class="form-control quantity" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" />    
                                        </div>

                                        <div class="mb-1">
                                            <label>سعر بيع الوحدة</label>
                                            <input type="text" class="form-control sale_price" name="items[{{ $index }}][sale_price]" value="{{ $item->sale_price }}" />
                                        </div>

                                        <div class="mb-1">
                                            <label>الإجمالي قبل الضريبة</label>
                                            <input type="text" class="form-control total_price_before_tax" name="items[{{ $index }}][total_price_before_tax]" value="{{ $item->total_price_before_tax }}" readonly /> 
                                       </div>

                                        <div class="mb-1">
                                            <div class="input-group">
                                                <input type="number" step="0.01" class="form-control rate_value" name="items[{{ $index }}][tax_rate]" value="{{ $item->tax_rate }}" />
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-1">
                                            <label>الإجمالي بعد الضريبة</label>
                                            <input type="text" class="form-control total_price_after_tax" name="items[{{ $index }}][total_price_after_tax]" value="{{ $item->total_price_after_tax }}" readonly />
                                        </div>

                                        @role('admin')
                                            <div class="mb-1">
                                                <label>هامش ربح الوحدة</label>
                                                <input type="text" class="form-control profit_unit" name="items[{{ $index }}][profit_unit]" value="{{ $item->profit_unit }}" readonly />
                                            </div>

                                            <div class="mb-1">
                                                <label>إجمالي هامش الربح</label>
                                                <input type="text" class="form-control total_profit_item" name="items[{{ $index }}][total_profit_item]" value="{{ $item->total_profit_item }}" readonly />
                                            </div>
                                        @endrole

                                        <div class="mb-1">
                                            <button type="button" class="btn btn-danger remove-row w-100">
                                                <i data-feather="trash-2"></i> 
                                                <span>حذف الصنف</span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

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
                                            name="final_total"
                                            readonly 
                                            value="{{ $invoice->final_total }}"
                                        >
                                    </div>
                                </div>
                            </div>
                            
                            <input type="hidden" class="total_profit" name="total_profit" value="{{ $invoice->total_profit }}">
                            <input type="hidden" class="additional_cost" name="additional_cost" value="{{ $invoice->cost_price }}">
                        </div>
                        
                    @else
                        <div class="OpeningBalance mb-2">
                             <label class="form-label">إجمالي الفاتورة النهائي</label>
                            <input type="text" class="form-control start_Balance" placeholder="قيمة الرصيد الإفتتاحي" name="start_Balance" value="{{ $invoice->final_total }}" inputmode="decimal" pattern="^\d*\.?\d*$" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">                      
                        </div>  
                        <label class="form-label">إجمالي الفاتورة النهائي</label>
                        <input 
                            type="text" 
                            class="form-control final_total" 
                            readonly 
                            value="{{ $invoice->final_total }}"
                        >
                    @endif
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
                                            <option value="customer" {{ $cost->effect_cost === 'customer' ? 'selected' : '' }}>
                                                العميل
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
                                            <option value="customer" {{ $cost->effect_cost === 'customer' ? 'selected' : '' }}>
                                                العميل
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
        width: '100%'
    });

    $('.mobile-items .item-card .select2').select2({
        dir: "rtl",
        width: '100%'
    });

    $('.mobile-items-cost .cost-item .select2').select2({
        dir: "rtl",
        width: '100%'
    });

    // flatpickr
    flatpickr(".dateForm", {
        dateFormat: "Y-m-d",
    });
});
</script>
<script>
$(function(){
    function isMobile() {
        return $(window).width() < 768;
    }
    function fetchCustomerPrice(row) {
        let customer_id = $('.customer_id').val();     
        let stock_id  = row.find('.productSelect').val();

        if (customer_id && stock_id) {
            $.ajax({
                url: "{{ route('customer.price.get') }}", 
                method: "GET",
                data: {
                    customer_id: customer_id,
                    stock_id: stock_id,
                },
                success: function(response) {
                    if (response.price !== null) {
                        row.find('.sale_price').val(response.price);
                    } else {
                        row.find('.sale_price').val(0);
                        toastr.info("لا يوجد سعر مسجل لهذا المنتج مع العميل المختار");
                    }
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
    }
    // دالة التحقق من الحقول 
    function validateField($field, message) {
        let value = $field.val();
        $field.removeClass("is-invalid"); // إزالة الكلاس القديم لو موجود
        $field.next(".invalid-feedback").remove(); // إزالة الرسالة السابقة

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

    var stepper = new Stepper(document.querySelector('.bs-stepper'));
    let currentStep = stepper._currentIndex;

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
    });


    $(document).on('change', '.invoice_type', function(e){
        if($(this).val() === 'opening_balance'){
            $(".OpeningBalance").show();
            $(".table-items").hide();
            $(".tax-input").hide();
            $("#enable_discount").prop('disabled', false);
        }
        else if($(this).val() === 'credit' || $(this).val() === 'cash'){
            $(".OpeningBalance").hide();
            $(".table-items").show();
            $(".tax-input").hide();
            $("#enable_discount").prop('disabled', false);
        }
        else {
            $(".OpeningBalance").hide();
            $(".table-items").html(`<div class="alert alert-info text-center p-1">سيتم تسجيل فقط القيمة الضريبية للفاتورة بدون أصناف </div>`)
            $(".tax-input").show();
            $("#enable_discount").prop('disabled', true);
            $("#invoice-cost").html(`<div class="alert alert-info text-center p-1">لا يوجد تكاليف في الفاتورة الضريبية</div>`);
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
        } else {
            $('.mobile-items .items-wrapper').empty();
        }
    }

    function validateItemRow(row) {
        let isValid = true;

        let product  = row.find('.productSelect');
        let type     = row.find('.la7amatType');
        let size     = row.find('.size');
        let length     = row.find('.length');
        let quantity     = row.find('.quantity');
        let price    = row.find('.sale_price');

        // reset
        product.removeClass('is-invalid');
        type.removeClass('is-invalid');
        size.removeClass('is-invalid');
        length.removeClass('is-invalid');
        price.removeClass('is-invalid');

        if (!product.val()) {
            product.addClass('is-invalid');
            toastr.warning("من فضلك اختر المخزون.");
            return false;
        }

        if (row.find('.productSelect option:selected').text().includes('سيور')) {
            console.log(row.find('.productSelect').text());
            if(!length.val() || parseFloat(length.val()) <= 0){
                length.addClass('is-invalid');
                toastr.warning("من فضلك ادخل طول السير المطلوب .");
                return false;
            }
        }
        else {
            if(!quantity.val() || parseFloat(quantity.val()) <= 0){
                quantity.addClass('is-invalid');
                toastr.warning("من فضلك ادخل طول الكمية المطلوب .");
                return false;
            }
        }

        if (!price.val() || parseFloat(price.val()) <= 0) {
            price.addClass('is-invalid');
            toastr.warning("من فضلك أدخل سعر بيع الوحدة.");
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
            if (invoice_type === 'cash' || invoice_type === 'credit') {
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

            } 
            else if (invoice_type === 'opening_balance') {
                if (!$('.final_total').val() || parseFloat($('.final_total').val()) === 0) {
                    toastr.info("من فضلك أدخل قيمة الرصيد الإفتتاحي.");
                    return false;
                }
            }
            else {
                if(!$(".inv_total").val() || $(".inv_total").val() <= 0){
                    toastr.warning("من فضلك قم بكتابة قيمة الفاتورة الضريبية !");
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
                calcAllTotal();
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

    //  زر السابق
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
                    <select class="select2 productSelect" name="items[${index}][stock_id]" style="min-width:200px;">
                        <option value="">جارى التحميل ...</option>
                    </select>
                    <input type="hidden" name="items[${index}][unit_id]" class="form-control unit" />
                    <input type="hidden" class="form-control unit_symbol" />
                    <input type="hidden" class="form-control cost_stock" name="items[${index}][cost_stock]" />
                </td>
                @role('admin')
                    <td>
                        <input type="text" class="form-control cost_stock" name="items[${index}][cost_stock]" readonly />
                    </td>
                @endrole
                <td>
                    <input type="text" class="form-control stock_available" name="items[${index}][stock_available]" readonly />
                </td>
                <td>
                    <input type="text" class="form-control size" name="items[${index}][size]" />
                </td>
                <td>
                    <input type="text" class="form-control length" name="items[${index}][length]" />
                </td>
                <td>
                    <input type="text" class="form-control quantity" name="items[${index}][quantity]" />
                </td>
                <td>
                    <input type="text" class="form-control sale_price" name="items[${index}][sale_price]" />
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
                @role('admin')
                    <td>
                        <input type="text" class="form-control profit_unit" name="items[${index}][profit_unit]" readonly/>
                    </td>
                    <td>
                        <input type="text" class="form-control total_profit_item" name="items[${index}][total_profit_item]" readonly/>
                    </td>
                @else 
                    <td style="display:none;">
                        <input type="text" class="form-control profit_unit" name="items[${index}][profit_unit]" readonly/>
                        <input type="text" class="form-control total_profit_item" name="items[${index}][total_profit_item]" readonly/>
                    </td>
                @endrole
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
        $.get('{{ route("getStockProducts") }}', function(response) {
            const lastProductSelect = $('.productSelect').last();
            if (response.status) {
                lastProductSelect.empty().append(`<option value="">اختر المخزون</option>`);
                response.data.forEach(item => {
                    // إضافة الطول والعرض بجانب الاسم
                    const sizeText = item.length && item.size 
                        ? ` / ${item.length} × ${item.size}`
                        : ''; // إذا لم يكن موجود، لا يضيف شيء

                    lastProductSelect.append(`
                        <option value="${item.id}">
                            ${item.category.full_path} / ${item.product.name}${sizeText}
                        </option>
                    `);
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
                <div class="mb-1">
                    <label>المخزون</label>
                    <select class="select2 productSelect" name="items[${index}][stock_id]">
                        <option value="">جارى التحميل ...</option>
                    </select>
                    <input type="hidden" name="items[${index}][unit_id]" class="form-control unit" />
                    <input type="hidden" class="form-control unit_symbol" />
                </div>
                @role('admin')
                    <div class="mb-1">
                        <label>التكلفة</label>
                        <input type="text" class="form-control cost_stock" name="items[${index}][cost_stock]" readonly />
                    </div>
                @else
                    <input type="hidden" class="form-control cost_stock" name="items[${index}][cost_stock]" />
                @endrole

                <div class="mb-1">
                    <label>الكمية المتاحة في المخزن</label>
                    <input type="text" class="form-control stock_available" name="items[${index}][stock_available]" readonly />
                </div>

                <div class="mb-1">
                    <label>العرض</label>
                    <input type="text" class="form-control size" name="items[${index}][size]" />
                </div>

                <div class="mb-1">
                    <label>الطول</label>
                    <input type="text" class="form-control length" name="items[${index}][length]" />
                </div>

                <div class="mb-1">
                    <label>الكمية</label>
                    <input type="text" class="form-control quantity" name="items[${index}][quantity]" />
                </div>

                <div class="mb-1">
                    <label>سعر بيع الوحدة</label>
                    <input type="text" class="form-control sale_price" name="items[${index}][sale_price]" />
                </div>

                <div class="mb-1">
                    <label>الإجمالي قبل الضريبة</label>
                    <input type="text" class="form-control total_price_before_tax" name="items[${index}][total_price_before_tax]" readonly/>
                </div>

                <div class="mb-1">
                    <div class="input-group">
                        <input type="text" class="form-control rate_value" name="items[${index}][tax_rate]" placeholder="الضريبة">
                        <button class="btn btn-outline-primary" type="button">%</button>
                    </div>
                </div>

                <div class="mb-1">
                    <label>الإجمالي بعد الضريبة</label>
                    <input type="text" class="form-control total_price_after_tax" name="items[${index}][total_price_after_tax]" readonly/>
                </div>

                @role('admin')
                    <div class="mb-1">
                        <label>هامش الربح للوحدة</label>
                        <input type="text" class="form-control profit_unit" name="items[${index}][profit_unit]" readonly/>
                    </div>
                    <div class="mb-1">
                        <label>إجمالي هامش الربح</label>
                        <input type="text" class="form-control total_profit_item" name="items[${index}][total_profit_item]" readonly/>
                    </div>
                @else 
                    <div class="mb-1" style="display: none;">
                        <label>هامش الربح للوحدة</label>
                        <input type="text" class="form-control profit_unit" name="items[${index}][profit_unit]" readonly/>
                    </div>
                    <div class="mb-1" style="display: none;">
                        <label>إجمالي هامش الربح</label>
                        <input type="text" class="form-control total_profit_item" name="items[${index}][total_profit_item]" readonly/>
                    </div>
                @endrole

                <div class="mb-1">
                    <button type="button" class="btn btn-danger w-100 remove-row">
                        <i data-feather="trash-2"></i> 
                        <span>حذف الصنف</span>
                    </button>
                </div>

            </div>
        `;

        $('.mobile-items .items-wrapper').append(card);
        feather.replace();

        // جلب المخزون
        $.get('{{ route("getStockProducts") }}', function(response) {
            const lastProductSelect = $('.productSelect').last();
            if (response.status) {
                lastProductSelect.empty().append(`<option value="">اختر المخزون</option>`);
                response.data.forEach(item => {
                    // إضافة الطول والعرض بجانب الاسم
                    const sizeText = item.length && item.size 
                        ? ` / ${item.length} × ${item.size}`
                        : ''; // إذا لم يكن موجود، لا يضيف شيء

                    lastProductSelect.append(`
                        <option value="${item.id}">
                            ${item.category.full_path} / ${item.product.name}${sizeText}
                        </option>
                    `);
                });
            } else {
                lastProductSelect.html('<option>حدث خطأ في جلب المخزون</option>');
            }
        });

        $('.product-item .select2').select2({
            dir: "rtl",
            width: '100%'
        });
    });

    // حذف الصف
    $(document).on('click', '.remove-row', function () {
        const row = $(this).closest('tr');
        $(this).closest('tr').remove();
        calcAllTotal(row);
        feather.replace();
    });

    $(document).on('click', '.remove-row', function () {
        $(this).closest('.product-item').remove();
        calcAllTotal();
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
                        <option value="customer">العميل</option>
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
                        <option value="customer">العميل</option>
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


    // get all stock 
    $(document).on('change', '.productSelect', function () {
        let row = $(this).closest('tr')
        if(isMobile()){
            row = $(this).closest('.item-card');
        }

        let stockId = row.find('.productSelect option:selected').val();

        $.ajax({
            url: '{{ route("getStocks") }}',
            type: 'POST',
            data: {
                stock_id: stockId,
                _token: $('meta[name="csrf-token"]').attr('content') 
            },
            success: function (response) {
                if(response.status){
                    row.find('.cost_stock').val(response.cost)
                    row.find('.unit').val(response.stock.unit_id)
                    row.find('.unit_symbol').val(response.stock.unit.symbol)
                    row.find('.size').val(response.stock.size).prop('readonly', true);
                    row.find('.stock_available').val(response.available_quantity);
                    if(response.stock.unit.symbol === 'cm'){
                        row.find('.quantity').prop('readonly', true);
                        row.find('.length').val(0).prop('readonly', false);
                    }
                    else {
                        row.find('.quantity').prop('readonly', false);
                        row.find('.length').val(response.stock.length).prop('readonly', true);
                    }
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
        fetchCustomerPrice(row);
    });

    $(document).on('input change', '.quantity, .length, .sale_price, .rate_value, .discount_value, .discount_type', function () {
        calcAllTotal();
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

    $(document).on('change', '#enable_discount', function(e){
        calcAllTotal();
    })

    $(document).on('input', '.tax_value', function(e){
        calcAllTotal();
    })

    function calcAllTotal() {
            let totalInvoice = 0;   // إجمالي الفاتورة بعد الضريبة
            let totalCost = 0;      // مجموع تكلفة كل الأصناف
            let totalProfit = 0;    // مجموع أرباح الأصناف
            let invoice_type = $('.invoice_type').val();
            let additional_cost_customer = 0;
            let additional_cost_warehouse = 0;

            // حساب مجموع التكاليف علي العميل فقط 
            $('.cost-item').each(function () {
                if ($(this).find('.effect_cost').val() === 'customer') {
                    additional_cost_customer += parseFloat($(this).find('.amount').val()) || 0;
                }

                if ($(this).find('.effect_cost').val() === 'warehouse') {
                    additional_cost_warehouse += parseFloat($(this).find('.amount').val()) || 0;
                }
            });

            
            if(invoice_type === 'tax'){
                totalInvoice = $(".tax_value").val();
                $(".inv_total").val(parseFloat(totalInvoice).toFixed(2));
                return false;
            }

            if(isMobile()){
                $('.items-wrapper .item-card').each(function () {
                    let row = $(this);

                    // تحديد الكمية المستخدمة فعليًا حسب نوع المنتج
                    let productName = row.find('.productSelect option:selected').text();
                    let qty = 0;

                    if (productName.includes('سيور')) {
                        qty = parseFloat(row.find('.length').val()) || 0; // البيع بالطول
                    } else {
                        qty = parseFloat(row.find('.quantity').val()) || 0; // البيع بالكمية
                    }

                    // القيم الأساسية
                    let salePrice = parseFloat(row.find('.sale_price').val()) || 0; // سعر البيع للوحدة
                    let costStock = Math.abs(parseFloat(row.find('.cost_stock').val()) || 0); // سعر التكلفة للوحدة
                    let rateValue = parseFloat(row.find('.rate_value').val()) || 0; // نسبة الضريبة %

                    // السعر قبل الضريبة
                    let totalBeforeTax = qty * salePrice;
                    row.find('.total_price_before_tax').val(formatNumberValue(totalBeforeTax));

                    // السعر بعد الضريبة
                    let totalAfterTax = totalBeforeTax * (1 + rateValue / 100);
                    row.find('.total_price_after_tax').val(formatNumberValue(totalAfterTax));

                    // التكلفة الفعلية لهذا الصنف (بدون ضريبة)
                    let totalItemCost = qty * costStock;

                    // ربح الوحدة قبل الضريبة
                    let unitProfitBeforeTax = salePrice - costStock;

                    // إجمالي الربح قبل الضريبة
                    let totalItemProfitBeforeTax = unitProfitBeforeTax * qty;

                    // ربح الوحدة بعد الضريبة (أي السعر شامل الضريبة - التكلفة)
                    let unitProfitAfterTax = (salePrice * (1 + rateValue / 100)) - costStock;

                    // تعبئة الأعمدة في الجدول
                    row.find('.profit_unit').val(formatNumberValue(unitProfitBeforeTax));
                    row.find('.total_profit_item').val(formatNumberValue(totalItemProfitBeforeTax));

                    // تجميع الإجماليات
                    totalInvoice += totalAfterTax;
                    totalCost += totalItemCost;
                    totalProfit += totalItemProfitBeforeTax;
                });
            }
            else {
                $('.product-table .product-item').each(function () {
                    let row = $(this);

                    // تحديد الكمية المستخدمة فعليًا حسب نوع المنتج
                    let productName = row.find('.productSelect option:selected').text();
                    let qty = 0;

                    if (productName.includes('سيور')) {
                        qty = parseFloat(row.find('.length').val()) || 0; // البيع بالطول
                    } else {
                        qty = parseFloat(row.find('.quantity').val()) || 0; // البيع بالكمية
                    }

                    // القيم الأساسية
                    let salePrice = parseFloat(row.find('.sale_price').val()) || 0; // سعر البيع للوحدة
                    let costStock = Math.abs(parseFloat(row.find('.cost_stock').val()) || 0); // سعر التكلفة للوحدة
                    let rateValue = parseFloat(row.find('.rate_value').val()) || 0; // نسبة الضريبة %

                    // السعر قبل الضريبة
                    let totalBeforeTax = qty * salePrice;
                    row.find('.total_price_before_tax').val(formatNumberValue(totalBeforeTax));

                    // السعر بعد الضريبة
                    let totalAfterTax = totalBeforeTax * (1 + rateValue / 100);
                    row.find('.total_price_after_tax').val(formatNumberValue(totalAfterTax));

                    // التكلفة الفعلية لهذا الصنف (بدون ضريبة)
                    let totalItemCost = qty * costStock;

                    // ربح الوحدة قبل الضريبة
                    let unitProfitBeforeTax = salePrice - costStock;

                    // إجمالي الربح قبل الضريبة
                    let totalItemProfitBeforeTax = unitProfitBeforeTax * qty;

                    // ربح الوحدة بعد الضريبة (أي السعر شامل الضريبة - التكلفة)
                    let unitProfitAfterTax = (salePrice * (1 + rateValue / 100)) - costStock;

                    // تعبئة الأعمدة في الجدول
                    row.find('.profit_unit').val(formatNumberValue(unitProfitBeforeTax));
                    row.find('.total_profit_item').val(formatNumberValue(totalItemProfitBeforeTax));

                    // تجميع الإجماليات
                    totalInvoice += totalAfterTax;
                    totalCost += totalItemCost;
                    totalProfit += totalItemProfitBeforeTax;
                });
            }

            // تقريب القيم
            totalInvoice = parseFloat(totalInvoice.toFixed(2));
            totalCost = parseFloat(totalCost.toFixed(2));
            totalProfit = parseFloat(totalProfit.toFixed(2));

            // الخصم
            let discountValue = parseFloat($('.discount_value').val()) || 0;
            let discountType = $('.discount_type').val();
            let enableDiscount = $('#enable_discount').is(':checked');
            let discountAmount = 0;

            if (enableDiscount) {
                if (discountType === '%') {
                    discountAmount = totalInvoice * (discountValue / 100);
                } else {
                    discountAmount = discountValue;
                }
                discountAmount = parseFloat(discountAmount.toFixed(2));
            }
            else {
                discountAmount = 0;
            }

            let finalTotal = 0;

            if(invoice_type !== 'opening_balance'){
                // صافي الربح بعد الخصم
                let finalProfit = (totalProfit - discountAmount) - additional_cost_warehouse;
                finalProfit = parseFloat(finalProfit.toFixed(2));
        
                // الفاتورة النهائية
                let finalTotal = (totalInvoice - discountAmount) + additional_cost_customer;
                finalTotal = parseFloat(finalTotal.toFixed(2));
        
                // تعبئة القيم النهائية
                $(".inv_total").val(formatNumberValue(totalInvoice));
                $('.additional_cost_customer').val(formatNumberValue(additional_cost_customer));
                $('.additional_cost_warehouse').val(formatNumberValue(additional_cost_warehouse));
                $(".final_total").val(formatNumberValue(finalTotal));
                $(".total_profit").val(formatNumberValue(finalProfit));
            }
            else {
                finalTotal = $('.start_Balance').val();
                $(".inv_total").val(formatNumberValue(totalInvoice));
                $(".final_total").val(formatNumberValue(finalTotal));
            }

    }

    $(document).on('input change', '.cost-item .amount', function () {
        calcAllTotal();   
    });

    // تحديث الفاتورة 
    function updateInvoiceSummary() {

        let html = '';

        // ============================
        // تفاصيل الفاتورة الأساسية
        // ============================
        const customer = $('select[name="customer_id"] option:selected').text() || $('input[name="customer_name"]').val();
        const date = $('input[name="date"]').val();
        const type = $('select[name="invoice_type"] option:selected').text();
        const wallet = $('#wallet_id option:selected').text().trim() === '-- اختر محفظة --' ? 'لا يوجد' : $('#wallet_id option:selected').text();
        const invoiceTypeValue = $('select[name="invoice_type"]').val();

        // حالة الفاتورة الضريبية
        if (invoiceTypeValue === 'tax') {

            let inv_total = $('.inv_total').val() || 0;

            html += `
                <div class="card mb-2 border border-primary">
                    <div class="card-header mb-1 bg-light"><strong>تفاصيل الفاتورة</strong></div>
                    <div class="card-body">
                        <p><strong>العميل:</strong> ${customer}</p>
                        <p><strong>تاريخ الفاتورة:</strong> ${date}</p>
                        <p><strong>نوع الفاتورة:</strong> ${type}</p>
                        <p><strong>المحفظة:</strong> ${wallet}</p>
                    </div>
                </div>
            `;

            html += `
                <div class="card mb-2 border border-primary">
                    <div class="card-header mb-1 bg-light"><strong>ملخص الفاتورة</strong></div>
                    <div class="card-body">
                        <p><strong>إجمالي الفاتورة النهائي:</strong> ${formatNumberValue(inv_total)} EGP</p>
                    </div>
                </div>
            `;

            $('#invoice-summary').html(html);
            return;
        }

        // حالة الرصيد الافتتاحي
        if (invoiceTypeValue === 'opening_balance') {

            const final_total_raw = $('.start_Balance').val() || 0;

            html += `
                <div class="card mb-2 border border-primary">
                    <div class="card-header mb-1 bg-light"><strong>تفاصيل الفاتورة</strong></div>
                    <div class="card-body">
                        <p><strong>العميل:</strong> ${customer}</p>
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
        // كارت تفاصيل الفاتورة
        // ============================
        html += `
            <div class="card mb-2 border border-primary">
                <div class="card-header mb-1 text-white bg-primary"><strong>تفاصيل الفاتورة</strong></div>
                <div class="card-body">
                    <p><strong>العميل:</strong> ${customer}</p>
                    <p><strong>تاريخ الفاتورة:</strong> ${date}</p>
                    <p><strong>نوع الفاتورة:</strong> ${type}</p>
                    <p><strong>المحفظة:</strong> ${wallet}</p>
                </div>
            </div>
        `;

        // ============================
        // جدول الأصناف
        // ============================
        let itemsHtml = '';

        if(isMobile()){
            $('.table-items').empty();
            $('.product-item').each(function () {
                const stock = $(this).find('.productSelect option:selected').text();
                const quantity = $(this).find('.quantity').val() || 0;
                const price = $(this).find('.sale_price').val() || 0;
                const total_before = $(this).find('.total_price_before_tax').val() || 0;
                const tax = $(this).find('.rate_value').val() || 0;
                const total_after = $(this).find('.total_price_after_tax').val() || 0;
    
                itemsHtml += `
                    <tr>
                        <td>${stock}</td>
                        <td>${quantity}</td>
                        <td>${price}</td>
                        <td>${total_before}</td>
                        <td>${tax}%</td>
                        <td>${total_after}</td>
                    </tr>
                `;
            });
        }
        else {
            $('.mobile-items').empty();
            $('tr.product-item').each(function () {
                const stock = $(this).find('.productSelect option:selected').text();
                const quantity = $(this).find('.quantity').val() || 0;
                const price = $(this).find('.sale_price').val() || 0;
                const total_before = $(this).find('.total_price_before_tax').val() || 0;
                const tax = $(this).find('.rate_value').val() || 0;
                const total_after = $(this).find('.total_price_after_tax').val() || 0;
    
                itemsHtml += `
                    <tr>
                        <td>${stock}</td>
                        <td>${quantity}</td>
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
                <div class="card-header bg-light"><strong>أصناف الفاتورة</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th>المخزون</th>
                                    <th>الكمية</th>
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
        // بنود التكلفة
        // ============================
        let costsHtml = '';

        if(isMobile()){
            $('.mobile-items-cost .items-wrapper .cost-item').each(function () {
                const item = $(this).find('.costSelect option:selected').text();
                const sourceVal = $(this).find('.effect_cost option:selected').val();
                const sourceText = $(this).find('.effect_cost option:selected').text();
                const amount = parseFloat($(this).find('.amount').val()) || 0;
    
                costsHtml += `
                    <tr>
                        <td>${item}</td>
                        <td>${sourceText}</td>
                        <td>${amount}</td>
                    </tr>
                `;
            });
        }
        else {
            $('tr.cost-item').each(function () {
                const item = $(this).find('.costSelect option:selected').text();
                const sourceVal = $(this).find('.effect_cost option:selected').val();
                const sourceText = $(this).find('.effect_cost option:selected').text();
                const amount = parseFloat($(this).find('.amount').val()) || 0;
    
                costsHtml += `
                    <tr>
                        <td>${item}</td>
                        <td>${sourceText}</td>
                        <td>${amount}</td>
                    </tr>
                `;
            });
        }


        if (!costsHtml) {
            costsHtml = `<tr><td colspan="3" class="text-center text-muted">لا توجد تكاليف مضافة</td></tr>`;
        }

        html += `
            <div class="card mb-2 border border-primary">
                <div class="card-header bg-light"><strong>التكاليف الإضافية على العميل فقط</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th>بند التكلفة</th>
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
        // الحسابات النهائية
        // ============================

        // تحويل الأرقام من النصوص لأرقام فعلية
        let inv_total = parseFloat(($('.inv_total').val() || "0").replace(/,/g, '')) || 0;
        let discount_value = parseFloat(($('.discount_value').val() || "0").replace(/,/g, '')) || 0;
        let final_total = parseFloat(($('.final_total').val() || "0").replace(/,/g, '')) || 0;
        let total_profit = parseFloat(($('.total_profit').val() || "0").replace(/,/g, '')) || 0;

        const discount_type = $('.discount_type').val();
        const enableDiscount = $('#enable_discount').is(':checked');

        // لو في خصم
        if (enableDiscount) {

            let discountApplied = 0;

            if (discount_type === '%') {
                discountApplied = inv_total * (discount_value / 100);
            } else {
                discountApplied = discount_value;
            }

            html += `
                <div class="card mb-2 border border-primary">
                    <div class="card-header mb-1 bg-light"><strong>ملخص الخصم والإجماليات</strong></div>
                    <div class="card-body">
                        <p><strong>إجمالي الفاتورة قبل الخصم:</strong> ${inv_total} EGP</p>
                        <p><strong>نوع الخصم:</strong> ${discount_type === '%' ? 'نسبة مئوية (%)' : 'قيمة ثابتة (EGP)'}</p>
                        <p><strong>قيمة الخصم المدخلة:</strong> ${discount_value}${discount_type}</p>
                        <p><strong>الخصم المطبق فعليًا:</strong> ${discountApplied} EGP</p>
                        <p><strong>إجمالي الفاتورة بعد الخصم والتكاليف (للعميل):</strong> ${formatNumberValue(final_total)} EGP</p>
                    </div>
                </div>
            `;

        } else {

            html += `
                <div class="card mb-2 border border-primary">
                    <div class="card-header mb-1 bg-light"><strong>ملخص الفاتورة</strong></div>
                    <div class="card-body">
                        <p><strong>إجمالي الفاتورة النهائي بعد إضافة التكاليف (للعميل):</strong> ${formatNumberValue(final_total)} EGP</p>
                    </div>
                </div>
            `;
        }

        // ============================
        // حساب تكاليف الخزنة + صافي الربح (للأدمين)
        // ============================

        
        // يظهر فقط للأدمين
        html += `
            @role('admin')
                <div class="card mb-2 border border-success">
                    <div class="card-header mb-1 bg-success text-white"><strong>صافي الربح بعد خصم تكاليف الخزنة</strong></div>
                    <div class="card-body">
                        <p><strong>صافي الربح النهائي:</strong> ${(total_profit).toFixed(2)} EGP</p>
                    </div>
                </div>
            @endrole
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
                        toastr.error("فشل الاتصال بالسيرفر");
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
})
</script>
@endsection
