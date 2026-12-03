<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: dejavusans;
            direction: rtl;
        }
        .header {
            background: linear-gradient(to right, #4e73df, #1cc88a);
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            border-radius: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #4e73df;
            color: white;
            padding: 10px;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .total {
            background: #f8f9fc;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: gray;
        }
    </style>
</head>
<body>

<div class="header">
    {{ $data['title'] }}
</div>

<p>📅 التاريخ: {{ $data['date'] }}</p>

<table>
    <tr>
        <th>المنتج</th>
        <th>السعر</th>
    </tr>

    @php $total = 0; @endphp

    @foreach($data['items'] as $item)
        @php $total += $item['price']; @endphp
        <tr>
            <td>{{ $item['name'] }}</td>
            <td>{{ $item['price'] }} ج</td>
        </tr>
    @endforeach

    <tr class="total">
        <td>الإجمالي</td>
        <td>{{ $total }} ج</td>
    </tr>
</table>

<div class="footer">
    © {{ date('Y') }} - نظام التقارير
</div>

</body>
</html>
