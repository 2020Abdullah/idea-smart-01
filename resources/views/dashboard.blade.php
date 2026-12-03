@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css-rtl/flatpickr.min.css') }}">
<style>
    @media (max-width: 768px) {
        #salesChart {
            height: 250px !important;
        }
    }

    @media (min-width: 769px) {
        #salesChart {
            height: 400px !important;
        }
    }
    #profitLossChart {
        max-width: 200px;
        max-height: 200px;
        margin: auto;
    }
</style>
@endsection

@section('content')
<div class="dashboard">
    <div class="container-fluid">

    <!-- عنوان الصفحة -->
    <div class="mb-2">
        <h2 class="fw-bold text-dark mb-1">لوحة التحكم</h2>
        <hr class="mt-0" style="width:120px; height:3px; background:#4e73df; opacity:1;">
    </div>

    <!-- كارد الترحيب -->
    <div class="row mb-2">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-4 bg-white p-2">

                <h5 class="fw-bold text-dark mb-2">
                     أهلاً وسهلاً يا 
                     <span class="text-success">{{ auth()->user()->name }}</span>
                </h5>

                <p class="text-dark mb-0">
                    نرحب بك في نظام الإدارة المحاسبية، حيث يمكنك متابعة فواتيرك
                    وحساباتك وتقاريرك بكل سهولة وتنظيم. نتمنى لك تجربة عملية وناجحة.
                </p>

            </div>
        </div>
    </div>

        <!-- عنوان الإحصائيات -->
        <h4 class="fw-bold text-secondary mb-1">إحصائيات النظام</h4>
        <hr class="mt-0" style="width:120px; height:3px; background:#4e73df; opacity:1;">
        <div class="row text-center">
            @can('supplier.index')
                <div class="col-md-3">
                    <div class="card">
                        <a href="{{ route('supplier.index') }}">
                            <div class="card-body">
                                <h4 class="mb-2">الموردين</h4>
                                <h3>{{ $suppliersCount }}</h3>
                            </div>
                        </a>
                    </div>
                </div>
            @endcan

            @can('customer.index')
                <div class="col-md-3">
                    <div class="card">
                        <a href="{{ route('customer.index') }}">
                            <div class="card-body">
                                <h4 class="mb-2">العملاء</h4>
                                <h3>{{ $customerCount }}</h3>
                            </div>
                        </a>
                    </div>
                </div>
            @endcan

            
            @can('supplier.invoices.index')
                <div class="col-md-3">
                    <div class="card">
                        <a href="{{ route('supplier.invoice.index') }}">
                            <div class="card-body">
                                <h4 class="mb-2">المشتريات</h4>
                                <h3>{{ number_format($total_Purchase, 2) }}</h3>
                            </div>
                        </a>
                    </div>
                </div>
            @endcan

            @can('customer.invoices.index')
                <div class="col-md-3">
                    <div class="card">
                        <a href="{{ route('customer.invoice.index') }}">
                            <div class="card-body">
                                <h4 class="mb-2">المصروفات</h4>
                                <h3>{{ number_format(abs($totalExpenses), 2) }}</h3>
                            </div>
                        </a>
                    </div>
                </div>
            @endcan

            @can('customer.invoices.index')
                <div class="col-md-3">
                    <div class="card">
                        <a href="{{ route('customer.invoice.index') }}">
                            <div class="card-body">
                                <h4 class="mb-2">المبيعات</h4>
                                <h3>{{ number_format($total_sales, 2) }}</h3>
                            </div>
                        </a>
                    </div>
                </div>
            @endcan


            @can('charts.view')
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <canvas id="profitLossChart" width="200" height="200"></canvas>
                        </div>
                    </div>
                    <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h5>تحليل المبيعات</h5>
                                <input type="text" id="dateRange" class="form-control" placeholder="اختر الفترة" style="width: 250px;">
                            </div>
                            <div class="card-body">
                                <canvas id="salesChart" height="120"></canvas>
                            </div>
                    </div> 
                </div>
            @endcan

        </div>
    </div>    
</div>
@endsection

@section('js')
<script src="{{ asset('assets/js/flatpickr.js') }}"></script>
<script src="{{ asset('assets/js/chart.js') }}"></script>
@Can('charts.view')
<script>
    $(function() {
    // ================== Sales Chart ==================
    let ctx = document.getElementById('salesChart')?.getContext('2d');
    let chart;

    if (ctx) {
        // flatpickr لتحديد المدى
        flatpickr("#dateRange", {
            mode: "range",
            dateFormat: "Y-m-d", // مناسب للداتابيز
            onClose: function(selectedDates, dateStr) {
                if (!dateStr) return;

                let dates = dateStr.split(" to ");
                if (dates.length === 2) {
                    let start = dates[0];
                    let end = dates[1];

                    loadChart(start, end); // عند اختيار التاريخ
                }
            }
        });

        // أول تحميل بدون فلترة
        loadChart();
    }

    function loadChart(start = null, end = null) {
        let url = '/dashboard/sales-chart';
        if (start && end) {
            url += `?start=${start}&end=${end}`;
        }

        fetch(url)
        .then(res => res.json())
        .then(data => {
            if (!ctx) return;

            if (!Array.isArray(data)) {
                console.error("Invalid data format:", data);
                return;
            }

            let labels = data.map(d => d.day);
            let sales = data.map(d => d.total_sales);
            let costs = data.map(d => d.total_costs);

            if (chart) chart.destroy();

            chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'المبيعات', data: sales, backgroundColor: '#4e73df' },
                        { label: 'المشتريات + التكاليف', data: costs, backgroundColor: '#e74a3b' }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' },
                        title: { 
                            display: true, 
                            text: start && end 
                                ? `إحصائيات من ${start} إلى ${end}` 
                                : 'إحصائيات المبيعات والمشتريات اليومية' 
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'القيمة' } },
                        x: { title: { display: true, text: 'اليوم' } }
                    }
                }
            });
        })
        .catch(err => console.error('Error loading chart:', err));
    }

    // ================== Profit/Loss Chart ==================
    let chartInstance = null;
    let ctx2 = document.getElementById("profitLossChart")?.getContext("2d");

    if (ctx2) {
        // تحميل الرسم البياني مباشرة بدون فلتر
        loadProfitLossChart();
    }

    function loadProfitLossChart() {
        $.ajax({
            url: "{{ route('profit.loss.chart') }}",
            method: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            data: {}, // بدون start أو end
            success: function(response) {
                if (!ctx2) return;

                let data = response.pie_chart ?? response;

                if (chartInstance) chartInstance.destroy();

                chartInstance = new Chart(ctx2, {
                    type: "doughnut",
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: "65%",
                        plugins: {
                            legend: { position: "bottom" },
                            title: { display: true, text: `مقارنة المبيعات بإجمالي التكاليف` },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let value = context.parsed;
                                        let dataset = context.dataset.data;
                                        let total = dataset.reduce((sum, val) => sum + (Number(val) || 0), 0);
                                        let percent = total ? ((value / total) * 100).toFixed(2) : 0;
                                        return context.label + ': ' + value + ' (' + percent + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
            },
            error: function(xhr){
                console.error("Error loading profit/loss chart:", xhr.responseText || xhr.statusText);
            }
        });
    }


    });
</script>
@endcan
@endsection