<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col">
                <div class="card-balance">
                    <h3>مجموع الربحية</h3>
                    <h4>{{ number_format($amounts, 2) }} EGP</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">حركات البند : {{ $profitItems->name }}</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>الترتيب</th>
                        <th>التاريخ</th>
                        <th>الخزنة</th>
                        <th>كود الفاتورة</th>
                        <th>البيان</th>
                        <th>مبلغ الربيحة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($profits as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->date }}</td>
                            <td>{{ $p->account->name }}</td>
                            <td>
                                @if($p->invoice)
                                    <a href="{{ route('customer.invoice.show', $p->invoice->code) }}">
                                        {{ $p->invoice->code }}
                                    </a>
                                @else
                                    <span class="text-danger">غير مرتبط بفاتورة</span>
                                @endif
                            </td>
                            <td>{{ $p->note }}</td>
                            <td>{{ $p->amount }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">لا توجد اى حركات لهذا البند.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $profits->links() }}
    </div>
</div>
