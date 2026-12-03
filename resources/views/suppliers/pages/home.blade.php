<div class="card">
    <div class="card-header">
        <h3 class="card-title">كشف حساب مورد : {{ $supplier->name }}</h3>
        <div class="card-action">
            <button type="button" class="btn btn-success waves-effect waves-float waves-light" data-bs-toggle="modal" data-bs-target="#exportPdf">
                كشف حساب 
            </button>
        </div>
    </div>
    <hr />
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-1 text-center">
                <div class="card">
                    <div class="card-body">
                        <div class="card-balance">
                            <h3>الرصيد</h3>
                            <h4>{{ number_format($supplier->balance) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-1 text-center">
                <div class="card">
                    <div class="card-body">
                        <div class="card-balance">
                            <h3>إجمالي المدفوعات</h3>
                            <h4>{{ number_format($supplier->paymentTransactions()->sum('amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-1 text-center">
                <div class="card">
                    <div class="card-body">
                        <div class="card-balance">
                            <h3>إجمالي الفواتير</h3>
                            <h4>{{ number_format($invoices_list->sum('total_amount_invoice')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr />
    </div>
</div>