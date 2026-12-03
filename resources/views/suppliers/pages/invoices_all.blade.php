<!-- بحث متقدم -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">بحث متقدم</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('supplier.invoice.filter') }}" id="searchForm" method="POST">
            @csrf
            <input type="hidden" name="supplier_id" value="{{ $supplier->id }}" class="supplier_id">
            <div class="row">
                <div class="col-md-4 mb-1">
                    <label class="form-label">من</label>
                    <input type="date" class="form-control start_date" name="start_date" placeholder="YYY-MMM-DDD">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">إلي</label>
                    <input type="date" class="form-control end_date" name="end_date" placeholder="YYY-MMM-DDD">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">نوع الفاتورة</label>
                    <select name="invoice_type" class="form-select">
                        <option value="">اختر ...</option>
                        <option value="cash">كاش</option>
                        <option value="credit">آجل</option>
                    </select>
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">حالة الفاتورة</label>
                    <select name="invoice_staute" class="form-select">
                        <option value="">اختر ...</option>
                        <option value="1">مدفوعة</option>
                        <option value="unpaid">غير مدفوعة</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">بحث بكود الفاتورة ...</label>
                    <input type="text" class="form-control searchCode" name="searchCode" placeholder="بحث بكود الفاتورة ...">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-outline-success waves-effect mt-2">بحث</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- فواتير المورد -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">فواتير المورد</h3>
        <div class="card-action">
            <a href="{{ route('supplier.target.invoice.add', $supplier->id) }}" class="btn btn-success waves-effect waves-float waves-light">
                <i data-feather='plus'></i>
                <span>إضافة فاتورة</span>
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div class="table-invoices">
                @include('suppliers.invoices.invoice_table')
            </div>
        </div>
    </div>
    <div class="card-footer">
        {{ $invoices_list->appends(request()->all())->links() }}
    </div>
</div>