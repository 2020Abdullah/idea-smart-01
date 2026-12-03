<table class="table table-bordered">
    <tr>
        <th>كود الفاتورة</th>
        <th>تاريخ الفاتورة</th>
        <th>اسم العميل</th>
        <th>نوع الفاتورة</th>
        <th>إجمالي الفاتورة</th>
        <th>المبلغ المدفوع</th>
        <th>حالة الفاتورة</th>
    </tr>
    @foreach ($invoices_list as $inv)
        <tr>
            <td>
                <a href="{{ route('customer.invoice.show', $inv->code) }}">
                    {{ $inv->code }}
                </a>
            </td>
            <td>{{ $inv->date }}</td>
            <td>
                <a href="{{ route('customer.account.show', $inv->customer->id) }}">
                    {{ $inv->customer->name }}
                </a>
            </td>
            <td>
                @if ($inv->type === 'cash')
                    <span>كاش</span>
                @elseif($inv->type === 'credit')
                    <span>آجل</span>
                @else
                    <span>رصيد افتتاحي</span>
                @endif
            </td>
            <td>{{ number_format($inv->final_total + $inv->costs()->where('effect_cost', 'customer')->sum('amount'), 2) }} EGP</td>
            @if($inv->type === 'credit')
                <td>{{ number_format($inv->paid_amount, 2) }} EGP</td>
            @else 
                <td>{{ number_format($inv->paid_amount + $inv->costs()->where('effect_cost', 'customer')->sum('amount'), 2) }} EGP</td>
            @endif
            <td>
                @if ($inv->staute == 0)
                    <span class="badge badge-glow bg-danger">غير مدفوع</span>
                @elseif($inv->staute == 2)
                    <span class="badge badge-glow bg-warning">لم يتم التصفية</span>
                @else
                    <span class="badge badge-glow bg-success">مدفوعة</span>
                @endif
            </td>
        </tr>
    @endforeach
</table>