<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $customer->account->name }}</h3>
        <div class="card-action">
            <button type="button" class="btn btn-success waves-effect waves-float waves-light" data-bs-toggle="modal" data-bs-target="#exportPdf">
                كشف حساب 
            </button>
        </div>
    </div>
    <hr />
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-1 text-center">
                <div class="card">
                    <div class="card-body">
                        <div class="card-balance">
                            <h3>الرصيد</h3>
                            <h4>{{ number_format($customer->balance) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-1 text-center">
                <div class="card">
                    <div class="card-body">
                        <div class="card-balance">
                            <h3>الدفعات</h3>
                            <h4>{{ number_format($customer->paymentTransactions->sum('amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr />
    </div>
</div>