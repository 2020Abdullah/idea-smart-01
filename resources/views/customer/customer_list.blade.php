<table class="table table-bordered">
    <tr>
        <th>اسم العميل</th>
        <th>الرصيد</th>
        <th>تم الإضافة بواسطة</th>
        <th>إجراء</th>
    </tr>
    @forelse ($customer_list as $c)
        <tr>
            <td>
                <a href="{{ route('customer.account.show', $c->id) }}">
                    {{ $c->name }}
                </a>
            </td>
            <td>{{ number_format($c->balance ) }}</td>
            <td>{{ $c->user->name }}</td>
            <td>
                <a href="#" data-customer_id="{{ $c->id }}" data-bs-toggle="modal" data-bs-target="#delCustomer" class="delBtn btn btn-danger waves-effect waves-float waves-light">
                    <i data-feather='trash'></i>
                    <span>حذف</span>
                </a>
            </td>
        </tr>
    @empty
        <tr class="text-center">
            <td colspan="4">لا يوجد عملاء مضافة</td>
        </tr>
    @endforelse
</table>