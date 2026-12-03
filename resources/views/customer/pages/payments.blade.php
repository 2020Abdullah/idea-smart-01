<!-- بحث متقدم -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">فلتر الدفعات</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('customer.payment.filter') }}" id="searchPayForm" method="POST">
            @csrf
            <input type="hidden" name="customer_id" value="{{ $customer->id }}" class="customer_id">
            <div class="row">
                <div class="col-md-4 mb-1">
                    <label class="form-label">من</label>
                    <input type="date" class="form-control dateForm start_date" name="start_date" placeholder="YYY-MMM-DDD" required>
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">إلي</label>
                    <input type="date" class="form-control dateForm end_date" name="end_date" placeholder="YYY-MMM-DDD" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-outline-success waves-effect mt-2">بحث</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- الدفعات -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">الدفعات</h3>
        <div class="card-action">
            <a href="#" data-bs-toggle="modal" data-bs-target="#PaymentBalance"
                data-customer_id="{{ $customer->id }}"
                class="paymentBtn btn btn-icon btn-success waves-effect waves-float waves-light"
                >
                <i data-feather='credit-card'></i>
                <span>دفعة</span>
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive pay-content">
            @include('customer.payment.table')             
        </div>
    </div>
    <div class="card-footer">
        {{ $payments->links() }}
    </div>
</div>
