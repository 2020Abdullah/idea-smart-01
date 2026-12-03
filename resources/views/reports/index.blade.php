@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">التقارير</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">عرض التقارير</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css-rtl/flatpickr.min.css') }}">
@endsection

@section('content')
<!-- show all errors -->
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <div class="alert alert-danger">
            <div class="alert-body">
                <span>{{$error}}</span>
            </div>
        </div>
    @endforeach
@endif
<div class="card">
    <div class="card-body">
        <form action="{{ route('reports.create') }}" method="POST" id="formReport">
            @csrf
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label">من</label>
                        <input type="text" class="form-control dateForm date_from" name="date_from" placeholder="الفترة من">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label">إلي</label>
                        <input type="text" class="form-control dateForm date_to" name="date_to" placeholder="الفترة إلي">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label">نوع التقرير</label>
                        <select name="report_type" class="form-select report_type">
                            <option value="" selected>-- اختر نوع التقرير --</option>
                            <option value="expense">المصروفات</option>
                            <option value="profits">الأرباح</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label">العنصر</label>
                        <select name="report_item" class="form-select report_item">
                            <option value="" selected>-- العنصر --</option>
                        </select>
                    </div>
                </div>                
                <div class="col-md-12">
                    <div class="mb-1">
                        <button type="submit" class="btn btn-success ReportCreateBtn w-100" disabled>إنشاء تقرير</button>
                    </div>
                </div>                
            </div>
        </form>
    </div>
</div>

<!-- show reports -->
<div class="card">
    <div class="card-body">
        <div class="report_sheet">
            <h3 class="text-center">لا يوجد اى بيانات حتي الآن</h3>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="{{ asset('assets/js/flatpickr.js') }}"></script>
<script>
$(function(){
    // active ajax 
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // active date
    flatpickr(".dateForm", {
        dateFormat: "Y-m-d",
    });

    // change report_type
    $(document).on('change', '.report_type', function(e){
        let report = $(this).val();
        if(report != ''){
            $.ajax({
                url: "{{ route('getReportItem') }}",
                method: 'POST',
                data: {
                    report_type: report 
                },
                success: function (response) {
                    $('.report_item').empty();
                    $('.report_item').append(`<option value="" selected>-- اختر عنصر --</option>`)
                    $.each(response.data, function(index, item){
                        $('.report_item').append(`<option value="${item.id}">${item.name}</option>`)
                    });
                },
                error: function(xhr){
                    console.log(xhr);
                },
            });

            //active button create reports
            $(".ReportCreateBtn").prop('disabled', false);
        }
        else {
            $(".ReportCreateBtn").prop('disabled', true);
        }
    });

    let table = $('#reportTable').DataTable({
        data: [],
        columns: [
            { data: null, render: (d,t,r,m)=> m.row + 1 },
            { data: 'date' },
            { data: 'item' },
            { data: 'desc' },
            { data: 'amount' }
        ]
    });

    // submit reports
    $(document).on('submit', '#formReport', function(e){
        e.preventDefault();
        let action = $(this).attr('action');
        let formData = $(this).serialize();
        $.ajax({
            url: action,
            method: 'POST',
            data: formData,
            beforeSend: function () {
                $('#loading-excute').fadeIn(500);
            },
            success: function (response) {  
                // حساب الإجمالي
                let total = 0;
                let html = '';
                
                if(response.report_type === 'expense'){
                    total = response.data.reduce((sum, item) => sum + Number(item.amount), 0)
                    html = `
                    <table class="table table-bordered table-striped" id="reportTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>التاريخ</th>
                                    <th>نوع العملية</th>
                                    <th>اسم العنصر</th>
                                    <th>الوصف</th>
                                    <th>كود المرجع</th>
                                    <th>المبلغ</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        `;
                                        
                    $.each(response.data, function(index, item){
                        let link = '-';
        
                        if (item.source_code) {
        
                            if (item.operation_type === 'Supplier_invoice') {
                                link = `<a href="/supplier/invoice/${item.source_code}/show" target="_blank">${item.source_code}</a>`;
                            }
        
                            else if (item.operation_type === 'CustomerInvoices') {
                                link = `<a href="/customer/invoice/${item.source_code}/show" target="_blank">${item.source_code}</a>`;
                            }
                        }
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${item.date}</td>
                                <td>${item.operation_name}</td>
                                <td>${item.item_name}</td>
                                <td>${item.note ?? '-'}</td>
                                <td>${link}</td>
                                <td>${item.amount}</td>
                            </tr>
                        `;
                    });
    
                    html += `
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="6" class="text-center">الإجمالي:</th>
                                    <th>${total}</th>
                                </tr>
                            </tfoot>
                        </table>
                    `;
                }
                else if (response.report_type === 'sales')
                {
                    
                }
                else {
                    total = response.data.reduce((sum, item) => sum + Number(item.amount), 0);
                    html = `
                        <table class="table table-bordered table-striped" id="reportTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>تاريخ العملية</th>
                                    <th>عنصر الربح</th>
                                    <th>الحساب المالي</th>
                                    <th>الوصف</th>
                                    <th>كود المرجع</th>
                                    <th>المبلغ</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    $.each(response.data, function(index, item){
                        
                        let codeLink = '-';

                        if (item.source_code) {
                            codeLink = `<a 
                                href="/customer/invoice/${item.source_code}/show" 
                                target="_blank">${item.source_code}</a>`;
                        }

                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${item.date}</td>
                                <td>${item.item_name}</td>
                                <td>${item.account_name}</td>
                                <td>${item.note}</td>
                                <td>${codeLink}</td>
                                <td>${item.amount}</td>
                            </tr>
                        `;
                    });

                    html += `
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="6" class="text-center">الإجمالي:</th>
                                    <th>${total}</th>
                                </tr>
                            </tfoot>
                        </table>
                    `;
                }

                $('.report_sheet').html(html);
                // تفعيل DataTable مع خيارات التصدير
                if ($.fn.DataTable.isDataTable('#reportTable')) {
                    $('#reportTable').DataTable().destroy();
                }

                $('#reportTable').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            title: 'تقرير',
                            text: 'تصدير Excel'
                        }
                    ],
                    paging: true,
                    searching: true,
                    ordering: true
                });

                feather.replace();
            },
            error: function(xhr){
                console.log(xhr);
            },
            complete: function(){
                $('#loading-excute').fadeOut(500);
                feather.replace();
            }
        });
    })
});
</script>
@endsection