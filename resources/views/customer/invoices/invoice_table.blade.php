<table class="table table-bordered">
    <tr>
        <th>كود الفاتورة</th>
        <th>تاريخ الفاتورة</th>
        @if(!isset($customer))
            <th>اسم العميل</th>                        
        @endif
        <th>فئة الفاتورة</th>
        <th>نوع الفاتورة</th>
        <th>الإجمالي النهائي</th>
        <th>المبلغ المدفوع</th>
        <th>حالة الفاتورة</th>
        <th>تم التحديث بواسطة</th>
        <th>إجراء</th>
    </tr>
    @foreach ($invoices_list as $inv)
        <tr>
            <td>
                <a href="{{ route('customer.invoice.show', $inv->code) }}">
                    {{ $inv->code }}
                </a>
            </td>
            <td>{{ $inv->date }}</td>
            @if(!isset($customer))
                @if ($inv->customer !== null)
                    <td>
                        <a href="{{ route('customer.account.show', $inv->customer->id) }}">
                            {{ $inv->customer->name }}
                        </a>
                    </td>
                @else 
                    <td>
                        <a href="{{ route('supplier.account.show', $inv->supplier->id) }}">
                            {{ $inv->supplier->name }}
                        </a>
                    </td>
                @endif
            @endif
            <td>
                @if ($inv->category === 'la7amat')
                    <span>فاتورة لحامات</span>
                @else
                    <span>فاتورة توريدات</span>
                @endif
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
            <td>{{ number_format($inv->final_total, 2) }}</td>
            @if($inv->type != 'credit')
                <td>{{ number_format($inv->paid_amount, 2) }}</td>
            @else 
                <td>{{ number_format($inv->paid_amount, 2) }}</td>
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
            <td>{{ $inv->user->name }}</td>
            <td>
                <a href="{{ route('customer.invoice.edit', ['id' => $inv->id, 'tab' => $inv->category]) }}"
                    class="btn btn-icon btn-success waves-effect waves-float waves-light editBtn"
                    title="تعديل">
                    <i data-feather='edit'></i>
                </a>
                <a href="#" data-bs-toggle="modal" data-bs-target="#delInvoice"
                    data-id="{{ $inv->id }}"
                    data-customer_id="{{ $inv->customer_id }}"
                class="btn btn-icon btn-danger waves-effect waves-float waves-light delBtn"
                title="حذف">
                    <i data-feather='trash-2'></i>
                </a>
            </td>
        </tr>
    @endforeach
</table>
