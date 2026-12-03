<table class="table table-bordered">
<thead>
    <tr>
        <th>رقم الدفعة</th>
        <th>تاريخ الدفعة</th>
        <th>مبلغ الدفعة</th>
        <th>البيان</th>
        <th>إجراء</th>
    </tr>
</thead>
<tbody>
    @foreach ($payments as $trans)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $trans->payment_date }}</td>
            <td>
                <span class="text-success">+{{ number_format($trans->amount, 2) }}</span>
            </td>
            <td>{{ $trans->description }}</td>
            <td>
                <a href="#" data-bs-toggle="modal" data-bs-target="#PaymentBalanceUpdate"
                    data-id="{{ $trans->id }}"
                    data-description="{{ $trans->description }}"
                    data-date="{{ $trans->payment_date }}"
                    data-amount="{{ $trans->amount }}"
                    class="paymentBtnEdit btn btn-icon btn-success waves-effect waves-float waves-light creditOpenBtn"
                    >
                    <i data-feather='edit'></i>
                    <span>تعديل الدفعة</span>
                </a>
                <a href="#" data-bs-toggle="modal" data-bs-target="#PaymentDelete"
                    data-id="{{ $trans->id }}"
                    class="paymentBtnDel btn btn-icon btn-danger waves-effect waves-float waves-light creditOpenBtn"
                    >
                    <i data-feather='trash'></i>
                    <span>حذف الدفعة</span>
                </a>
            </td>
        </tr>
    @endforeach
</tbody>
</table>   