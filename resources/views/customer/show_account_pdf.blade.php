<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>كشف حساب عميل: {{ $customer->name }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
            margin: 0;
            padding: 0;
        }

        .page {
            border: 4px solid #333;
            padding: 10px;
            margin: 10px;
            height: 100%;
        }

        @font-face {
            font-family: 'Arial';
            font-weight: normal;
            font-style: normal;
        }

        .invoice-header {
            text-align: center;
            margin-bottom: 10px;
        }

        .invoice-header h2 {
            margin: 0;
        }

        .supplier-info {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            page-break-inside: auto;
        }

        thead {
            display: table-header-group;
        }

        tbody {
            display: table-row-group;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px 5px;
            font-size: 12px;
        }
        
        h3 {
            text-align: center;
            margin-bottom: 10px;
        }

        th {
            background-color: #f0f0f0;
        }

        .note {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
        }
        .invoice-header img {
            width: 80px;
            height: 80px;
            display: block;
            margin: 0 auto 10px auto;
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="invoice-header">
            <img src="{{ asset('assets/images/web/logo.png') }}" alt="Logo" style="width: 100px; height: 100px; display: block; margin: 0 auto 10px auto;">
            <h2>{{ $app->company_name }}</h2>
        </div>
    
        <!-- Supplier & Invoice Info -->
        <div class="supplier-info">
            <p><strong>كشف حساب عميل :</strong> {{ $customer->name }}</p>
            <p>
                <strong>من  : </strong> <span>{{ $first_inv_date }}</span>
                <strong>إلي : </strong> <span>{{ $last_inv_date }}</span>
            </p>
        </div>
    
        <!-- ملخص شامل للعميل -->
        <h3>ملخص شامل للحساب</h3>
        <table>
            <thead>
                <tr>
                    <th>الرصيد الكلي</th>
                    <th>رصيد الفترة</th>
                    <th>إجمالي الفواتير</th>
                    <th>إجمالي المدفوعات</th>
                    <th>إجمالي التكاليف الإضافية</th>
                </tr>

            </thead>
            <tbody>
                <tr>
                    <td>{{ number_format($total_balance) }}</td>
                    <td>{{ number_format($final_balance) }}</td>
                    <td>{{ number_format($total_invoices) }}</td>
                    <td>{{ number_format($total_payments) }}</td>
                    <td>{{ number_format($total_expenses) }}</td>
                    
            </tbody>
        </table>

        <h3>تفاصيل المعاملات</h3>
    
        <!-- invoices Table -->
        <h4>الفواتير</h4>
        <table>
            <thead>
                <tr>
                    <th>تاريخ الفاتورة</th>
                    <th>نوع الفاتورة</th>
                    <th>إجمالي الفاتورة</th>
                    <th>قيمة الخصم</th>
                    <th>إجمالي الفاتورة بعد الخصم</th>
                    <th>المبلغ المدفوع</th>
                    <th>حالة الفاتورة</th>
                </tr>
            </thead>
            <tbody>
                @if ($invoices->count())
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->date }}</td>
                            <td>{{ $invoice->type == 'cash' ? 'كاش' : 'آجل' }}</td>
                            <td>{{ number_format($invoice->final_total) }}</td>
                            <td>{{ number_format($invoice->discount_amount) }}</td>
                            <td>{{ number_format($invoice->final_total - $invoice->discount_amount) }}</td>
                            <td>{{ number_format($invoice->paid_amount) }}</td>
                            <td>
                                {{ $invoice->staute == 1 ? 'مدفوعة' : 'غير مدفوعة' }}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" style="text-align:center;">لا يوجد فواتير خلال هذه الفترة</td>
                    </tr>
                @endif
            </tbody>
        </table>
        
        <!-- payments Table -->
        <h4>الدفعات</h4>
        <table>
            <thead>
                <tr>
                    <th>رقم الدفعة</th>
                    <th>تاريخ الدفعة</th>
                    <th>مبلغ الدفعة</th>
                    <th>البيان</th>
                </tr>
            </thead>
            <tbody>
                @if ($payments->count())
                    @foreach ($payments as $trans)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $trans->payment_date }}</td>
                            <td>-{{ number_format($trans->amount, 2) }}</td>
                            <td>{{ $trans->description }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" style="text-align:center;">لا يوجد دفعات خلال هذه الفترة</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- payments Table -->
        <h4>تكاليف إضافية</h4>
        <table>
            <thead>
                <tr>
                    <th>بند التكلفة</th>
                    <th>مبلغ التكلفة</th>
                    <th>كود المرجع</th>
                </tr>
            </thead>
            <tbody>
                @if ($expenses->count())
                    @foreach ($expenses as $cost)
                        <tr>
                            <td>{{ $cost->expenseItem->name ?? '-' }}</td>
                            <td>{{ number_format(abs($cost->amount)) }}</td>
                            <td>{{ $cost->source_code }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" style="text-align:center;">لا يوجد تكاليف إضافية خلال هذه الفترة</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Note -->
        <div class="note">
            <p>مع أطيب التحيات، وخالص الشكر لتعاملكم الكريم معنا.</p>
        </div>
    </div>
</body>
</html>
