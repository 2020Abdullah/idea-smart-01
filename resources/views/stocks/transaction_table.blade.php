<table class="table table-bordered">
    <tr>
        <th>التاريخ</th>
        <th>الجهة</th>
        <th>نوع الحركة</th>
        <th>الكمية المحركة</th>
        <th>البيان</th>
        <th>المرجع</th>
        {{-- <th>تمت الحركة بواسطة</th> --}}
    </tr>

    @foreach ($stock_movments as $move)
        @php
            // الكمية الأصلية
            $qty = $move->quantity;

            // وحدة التخزين
            $symbol = $stock->unit->symbol;

            // نوع الحركة (in / out)
            $isIn = $move->type === 'in';

            // تحويل الوحدة
            if ($symbol === 'g' || $symbol === 'k') {
                $display_qty = $qty / 1000;
                $unit_label = 'كجم';
            } elseif ($symbol === 'cm' || $symbol === 'm') {
                $display_qty = $qty;
                $unit_label = 'متر';
            } else {
                $display_qty = $qty;
                $unit_label = $stock->unit->name;
            }

            // تنسيق الرقم
            $display_qty = fmod($display_qty,1)==0 
                ? number_format($display_qty,0) 
                : number_format($display_qty,1);

            // علامة + أو -
            $sign = $isIn ? '+' : '-';
            $color = $isIn ? 'text-success' : 'text-danger';

        @endphp

        <tr>
            <td>{{ $move->date }}</td>

            {{-- الجهة --}}
            <td>
                @if ($move->related instanceof \App\Models\Supplier)
                    مورد : {{ $move->related->name }}
                @elseif ($move->related instanceof \App\Models\Customer)
                    عميل : {{ $move->related->name }}
                @else
                    لا توجد جهة
                @endif
            </td>

            {{-- نوع الحركة --}}
            <td>{{ $isIn ? 'وارد' : 'صادر' }}</td>

            {{-- الكمية --}}
            <td>
                <span class="{{ $color }}">
                    {{ $sign }}{{ $display_qty }} {{ $unit_label }}
                </span>
            </td>

            {{-- البيان --}}
            <td>{{ $move->note }}</td>

            {{-- المرجع --}}
            <td>
                @if ($move->related_type === 'App\Models\Supplier')
                    <a href="{{ route('supplier.invoice.show', $move->source_code) }}">
                        {{ $move->source_code }}
                    </a>

                @elseif ($move->related_type === 'App\Models\Customer')
                    <a href="{{ route('customer.invoice.show', $move->source_code) }}">
                        {{ $move->source_code }}
                    </a>

                @else
                    — لا يوجد —
                @endif
            </td>

            {{-- <td>{{ $move->user->name }}</td> --}}
        </tr>
    @endforeach
</table>
