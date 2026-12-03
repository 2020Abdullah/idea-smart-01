<div class="card">
    <div class="card-header">
        @if (isset($supplier))
            <h3 class="card-title">قائمة أسعار المورد : {{ $supplier->name }}</h3>
        @else
            <h3 class="card-title">قائمة اسعار الموردين</h3>
        @endif
        @if (isset($supplier))
            <div class="card-action">
                <a href="{{ route('supplier.price.add', $supplier->id) }}" class="btn btn-success waves-effect waves-float waves-light">
                    <i data-feather='check-circle'></i>
                    <span>إضافة أصناف جديدة للمورد</span>
                </a>
            </div>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        @if (!isset($supplier))
                            <th>اسم المورد</th>
                        @endif
                        <th>التصنيف</th>
                        <th>المنتج</th>
                        <th>العرض</th>
                        <th>السعر</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list_price as $price)
                        <tr class="price-item">
                            @if (!isset($supplier))
                                <td>{{ $price->supplier?->name ?? '-' }}</td>
                            @endif
                            <td>{{ $price->category?->name ?? '-' }}</td>
                            <td>{{ $price->product?->name ?? '-' }}</td>
                            <td>{{ $price->size ?? '-' }}</td>
                            <td>
                                <input type="text" class="form-control price"  data-id="{{ $price->id }}" name="price" value="{{ number_format($price->price, 2) }}" readonly>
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
        {{ $list_price->appends(request()->all())->links() }}
    </div>
</div>