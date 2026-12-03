
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>فاتورة بيع #{{ $invoice->code }}</title>

    <style>
        @page {
            margin: 20px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            direction: rtl;
            text-align: right;
            color: #252525;
            font-size: 12px;
            line-height: 1.7;
        }

        .page {
            width: 100%;
        }

        .header {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 2px solid #333;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 22px;
            font-weight: bold;
            margin: 0 0 5px;
        }

        .company-info {
            font-size: 11px;
            color: #555;
            margin: 0;
        }

        .invoice-title {
            text-align: center;
            font-size: 17px;
            font-weight: bold;
            margin: 18px 0;
        }

        .invoice-info {
            width: 100%;
            margin-bottom: 20px;
        }

        .invoice-info td {
            border: none;
            padding: 5px;
            text-align: right;
            font-size: 12px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            padding: 7px 10px;
            background: #eeeeee;
            border-right: 4px solid #444;
            margin: 18px 0 10px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #cccccc;
            padding: 7px 5px;
            text-align: center;
            font-size: 10px;
        }

        .data-table th {
            background: #e9ecef;
            font-weight: bold;
        }

        .data-table tbody tr:nth-child(even) {
            background: #f8f8f8;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .summary-table td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            font-size: 12px;
        }

        .summary-table td:first-child {
            width: 65%;
            font-weight: bold;
            text-align: right;
        }

        .summary-table td:last-child {
            text-align: center;
        }

        .summary-total {
            background: #eeeeee;
            font-weight: bold;
        }

        .final-total {
            background: #dcefe2;
            font-size: 15px !important;
            font-weight: bold;
        }

        .discount-row {
            color: #b42318;
        }

        .cost-row {
            color: #444;
        }

        .note {
            text-align: center;
            margin-top: 30px;
            padding-top: 12px;
            border-top: 1px solid #ccc;
            font-size: 11px;
            color: #666;
        }

        .empty-message {
            text-align: center;
            padding: 10px;
            color: #777;
        }

        .currency {
            direction: ltr;
            white-space: nowrap;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | الحسابات المالية للفاتورة
    |--------------------------------------------------------------------------
    */

    // إجمالي الأصناف بعد الضريبة وقبل الخصم
    $itemsSubtotal = (float) $invoice->items->sum('total_price_after_tax');

    // قيمة الخصم الفعلية المسجلة في قاعدة البيانات
    $discountAmount = (float) ($invoice->discount_amount ?? 0);

    // قيمة التكاليف التي يتحملها العميل
    $customerCosts = (float) ($invoice->additional_cost_customer ?? 0);

    // إجمالي الأصناف بعد الخصم
    $subtotalAfterDiscount = $itemsSubtotal - $discountAmount;

    // الإجمالي المطلوب من العميل حسب المعادلة المحاسبية
    $calculatedTotal = $subtotalAfterDiscount + $customerCosts;

    // نعتمد الإجمالي المحفوظ في الفاتورة باعتباره الإجمالي الرسمي
    $finalTotal = (float) $invoice->final_total;

    // نوع الخصم
    $discountType = $invoice->discount_type ?? 'EGP';

    // القيمة التي أدخلها المستخدم للخصم
    $discountValue = (float) ($invoice->discount_value ?? 0);
@endphp

<div class="page">

    <!-- بيانات الشركة -->
    <div class="header">
        <h1 class="company-name">
            {{ $app->company_name }}
        </h1>

        <p class="company-info">
            {{ $app->company_info }}
        </p>
    </div>

    <!-- عنوان الفاتورة -->
    <h2 class="invoice-title">
        فاتورة بيع رقم #{{ $invoice->code }}
    </h2>

    <!-- بيانات الفاتورة -->
    <table class="invoice-info">
        <tr>
            <td>
                <strong>العميل:</strong>
                {{ $invoice->customer->name ?? $invoice->supplier->name ?? '---' }}
            </td>

            <td>
                <strong>رقم الفاتورة:</strong>
                {{ $invoice->code }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>تاريخ الفاتورة:</strong>
                {{ $invoice->date }}
            </td>

            <td>
                <strong>نوع الفاتورة:</strong>
                {{ $invoice->type === 'cash' ? 'نقدية' : ($invoice->type === 'credit' ? 'آجلة' : $invoice->type) }}
            </td>
        </tr>
    </table>


    <!-- الأصناف والخدمات -->
    @if($isLa7amat)

        <div class="section-title">تفاصيل الخدمات</div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>م</th>
                    <th>سعر الخدمة قبل الضريبة</th>
                    <th>سعر الخدمة بعد الضريبة</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoice->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ number_format($item->total_price_before_tax ?? 0, 2) }}
                            EGP
                        </td>

                        <td>
                            {{ number_format($item->total_price_after_tax ?? 0, 2) }}
                            EGP
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">لا توجد خدمات مسجلة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @else

        <div class="section-title">تفاصيل المنتجات</div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>م</th>
                    <th>التصنيف</th>
                    <th>المنتج</th>
                    <th>المقاس</th>
                    <th>الكمية / الطول</th>
                    <th>سعر البيع</th>
                    <th>الإجمالي قبل الضريبة</th>
                    <th>الإجمالي بعد الضريبة</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoice->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $item->category?->full_path ?? '---' }}
                        </td>

                        <td>
                            {{ $item->product?->name ?? '---' }}
                        </td>

                        <td>
                            {{ $item->size ?? 0 }}
                        </td>

                        <td>
                            {{ $item->quantity ?? $item->length ?? 0 }}
                        </td>

                        <td>
                            {{ number_format($item->sale_price ?? 0, 2) }}
                        </td>

                        <td>
                            {{ number_format($item->total_price_before_tax ?? 0, 2) }}
                        </td>

                        <td>
                            {{ number_format($item->total_price_after_tax ?? 0, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">لا توجد منتجات مسجلة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @endif


    <!-- التكاليف على الشركة -->
    @if($costs->isNotEmpty())

        <div class="section-title">التكاليف على الشركة</div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>م</th>
                    <th>وصف التكلفة</th>
                    <th>قيمة التكلفة</th>
                </tr>
            </thead>

            <tbody>
                @foreach($costs as $index => $cost)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $cost->expenseItem?->name ?? '---' }}
                        </td>

                        <td>
                            {{ number_format(abs($cost->amount ?? 0), 2) }} EGP
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif


    <!-- الملخص المالي -->
    <div class="section-title">الملخص المالي للفاتورة</div>

    <table class="summary-table">

        <!-- إجمالي الأصناف قبل الخصم -->
        <tr>
            <td>إجمالي الأصناف بعد الضريبة وقبل الخصم</td>

            <td>
                {{ number_format($itemsSubtotal, 2) }} EGP
            </td>
        </tr>

        <!-- الخصم -->
        @if($discountValue > 0 || $discountAmount > 0)

            <tr>
                <td>
                    الخصم
                    ({{ $discountType === '%' ? 'نسبة مئوية' : 'قيمة ثابتة' }})

                    @if($discountType === '%')
                        - {{ number_format($discountValue, 2) }}%
                    @else
                        - {{ number_format($discountValue, 2) }} EGP
                    @endif
                </td>

                <td class="discount-row">
                    - {{ number_format($discountAmount, 2) }} EGP
                </td>
            </tr>

        @endif

        <!-- الإجمالي بعد الخصم -->
        <tr class="summary-total">
            <td>إجمالي الأصناف بعد الخصم</td>

            <td>
                {{ number_format($subtotalAfterDiscount, 2) }} EGP
            </td>
        </tr>

        <!-- تكاليف العميل -->
        @if($customerCosts > 0)

            <tr class="cost-row">
                <td>التكاليف الإضافية على العميل</td>

                <td>
                    + {{ number_format($customerCosts, 2) }} EGP
                </td>
            </tr>

        @endif

        <!-- الإجمالي النهائي -->
        <tr class="final-total">
            <td>الإجمالي النهائي المطلوب من العميل</td>

            <td>
                {{ number_format($finalTotal, 2) }} EGP
            </td>
        </tr>

    </table>


    <!-- ملاحظات الفاتورة -->
    @if(!empty($invoice->notes))
        <div class="section-title">ملاحظات</div>

        <p>
            {{ $invoice->notes }}
        </p>
    @endif


    <!-- تذييل الفاتورة -->
    <div class="note">
        <p>
            مع أطيب التحيات، وخالص الشكر لتعاملكم الكريم معنا.
        </p>

        <p>
            {{ $app->company_name }}
        </p>
    </div>

</div>

</body>
</html>
