<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 14px; color: #333; }
        .header { width: 100%; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { width: 100px; }
        .title { text-align: center; font-size: 20px; font-weight: bold; }
        
        /* معلومات الجرد */
        .info-table { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        .info-table td { padding: 8px; border: 1px solid #ddd; }
        
        /* جدول الأصناف */
        .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th { background-color: #f2f2f2; padding: 10px; border: 1px solid #ccc; text-align: center; }
        .items-table td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        
        .status-badge { font-weight: bold; padding: 5px; }
        .text-danger { color: #d63031; }
        .text-success { color: #00b894; }
    </style>
</head>
<body>

    <table class="header">
        <tr>
            <td style="width: 50%;">
                <img src="{{ asset('elfateh/public/' . $company->logo) }}" alt="Logo" style="width: 60px;">
            </td>
            <td style="width: 50%; text-align: left;">
                <h2>تقرير جرد المخزن</h2>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td><strong>المخزن:</strong> {{ $inventory->storeHouse->name }}</td>
            <td><strong>تاريخ الجرد:</strong> {{ $inventory->date }}</td>
        </tr>
        <tr>
            <td><strong>المسؤول:</strong> {{ $inventory->user->name ?? '' }}</td>
            @if($inventory->items()->sum('difference') > 0)
                <span class="badge badge-glow bg-warning">يوجد فائض في المخزن</span>
            @elseif($inventory->items()->sum('difference') < 0)
                <span class="badge badge-glow bg-danger">يوجد عجز في المخزن</span>
            @else 
                <span class="badge badge-glow bg-success">لا يوجد عجز او فائض</span>
            @endif
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>الصنف</th>
                <th>الكمية في النظام</th>
                <th>الكمية الفعلية</th>
                <th>الفرق</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventory->items as $item)
            <tr>
                <td>{{ $item->stock->category->full_path }} / {{ $item->stock->product->name }}</td>
                <td>{{ $item->system_qty }}</td>
                <td>{{ $item->actual_qty }}</td>
                <td class="{{ $item->difference >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ $item->difference }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>