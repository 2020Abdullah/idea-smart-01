<!DOCTYPE html>
<html>
<head>
<style>
@font-face {
    font-family: 'Kufi';
    src: url('data:font/ttf;base64,AAEAAAALAIAAAwAwT1MvMg8S...') format('truetype');
}

body {
    font-family: 'Kufi', sans-serif;
    direction: rtl;
    text-align: right;
    margin: 0;
    padding: 0;
    color: #222;
}

.page {
    border: 2px solid #2c3e50;
    padding: 18px;
    height: 100%;
}

/* HEADER */
.header-table {
    width: 100%;
    border-bottom: 2px solid #1f4e79;
    margin-bottom: 15px;
}

.company-info {
    font-size: 13px;
    line-height: 1.8;
}

.logo img {
    width: 110px;
}

/* TITLE */
.offer-title {
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    margin: 10px 0 15px;
    color: #1f4e79;
}

/* INFO BAR */
.info-bar td {
    padding: 6px;
    font-size: 14px;
    font-weight: bold;
}

/* TABLE */
.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.items-table th {
    background: #1f4e79;
    color: white;
    padding: 7px;
    font-size: 14px;
}

.items-table td {
    padding: 7px;
    border-bottom: 1px solid #ccc;
    font-size: 13px;
}

.items-table tr:nth-child(even) td {
    background: #f2f6fc;
}

.total-row td {
    background: #dbe5f1 !important;
    font-size: 15px;
    font-weight: bold;
}

/* FOOTER VERTICAL */
.footer {
    margin-top: 18px;
    border-top: 2px solid #1f4e79;
    padding-top: 10px;
    font-size: 14px;
    line-height: 1.9;
}

.footer div {
    margin-bottom: 4px;
}

.signature {
    margin-top: 25px;
    text-align: center;
    font-size: 17px;
    font-weight: bold;
    color: #333;
}
</style>

</head>
<body>

<div class="page">
    <!-- HEADER -->
    <table class="header-table">
        <tr>
            <td class="company-info">
                <strong>{{ $app->company_name }}</strong><br>
                <p class="info">{{ $app->company_info }}</p>
                <br>
                <p>
                    رقم التعريف الضريبي: {{ $app->Tax_number }}<br>
                    المهندس: محمد عثمان <br>
                    الهاتف: {{ $app->phone }}
                </p>
            </td>
            <td class="logo">
                <img src="{{ asset('elfateh/public/' . $app->logo) }}" alt="Logo" style="width: 100px; height: 100px; display: block; margin: 0 auto 10px auto;">
            </td>
        </tr>
    </table>
    
    <div class="offer-title">إذن استلام بضاعة</div>
    
    <table class="info-bar">
        <tr>
            <td>التاريخ: {{ $good_target->date }}</td>
            <td>كود الإذن : {{ $good_target->code }}</td>
            <td>{{ $good_target->related->name }}</td>
        </tr>
    </table>
    
    <!-- ITEMS TABLE -->
    <table class="items-table">
        <tr>
            <th>المنتج</th>
            <th>العرض</th>
            <th>الكمية</th>
            <th>الكمية المستلمة فعلياً</th>
        </tr>
    
        @foreach($good_target->items as $item)
        <tr>
            <td>{{ $item->product->category->full_path }} / {{ $item->product->name }}</td>
            <td>{{ $item->size }}</td>
            <td>{{ $item->invoice_qty }}</td>
            <td>{{ $item->received_qty }}</td>
        </tr>
        @endforeach
    
        <tr class="total-row">
            <td colspan="3">الإجمالي</td>
            <td>{{ $good_target->items->sum('received_qty') }}</td>
        </tr>
    </table>

    <div class="signature">
        وتفضلوا بقبول وافر الاحترام
    </div>
</div>

</body>
</html>
