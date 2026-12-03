<div class="card">
    <div class="card-header">
        <h3 class="card-title">مبيعات التوريد</h3>
        <div class="card-action">
            <a href="{{ route('supplier.sales.add', ['id' => $supplier->id, 'tab' => 'toridate']) }}"
            class="btn btn-success btn-sm btn-md-normal waves-effect waves-float waves-light">
                <i data-feather="plus" class="me-1"></i>
                <span class="d-none d-md-inline">إضافة فاتورة توريد</span>
                <span class="d-inline d-md-none">إضافة</span>
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th>كود الفاتورة</th>
                    <th>تاريخ الفاتورة</th>
                    @if(!$supplier)
                        <th>اسم العميل</th>                        
                    @endif
                    <th>نوع الفاتورة</th>
                    <th>إجمالي الفاتورة</th>
                    <th>المبلغ المدفوع</th>
                    <th>حالة الفاتورة</th>
                    <th>تم التحديث بواسطة</th>
                    <th>إجراء</th>
                </tr>
                @foreach ($invoices_list_toridate as $inv)
                    <tr>
                        <td>
                            <a href="{{ route('supplier.sales.show', ['code' => $inv->code]) }}">
                                {{ $inv->code }}
                            </a>
                        </td>
                        <td>{{ $inv->date }}</td>
                        @if(!$supplier)
                            <td>
                                <a href="{{ route('supplier.account.show', $inv->supplier->id) }}">
                                    {{ $inv->supplier->name }}
                                </a>
                            </td>
                        @endif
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
                        <td>{{ $inv->user->name }}</td>
                        <td>
                            <a href="{{ route('supplier.sales.edit', ['id' => $inv->id, 'tab' => 'toridate']) }}"
                                class="btn btn-icon btn-success waves-effect waves-float waves-light editBtn"
                                title="تعديل">
                                <i data-feather='edit'></i>
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#delInvoiceSales"
                                data-id="{{ $inv->id }}"
                                data-supplier_id="{{ $inv->supplier_id }}"
                            class="btn btn-icon btn-danger waves-effect waves-float waves-light delBtn"
                            title="حذف">
                                <i data-feather='trash-2'></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
