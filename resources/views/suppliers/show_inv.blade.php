@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css-rtl/pages/app-invoice-print.css') }}">
    <style>
        #print-area {
            display: none;
        }
        .logo-wrapper .logo {
            width: 100px;
            height: 100px;
        }
        .invoice_discount table {
    font-size: 15px;
}
.invoice_discount th {
    background-color: #f3f3f3;
    width: 50%;
}
.invoice_discount td {
    text-align: center;
}

        @media print {
            #print-area {
                display: block;
            }
        }
    </style>
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">صفحة الفاتورة</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('customer.invoice.index') }}">صفحة الفواتير</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">عرض الفاتورة</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection


@section('content')
@if($invoice->trashed())
    <div class="alert alert-danger text-center">
        ⚠️ هذه الفاتورة تم حذفها ولكنها ما زالت محفوظة في السجلات 
    </div>
@endif
<section class="invoice-preview-wrapper">
    <div class="row invoice-preview">
        <!-- Invoice -->
        <div class="{{ !$invoice->trashed() ? 'col-xl-9 col-md-8 col-12' : 'col-12' }}">
            <div class="card invoice-preview-card">
                <div class="card-body invoice-padding pb-0">
                    <!-- Header starts -->
                    <div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
                        <div>
                            <div class="logo-wrapper">
                                <x-logo-component />
                                <h3 class="text-success invoice-logo mt-2">{{ $app->company_name }}</h3>
                            </div>
                            <p class="card-text mb-25">{{ $app->company_info }}</p>
                            <p class="card-text mb-0">فاتورة :/ {{ $invoice->supplier->name }}</p>
                        </div>
                        <div class="mt-md-0 mt-2">
                            <h4 class="invoice-title">
                                رقم الفاتورة
                                <span class="invoice-number">#{{ $invoice->code }}</span>
                            </h4>
                            <div class="invoice-date-wrapper">
                                <p class="invoice-date-title">تاريخ الفاتورة</p>
                                <p class="invoice-date">{{ $invoice->date }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- Header ends -->
                </div>


                @if ($invoice->type !== 'opening_balance')
                    <div class="card-body invoice-padding pt-0">
                        <div class="row invoice-spacing">
                            <div class="col-lg-12 p-0 mt-2">
                                <h6 class="mb-2">تفاصيل التكاليف :</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <th>وصف التكلفة</th>
                                            <th>من سيدفع</th>
                                            <th>قيمة التكلفة</th>
                                        </thead>
                                        <tbody>
                                            @forelse ($nonProfitCosts as $cost)
                                                <tr>
                                                    <td>{{ $cost->expenseItem->name }}</td>
                                                    <td>
                                                        @if ($cost->effect_cost == 'customer')
                                                            العميل
                                                        @else
                                                            الخزنة
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ number_format(abs($cost->amount))}}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center">لا توجد تكاليف</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="invoice_cost_total text-center mt-2">
                                    <p><strong>إجمالي سعر التكلفة :</strong> {{ number_format($nonProfitCosts->sum('amount')) }} EGP</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="invoice-spacing">

                    <div class="table-responsive">
                        @if ($invoice->category === 'la7amat')
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="py-1">سعر خدمة اللحام</th>
                                        <th class="py-1">سعر الخدمة بعد الضريبة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->items as $item)
                                        <tr>
                                            <td>{{ number_format($item->total_price_before_tax) }} EGP</td>
                                            <td>{{ number_format($item->total_price_after_tax) }} EGP</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="py-1">التصنيف</th>
                                        <th class="py-1">المنتج</th>
                                        <th class="py-1">العرض</th>
                                        <th class="py-1">الكمية</th>
                                        <th class="py-1">سعر البيع</th>
                                        <th class="py-1">الإجمالي</th>
                                        <th class="py-1">الإجمالي بعد الضريبة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->items as $item)
                                        <tr>
                                            <td>{{ $item->category->full_path }}</td>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->size ?? 0}}</td>
                                            <td>{{ $item->quantity ?? $item->length}}</td>
                                            <td>{{ number_format($item->sale_price) }} EGP</td>
                                            <td>{{ number_format($item->total_price_before_tax) }} EGP</td>
                                            <td>{{ number_format($item->total_price_after_tax) }} EGP</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                @endif
                
                @php
                    // حساب مجموع التكاليف التي على العميل فقط
                    $customerCosts = $invoice->costs->where('effect_cost', 'customer')->sum(function($c) {
                        return abs($c->amount);
                    });
                
                    // إجمالي المبلغ بعد الخصم (إن وجد)
                    $baseTotal = $invoice->final_total;
                
                    // المبلغ الفعلي الذي سيدفعه العميل = الفاتورة بعد الخصم + التكاليف عليه
                    $totalWithCustomerCosts = $baseTotal + $customerCosts;
                @endphp


                
                @if ($invoice->type !== 'opening_balance')
                    @if (!is_null($invoice->discount_value) && $invoice->discount_value > 0)
                        <div class="invoice_discount text-center mt-3">
                            <h5 class="text-primary mb-2">تفاصيل الخصم والإجمالي النهائي للعميل</h5>
                            <table class="table table-bordered w-50 mx-auto">
                                <tbody>
                                    <tr>
                                        <th>نوع الخصم</th>
                                        <td>
                                            @if ($invoice->discount_type === '%')
                                                نسبة مئوية (%)
                                            @else
                                                قيمة ثابتة (EGP)
                                            @endif
                                        </td>
                                    </tr>
                                    <tr class="table-success">
                                        <th>الإجمالي قبل الخصم</th>
                                        <td><strong>{{ number_format($invoice->final_total + $invoice->discount_amount, 2) }} EGP</strong></td>
                                    </tr>
                                    <tr>
                                        <th>قيمة الخصم</th>
                                        <td>{{ number_format($invoice->discount_value, 2) }} {{ $invoice->discount_type }}</td>
                                    </tr>
                                    <tr>
                                        <th>المبلغ المخصوم فعليًا</th>
                                        <td>{{ number_format($invoice->discount_amount, 2) }} EGP</td>
                                    </tr>
                                    <tr class="table-success">
                                        <th>الإجمالي بعد الخصم</th>
                                        <td><strong>{{ number_format($invoice->final_total, 2) }} EGP</strong></td>
                                    </tr>
                                    @if($customerCosts > 0)
                                        <tr class="table-warning">
                                            <th>إجمالي التكاليف على العميل</th>
                                            <td><strong>{{ number_format($customerCosts, 2) }} EGP</strong></td>
                                        </tr>
                                        <tr class="table-primary">
                                            <th>الإجمالي النهائي المطلوب من العميل</th>
                                            <td><strong>{{ number_format($totalWithCustomerCosts, 2) }} EGP</strong></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                    @else
                        {{-- في حالة عدم وجود خصم --}}
                        <div class="invoice_total_only text-center mt-3">
                            <h5 class="text-primary mb-2">إجمالي الفاتورة النهائي للعميل</h5>
                            <div class="border border-success rounded py-3 w-50 mx-auto">
                                @if($customerCosts > 0)
                                    <p class="mb-1 text-muted">
                                        (يشمل {{ number_format($customerCosts, 2) }} EGP تكاليف تخص العميل)
                                    </p>
                                @endif
                                <h4 class="text-success mb-0">
                                    {{ number_format($totalWithCustomerCosts, 2) }} EGP
                                </h4>
                            </div>
                        </div>

                    @endif
                @endif

        

                <!-- Invoice Description ends -->

                <hr class="invoice-spacing">

                <!-- Invoice Note starts -->
                <div class="card-body invoice-padding pt-0">
                    <div class="row">
                        <div class="col-12">
                            <span class="fw-bold">ملاحظات :</span>
                            @if ($invoice->notes !== null)
                                <p>{{ $invoice->notes }}</p>
                            @else 
                                <p>مع أطيب التحيات، وخالص الشكر لتعاملكم الكريم معنا.</p>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- Invoice Note ends -->
            </div>
        </div>
        <!-- /Invoice -->

        <!-- Invoice Actions -->
        @if (!$invoice->trashed())
            <div class="col-xl-3 col-md-4 col-12 invoice-actions mt-md-0 mt-2 no-print">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ route('customer.invoice.download', $invoice->id) }}" class="btn btn-outline-secondary w-100 mb-75 waves-effect" target="_blank">تحميل</a>
                        <a href="{{ route('customer.invoice.edit', ['id' => $invoice->id, 'tab' => $invoice->category]) }}" class="btn btn-outline-secondary w-100 mb-75 waves-effect">تعديل</a>
                    </div>
                </div>
            </div>
        @endif
        <!-- /Invoice Actions -->
    </div>
</section>


@endsection
