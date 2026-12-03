<!-- قائمة الأسعار -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">قائمة الأسعار</h3>
        <div class="card-action">
            <a href="{{ route('customer.price.add', $customer->id) }}" class="btn btn-success waves-effect waves-float waves-light">
                <i data-feather='check-circle'></i>
                <span>إضافة أصناف جديدة للعميل</span>
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-price">
                <thead>
                    <tr>
                        <th>التصنيف</th>
                        <th>المنتج</th>
                        <th>سعر التكلفة</th>
                        <th>سعر البيع</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list_price as $price)
                        <tr class="price-item">
                            @if (!isset($customer))
                                <td>{{ $price->customer?->name ?? '-' }}</td>
                            @endif
                            <td>{{ $price->category?->name ?? '-' }}</td>
                            <td>{{ $price->product?->name ?? '-' }}</td>
                            <td>
                                <input type="text" class="form-control price_cost"  data-id="{{ $price->id }}" name="price_cost" value="{{ number_format($price->price_cost, 2) }}" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control price_sale"  data-id="{{ $price->id }}" name="price_sale" value="{{ number_format($price->price_sale, 2) }}" readonly>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary editprice">تعديل السعر</button>
                            </td>
                        </tr>
                        @empty
                        <tr class="text-center">
                            <td colspan="5">لا يوجد أسعار مسجلة</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>            
        </div>
    </div>
    <div class="card-footer">
        {{ $list_price->links() }}
    </div>
</div>