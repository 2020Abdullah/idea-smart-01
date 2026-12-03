
@extends('layouts.app')


@section('css')
<link rel="stylesheet" href="{{ asset('assets/css-rtl/pages/app-invoice-print.css') }}">

<style>
    /* ================================
       إعدادات عامة
    ================================= */

    .invoice-preview-wrapper {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
    }

    .invoice-preview {
        width: 100%;
        margin-left: 0;
        margin-right: 0;
    }

    .invoice-preview-card {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        border-radius: 12px;
    }

    .invoice-preview-card * {
        box-sizing: border-box;
    }

    /* ================================
       رأس الفاتورة
    ================================= */

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 20px;
        padding: 25px;
        background: #f8fafc;
        border-bottom: 1px solid #e9ecef;
    }

    .invoice-company {
        flex: 1 1 250px;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .invoice-company .logo {
        width: 85px;
        height: 85px;
        max-width: 100%;
        object-fit: contain;
    }

    .invoice-company h3 {
        font-size: 20px;
        font-weight: 700;
        margin: 12px 0 8px;
        overflow-wrap: anywhere;
    }

    .invoice-company p {
        margin-bottom: 5px;
        color: #6e6b7b;
        overflow-wrap: anywhere;
    }

    .invoice-meta {
        flex: 0 1 220px;
        min-width: 0;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .invoice-meta h4 {
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 18px;
    }

    .invoice-meta .invoice-number {
        color: #7367f0;
        overflow-wrap: anywhere;
    }

    /* ================================
       أقسام الفاتورة
    ================================= */

    .invoice-section {
        padding: 22px 25px;
        width: 100%;
        min-width: 0;
    }

    .invoice-section-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 15px;
        color: #333;
        line-height: 1.7;
    }

    /* ================================
       الجداول
    ================================= */

    .invoice-table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        border-radius: 6px;
    }

    .invoice-table {
        width: 100%;
        min-width: 650px;
        margin-bottom: 0;
        vertical-align: middle;
        border-collapse: collapse;
    }

    .invoice-table.products-table {
        min-width: 900px;
    }

    .invoice-table.services-table {
        min-width: 450px;
    }

    .invoice-table thead th {
        background: #f3f3f3;
        font-weight: 700;
        white-space: nowrap;
        padding: 12px;
    }

    .invoice-table td {
        padding: 11px 12px;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .invoice-table td,
    .invoice-table th {
        text-align: center;
        vertical-align: middle;
    }

    .invoice-table td:first-child,
    .invoice-table th:first-child {
        text-align: right;
    }

    .invoice-table tbody tr {
        page-break-inside: avoid;
    }

    /* ================================
       ملخص الفاتورة
    ================================= */

    .invoice-summary {
        width: 100%;
        max-width: 570px;
        margin: 20px auto;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .invoice-summary-header {
        background: #f8fafc;
        padding: 15px;
        text-align: center;
        font-weight: 700;
        font-size: 17px;
        border-bottom: 1px solid #e5e7eb;
    }

    .invoice-summary table {
        width: 100%;
        margin: 0;
        table-layout: fixed;
    }

    .invoice-summary th,
    .invoice-summary td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        overflow-wrap: anywhere;
        vertical-align: middle;
    }

    .invoice-summary th {
        text-align: right;
        font-weight: 600;
        width: 58%;
    }

    .invoice-summary td {
        text-align: center;
        font-weight: 600;
    }

    .invoice-summary tr:last-child th,
    .invoice-summary tr:last-child td {
        border-bottom: 0;
    }

    .invoice-discount-row {
        background: #fff8e6;
        color: #b7791f;
    }

    .invoice-cost-row {
        background: #f8fafc;
    }

    .invoice-final-row {
        background: #e8f8ef;
        color: #198754;
        font-size: 18px;
        font-weight: 700;
    }

    /* ================================
       الملاحظات
    ================================= */

    .invoice-notes {
        background: #f8fafc;
        padding: 18px 20px;
        border-radius: 8px;
        margin: 0 25px 25px;
        overflow-wrap: anywhere;
    }

    .invoice-notes h6 {
        font-weight: 700;
        margin-bottom: 10px;
    }

    .invoice-notes p {
        margin: 0;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* ================================
       أزرار التحكم
    ================================= */

    .invoice-actions {
        min-width: 0;
    }

    .invoice-actions .card {
        border-radius: 10px;
    }

    .invoice-actions .btn {
        padding: 11px;
        font-weight: 600;
        white-space: normal;
    }

    .invoice-deleted-alert {
        border-radius: 8px;
        font-weight: 600;
    }

    /* ================================
       التابلت
    ================================= */

    @media (max-width: 991.98px) {

        .invoice-header {
            padding: 20px;
        }

        .invoice-section {
            padding: 20px;
        }

        .invoice-company h3 {
            font-size: 18px;
        }

        .invoice-meta h4 {
            font-size: 16px;
        }

        .invoice-summary {
            max-width: 100%;
        }
    }

    /* ================================
       الموبايل
    ================================= */

    @media (max-width: 767.98px) {

        .invoice-summary {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .invoice-summary table {
            width: 100%;
            font-size: 12px !important;
        }

        .invoice-summary table tr {
            display: flex;
            flex-direction: column;
            width: 100%;
            padding: 7px 0;
        }

        .invoice-summary table td,
        .invoice-summary table th {
            width: 100% !important;
            padding: 3px 5px !important;
            font-size: 12px !important;
            text-align: right !important;
        }

        .invoice-summary .summary-label {
            font-size: 11px !important;
            color: #666;
        }

        .invoice-summary .summary-value {
            font-size: 13px !important;
            font-weight: 700;
        }
    }

    /* ================================
       الشاشات الصغيرة جداً
    ================================= */

    @media (max-width: 400px) {

        .invoice-header {
            padding: 15px 12px;
        }

        .invoice-section {
            padding: 15px 10px;
        }

        .invoice-company h3 {
            font-size: 16px;
        }

        .invoice-meta h4 {
            font-size: 15px;
        }

        .invoice-summary th,
        .invoice-summary td {
            padding: 9px 6px;
            font-size: 11px;
        }

        .invoice-summary th {
            width: 55%;
        }

        .invoice-final-row {
            font-size: 12px;
        }

        .invoice-notes {
            margin: 0 10px 15px;
            padding: 12px;
        }
    }

    /* ================================
       الطباعة و PDF
    ================================= */

    @media print {

        @page {
            size: A4;
            margin: 12mm;
        }

        body {
            background: #fff !important;
        }

        .no-print,
        .invoice-actions,
        .content-header {
            display: none !important;
        }

        .invoice-preview-wrapper,
        .invoice-preview,
        .invoice-preview-card {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: 0 !important;
            overflow: visible !important;
        }

        .invoice-preview > div {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }

        .invoice-header {
            padding: 15px 0;
            background: #fff !important;
            flex-direction: row;
        }

        .invoice-company,
        .invoice-meta {
            flex: 1 1 45%;
        }

        .invoice-section {
            padding: 15px 0;
        }

        .invoice-notes {
            margin: 10px 0;
        }

        .invoice-table-responsive,
        .table-responsive {
            overflow: visible !important;
        }

        .invoice-table,
        .invoice-table.products-table {
            width: 100% !important;
            min-width: 0 !important;
            font-size: 10px;
        }

        .invoice-table th,
        .invoice-table td {
            padding: 6px 4px !important;
            font-size: 9px !important;
            overflow-wrap: anywhere;
        }

        .invoice-summary {
            page-break-inside: avoid;
        }

        .invoice-table tr {
            page-break-inside: avoid;
        }

        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>
@endsection



@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">

            <h2 class="content-header-title float-start mb-0">
                صفحة الفاتورة
            </h2>

            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('customer.invoice.index') }}">
                            صفحة الفواتير
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        عرض الفاتورة
                    </li>
                </ol>
            </div>

        </div>
    </div>
</div>
@endsection


@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | Invoice Calculations
    |--------------------------------------------------------------------------
    */

    $isOpeningBalance = $invoice->type === 'opening_balance';

    $hasDiscount = !is_null($invoice->discount_value)
        && (float) $invoice->discount_value > 0;

    $customerCosts = (float) ($invoice->additional_cost_customer ?? 0);

    $warehouseCosts = (float) ($invoice->additional_cost_warehouse ?? 0);

    $discountAmount = (float) ($invoice->discount_amount ?? 0);

    $finalTotal = (float) ($invoice->final_total ?? 0);

    /*
     * نفترض أن final_total يشمل خصم الفاتورة
     * وتكاليف العميل، ولا يشمل التكاليف التي تتحملها المنشأة.
     *
     * إجمالي الفاتورة قبل الخصم =
     * المبلغ النهائي - تكاليف العميل + الخصم الفعلي
     */

    $subtotalBeforeDiscount = $finalTotal
        - $customerCosts
        + $discountAmount;

    $subtotalAfterDiscount = $subtotalBeforeDiscount
        - $discountAmount;

    $formatMoney = function ($value) {
        return number_format((float) $value, 2);
    };

    $discountTypeLabel = $invoice->discount_type === 'EGP'
        ? 'خصم بقيمة ثابتة'
        : 'خصم بنسبة مئوية';

    $discountValueLabel = $invoice->discount_type === 'EGP'
        ? $formatMoney($invoice->discount_value) . ' EGP'
        : $formatMoney($invoice->discount_value) . ' %';

@endphp


{{-- حالة الفاتورة المحذوفة --}}
@if($invoice->trashed())

    <div class="alert alert-danger text-center invoice-deleted-alert">
        <i data-feather="alert-triangle"></i>
        هذه الفاتورة محذوفة ولكنها ما زالت محفوظة في السجلات.
    </div>

@endif


<section class="invoice-preview-wrapper">

    <div class="row invoice-preview">

        {{-- ================================================= --}}
        {{-- محتوى الفاتورة --}}
        {{-- ================================================= --}}

        <div class="{{ !$invoice->trashed() ? 'col-xl-9 col-md-8 col-12' : 'col-12' }}">

            <div class="card invoice-preview-card">


                {{-- رأس الفاتورة --}}
                <div class="invoice-header">

                    <div class="invoice-company">

                        <div class="logo-wrapper">
                            <x-logo-component />
                        </div>

                        <h3 class="text-success">
                            {{ $app->company_name }}
                        </h3>

                        <p>
                            {{ $app->company_info }}
                        </p>

                        <p>
                            <strong>اسم العميل:</strong>
                            {{ $invoice->customer->name }}
                        </p>

                    </div>


                    <div class="invoice-meta">

                        <h4>
                            فاتورة رقم
                            <span class="invoice-number">
                                #{{ $invoice->code }}
                            </span>
                        </h4>

                        <p class="text-muted mb-1">
                            تاريخ الفاتورة
                        </p>

                        <p class="fw-bold">
                            {{ $invoice->date }}
                        </p>

                    </div>

                </div>



                {{-- ================================================= --}}
                {{-- تفاصيل الفاتورة --}}
                {{-- ================================================= --}}

                @unless($isOpeningBalance)


                    {{-- التكاليف الإضافية --}}
                    <div class="invoice-section">

                        <h5 class="invoice-section-title">
                            <i data-feather="file-text"></i>
                            تفاصيل التكاليف الإضافية
                        </h5>

                        <div class="invoice-table-responsive">
                            <table class="table table-bordered invoice-table">

                                <thead>
                                    <tr>
                                        <th>وصف التكلفة</th>
                                        <th>جهة تحمل التكلفة</th>
                                        <th>قيمة التكلفة</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($nonProfitCosts as $cost)

                                        <tr>

                                            <td>
                                                {{ $cost->expenseItem->name }}
                                            </td>

                                            <td>
                                                @if($cost->effect_cost === 'customer')
                                                    <span class="text-success">
                                                        العميل
                                                    </span>
                                                @else
                                                    <span class="text-warning">
                                                        المنشأة / الخزنة
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $formatMoney(abs($cost->amount)) }}
                                                EGP
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="3" class="text-center text-muted">
                                                لا توجد تكاليف إضافية
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        <div class="row mt-3 text-center">

                            <div class="col-md-6 mb-1">
                                <span class="text-muted">
                                    تكاليف العميل:
                                </span>

                                <strong class="text-success">
                                    {{ $formatMoney($customerCosts) }} EGP
                                </strong>
                            </div>

                            <div class="col-md-6 mb-1">
                                <span class="text-muted">
                                    تكاليف المنشأة:
                                </span>

                                <strong class="text-warning">
                                    {{ $formatMoney($warehouseCosts) }} EGP
                                </strong>
                            </div>

                        </div>

                    </div>


                    <hr class="my-0">


                    {{-- المنتجات أو خدمات اللحام --}}
                    <div class="invoice-section">

                        <h5 class="invoice-section-title">
                            <i data-feather="shopping-cart"></i>

                            {{ $invoice->category === 'la7amat'
                                ? 'تفاصيل خدمات اللحام'
                                : 'تفاصيل المنتجات' }}
                        </h5>


                        <div class="invoice-table-responsive">
                            @if($invoice->category === 'la7amat')

                                <table class="table table-bordered invoice-table products-table">

                                    <thead>
                                        <tr>
                                            <th>سعر الخدمة قبل الضريبة</th>
                                            <th>سعر الخدمة بعد الضريبة</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse($invoice->items as $item)

                                            <tr>
                                                <td>
                                                    {{ $formatMoney($item->total_price_before_tax) }}
                                                    EGP
                                                </td>

                                                <td>
                                                    {{ $formatMoney($item->total_price_after_tax) }}
                                                    EGP
                                                </td>
                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="2" class="text-center">
                                                    لا توجد خدمات
                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            @else

                                <table class="table table-bordered invoice-table products-table">

                                    <thead>
                                        <tr>
                                            <th>التصنيف</th>
                                            <th>المنتج</th>
                                            <th>العرض</th>
                                            <th>الكمية</th>
                                            <th>سعر البيع</th>
                                            <th>الإجمالي قبل الضريبة</th>
                                            <th>الإجمالي بعد الضريبة</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse($invoice->items as $item)

                                            <tr>

                                                <td>
                                                    {{ $item->category->full_path }}
                                                </td>

                                                <td>
                                                    {{ $item->product->name }}
                                                </td>

                                                <td>
                                                    {{ $item->size ?? 0 }}
                                                </td>

                                                <td>
                                                    {{ $item->quantity ?? $item->length }}
                                                </td>

                                                <td>
                                                    {{ $formatMoney($item->sale_price) }}
                                                    EGP
                                                </td>

                                                <td>
                                                    {{ $formatMoney($item->total_price_before_tax) }}
                                                    EGP
                                                </td>

                                                <td>
                                                    {{ $formatMoney($item->total_price_after_tax) }}
                                                    EGP
                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="7" class="text-center text-muted">
                                                    لا توجد منتجات في الفاتورة
                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            @endif

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- الملخص المحاسبي --}}
                    {{-- ================================================= --}}

                    <div class="invoice-section pt-0">

                        <div class="invoice-summary">

                            <div class="invoice-summary-header">
                                <i data-feather="calculator"></i>
                                الملخص المحاسبي للفاتورة
                            </div>

                            <table>

                                <tbody>


                                    {{-- الإجمالي قبل الخصم --}}
                                    <tr>
                                        <th>
                                            إجمالي الفاتورة قبل الخصم
                                        </th>

                                        <td>
                                            {{ $formatMoney($subtotalBeforeDiscount) }}
                                            EGP
                                        </td>
                                    </tr>


                                    {{-- تفاصيل الخصم --}}
                                    @if($hasDiscount)

                                        <tr class="invoice-discount-row">

                                            <th>
                                                نوع الخصم
                                            </th>

                                            <td>
                                                {{ $discountTypeLabel }}
                                            </td>

                                        </tr>


                                        <tr class="invoice-discount-row">

                                            <th>
                                                قيمة الخصم المدخلة
                                            </th>

                                            <td>
                                                {{ $discountValueLabel }}
                                            </td>

                                        </tr>


                                        <tr class="invoice-discount-row">

                                            <th>
                                                المبلغ المخصوم فعلياً
                                            </th>

                                            <td>
                                                {{ $formatMoney($discountAmount) }}
                                                EGP
                                            </td>

                                        </tr>

                                    @else

                                        <tr>
                                            <th>الخصم</th>
                                            <td>لا يوجد خصم</td>
                                        </tr>

                                    @endif


                                    {{-- بعد الخصم --}}
                                    <tr>
                                        <th>
                                            صافي الفاتورة بعد الخصم
                                        </th>

                                        <td>
                                            {{ $formatMoney($subtotalAfterDiscount) }}
                                            EGP
                                        </td>
                                    </tr>


                                    {{-- تكاليف العميل --}}
                                    <tr class="invoice-cost-row">

                                        <th>
                                            تكاليف إضافية على العميل (+)
                                        </th>

                                        <td>
                                            {{ $formatMoney($customerCosts) }}
                                            EGP
                                        </td>

                                    </tr>


                                    {{-- إجمالي العميل --}}
                                    <tr class="invoice-final-row">

                                        <th>
                                            إجمالي المبلغ المطلوب من العميل
                                        </th>

                                        <td>
                                            {{ $formatMoney($finalTotal) }}
                                            EGP
                                        </td>

                                    </tr>


                                    {{-- تكاليف المنشأة --}}
                                    <tr>

                                        <th>
                                            تكاليف تتحملها المنشأة (خارج حساب العميل)
                                        </th>

                                        <td class="text-warning">
                                            {{ $formatMoney($warehouseCosts) }}
                                            EGP
                                        </td>

                                    </tr>


                                </tbody>

                            </table>

                        </div>

                    </div>

                @endunless



                {{-- ================================================= --}}
                {{-- الملاحظات --}}
                {{-- ================================================= --}}

                <div class="invoice-notes">

                    <h6>
                        <i data-feather="message-square"></i>
                        ملاحظات الفاتورة
                    </h6>

                    <p>
                        {{ $invoice->notes ?: 'مع أطيب التحيات، وخالص الشكر لتعاملكم الكريم معنا.' }}
                    </p>

                </div>


            </div>

        </div>



        {{-- ================================================= --}}
        {{-- أزرار التحكم --}}
        {{-- ================================================= --}}

        @unless($invoice->trashed())

            <div class="col-xl-3 col-md-4 col-12 invoice-actions mt-md-0 mt-2 no-print">

                <div class="card">

                    <div class="card-body">

                        <a href="{{ route('customer.invoice.download', $invoice->id) }}"
                           class="btn btn-outline-secondary w-100 mb-1"
                           target="_blank">

                            <i data-feather="download"></i>
                            تحميل الفاتورة

                        </a>


                        <a href="{{ route('customer.invoice.edit', [
                            'id' => $invoice->id,
                            'tab' => $invoice->category
                        ]) }}"
                           class="btn btn-outline-primary w-100 mb-1">

                            <i data-feather="edit-2"></i>
                            تعديل الفاتورة

                        </a>

                    </div>

                </div>

            </div>

        @endunless


    </div>

</section>

@endsection
