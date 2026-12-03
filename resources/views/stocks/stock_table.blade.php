<table class="table table-bordered">
    <tr>
        <th>التاريخ</th>
        <th>التصنيف</th>
        <th>المنتج</th>
        @if ($store->name === 'مخزن التوريدات')
            <th>الطول</th>    
            <th>العرض</th>    
        @endif
        <th>الكمية الواردة</th>
        <th>الكمية المتبقية</th>
        <th>عرض الحركات</th>
    </tr>
    @foreach ($stocks as $stock)
        @php
            $in = $stock->movements->where('type', 'in')->sum('quantity');
            $out = $stock->movements->where('type', 'out')->sum('quantity');
            $remaining = $in - $out;

            // تحويل الكميات للعرض حسب الوحدة
            if ($stock->unit->symbol === 'g' || $stock->unit->symbol === 'kg') {
                // جرام → كجم
                $inDisplay = $in / 1000;
                $remainingDisplay = $remaining / 1000;
                $unitLabel = 'كجم';
            } elseif ($stock->unit->symbol === 'cm' || $stock->unit->symbol === 'm') {
                $inDisplay = $in;
                $remainingDisplay = $remaining;
                $unitLabel = 'متر';
            } else {
                $inDisplay = $in;
                $remainingDisplay = $remaining;
                $unitLabel = $stock->unit->name;
            }

            // تنسيق الأرقام
            $inDisplay = fmod($inDisplay, 1) == 0 ? number_format($inDisplay, 0) : number_format($inDisplay, 1);
            $remainingDisplay = fmod($remainingDisplay, 1) == 0 ? number_format($remainingDisplay, 0) : number_format($remainingDisplay, 1);

            // الطول والعرض
            $length = fmod($stock->length ?? 0, 1) == 0 ? number_format($stock->length ?? 0, 0) : number_format($stock->length ?? 0, 2);
            $size = fmod($stock->size ?? 0, 1) == 0 ? number_format($stock->size ?? 0, 0) : number_format($stock->size ?? 0, 2);
        @endphp

        <tr>
            <td>{{ $stock->date }}</td>
            <td>{{ $stock->category->fullPath() }}</td>
            <td>{{ $stock->product->name }}</td>

            @if ($store->name === 'مخزن التوريدات')
                <td>{{ $length }} م</td>
                <td>{{ $size }} م</td>
            @endif

            {{-- الكمية الواردة --}}
            <td>{{ $inDisplay }} {{ $unitLabel }}</td>

            {{-- الكمية المتبقية --}}
            <td>{{ $remainingDisplay }} {{ $unitLabel }}</td>

            {{-- زر عرض الحركات --}}
            <td>
                <a href="{{ route('stock.show', ['store_id' => $store->id, 'stock_id' => $stock->id]) }}" 
                   class="btn btn-info waves-effect">
                    <i data-feather='eye'></i>
                    <span>حركات الصنف</span>
                </a>
                <a href="{{ route('stock.add', $store->id) }}?cat_id={{ $stock->category_id }}&product_id={{ $stock->product_id }}&size={{ $stock->size }}&length={{ $stock->length }}" 
                   class="btn btn-danger waves-effect">
                    <i data-feather='plus'></i>
                    <span>إضافة حركة جرد</span>
                </a>
            </td>
        </tr>
    @endforeach
</table>
