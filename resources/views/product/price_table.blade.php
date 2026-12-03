<table class="table table-bordered">
    <tr>
        <th>رقم الشحنة</th>
        <th>تاريخ الشحنة</th>
        <th>المورد</th>
        <th>المخزون</th>
        <th>الوحدة</th>
        <th>العرض</th>
        <th>سعر الشراء الأساسي</th>
        <th>سعر تكلفة الوحدة</th>
        <th>تعيين سعر التكلفة</th>
    </tr>
    @forelse ($ProductCost as $cost)
        @php
            // التحويل لوحدة البيع النهائية
            $unitName = $cost->stock->unit->symbol === 'cm' ? 'متر' : $cost->stock->unit->name;

        @endphp
        <tr class="{{ $cost->is_sell == 1 ? 'bg-success text-white' :  ''}}">
            <td>{{ $loop->iteration }}</td>
            <td>{{ $cost->date }}</td>
            <td>{{ $cost->invoice->supplier->name ?? "_" }}</td>
            <td>{{ $cost->stock->category->full_path ?? "_" }} / {{ $cost->stock->product->name ?? "_" }}</td>
            <td>{{ $unitName }}</td>
            <td>{{ $cost->stock->size ?? '_' }}</td>
            <td>{{ number_format($cost->base_cost) }}</td>
            <td>{{ number_format($cost->cost_share) }}</td>
            <td>
                <a href="#" 
                   data-bs-toggle="modal" 
                   data-id="{{ $cost->id }}" 
                   data-base_cost="{{ $cost->base_cost }}" 
                   data-cost_share="{{ $cost->cost_share }}" 
                   data-bs-target="#editCost" 
                   class="btn btn-icon btn-info waves-effect waves-float waves-light editPriceBtn">
                    <i data-feather='edit'></i>
                    <span>تعديل</span>
                </a>
            </td>
        </tr>
    @empty
        <tr class="text-center">
            <td colspan="9">لا يوجد بضاعة مضافة بعد</td>
        </tr>
    @endforelse
</table>