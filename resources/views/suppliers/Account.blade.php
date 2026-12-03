@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css-rtl/flatpickr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css-rtl/pages/page-profile.css') }}">
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">صفحة المورد</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('supplier.index') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">حساب المورد</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')

<div id="user-profile">
    <div class="col-12">
        <div class="card profile-header mb-2">
            <!-- profile cover photo -->
            <img class="card-img-top" height="300" src="{{ asset('assets/images/banner/banner2.jpg') }}" alt="User Profile Image">
            <!--/ profile cover photo -->
    
            <div class="position-relative">
                <!-- profile picture -->
                <div class="profile-img-container d-flex align-items-center">
                    <div class="profile-img">
                        <img src="{{ asset('assets/images/web/profile.png') }}" class="rounded img-fluid" alt="Card image">
                    </div>
                    <!-- profile title -->
                    <div class="profile-title ms-3">
                        <h2 class="text-white">{{ $supplier->name }}</h2>
                        {{-- <p class="text-white"></p> --}}
                    </div>
                </div>
            </div>
    
            <!-- tabs pill -->
            <div class="profile-header-nav">
                <!-- navbar -->
                <nav class="navbar navbar-expand-md navbar-light justify-content-end justify-content-md-between w-100">
                    <button class="btn btn-icon navbar-toggler waves-effect waves-float waves-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-align-justify font-medium-5"><line x1="21" y1="10" x2="3" y2="10"></line><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="14" x2="3" y2="14"></line><line x1="21" y1="18" x2="3" y2="18"></line></svg>
                    </button>
    
                    <!-- collapse  -->
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <div class="profile-tabs d-flex justify-content-between flex-wrap mt-1 mt-md-0">
                            <ul class="nav nav-pills mb-0">
                                <li class="nav-item">
                                    <a class="nav-link fw-bold {{ request('tab') == 'home' || !request('tab') ? 'active' : '' }}" href="?page=home">
                                        <span class="d-none d-md-block">الرئيسية</span>
                                        <i data-feather='home' class="d-block d-md-none"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'payments' ? 'active' : '' }}" href="?tab=payments">
                                        <span class="d-none d-md-block">الدفعات</span>
                                        <i data-feather='credit-card' class="d-block d-md-none"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'invoices' ? 'active' : '' }}" href="?tab=invoices">
                                        <span class="d-none d-md-block">المشتريات</span>
                                        <i data-feather='file-text' class="d-block d-md-none"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'sales_la7amat' ? 'active' : '' }}" href="?tab=sales_la7amat">
                                        <span class="d-none d-md-block">مبيعات اللحام </span>
                                        <i data-feather='file-text' class="d-block d-md-none"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'sales_toridate' ? 'active' : '' }}" href="?tab=sales_toridate">
                                        <span class="d-none d-md-block">مبيعات التوريد</span>
                                        <i data-feather='file-text' class="d-block d-md-none"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'prices' ? 'active' : '' }}" href="?tab=prices">
                                        <span class="d-none d-md-block">قائمة الأسعار</span>
                                        <i data-feather='bookmark' class="d-block d-md-none"></i>
                                    </a>
                                </li>
                            </ul>
                            
                            <!-- زر التعديل -->
                            <a href="{{ route('supplier.edit', $supplier->id) }}" class="btn btn-primary waves-effect waves-float waves-light">
                                <i data-feather='edit' class="d-block d-md-none"></i>
                                <span class="fw-bold d-none d-md-block">تعديل بيانات</span>
                            </a>
                            
                        </div>
                    </div>
                    <!--/ collapse  -->
                </nav>
                <!--/ navbar -->
            </div>
        </div>
    </div>
    <!-- Supplier Summary -->
    <div class="row">

        <!-- إجمالي المشتريات -->
        <div class="col-lg-3 col-md-6 mb-2">
            <div class="card border-start border-5 border-danger shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-cart-fill text-danger fs-1"></i>
                    <h6 class="mt-1 mb-50">إجمالي المشتريات</h6>
                    <h3 class="text-danger fw-bold mb-0">
                        {{ number_format($supplier->total_purchase,2) }}
                    </h3>
                </div>
            </div>
        </div>

        <!-- إجمالي المبيعات -->
        <div class="col-lg-3 col-md-6 mb-2">
            <div class="card border-start border-5 border-primary shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-bag-check-fill text-primary fs-1"></i>
                    <h6 class="mt-1 mb-50">إجمالي المبيعات</h6>
                    <h3 class="text-primary fw-bold mb-0">
                        {{ number_format($supplier->total_sales,2) }}
                    </h3>
                </div>
            </div>
        </div>

        <!-- إجمالي الدفعات -->
        <div class="col-lg-3 col-md-6 mb-2">
            <div class="card border-start border-5 border-success shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-cash-stack text-success fs-1"></i>
                    <h6 class="mt-1 mb-50">إجمالي الدفعات</h6>
                    <h3 class="text-success fw-bold mb-0">
                        {{ number_format($supplier->total_payments,2) }}
                    </h3>
                </div>
            </div>
        </div>

        <!-- الرصيد -->
        <div class="col-lg-3 col-md-6 mb-2">
            <div class="card border-start border-5 {{ $supplier->balance >= 0 ? 'border-success' : 'border-danger' }} shadow-sm">
                <div class="card-body text-center">

                    <i class="bi {{ $supplier->balance >= 0 ? 'bi-arrow-up-circle-fill text-success' : 'bi-arrow-down-circle-fill text-danger' }} fs-1"></i>

                    <h6 class="mt-1 mb-50">الرصيد الحالي</h6>

                    <h2 class="fw-bold {{ $supplier->balance >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $supplier->balance >= 0 ? '+' : '-' }}
                        {{ number_format(abs($supplier->balance),2) }}
                    </h2>

                </div>
            </div>
        </div>

    </div>
    
    <!-- content -->
    <div class="tab-content mt-2">
        <div class="col-12">
            @if(request('tab') == 'payments')
                @include('suppliers.pages.payments')
            @elseif(request('tab') == 'invoices')
                @include('suppliers.pages.invoices_all')
            @elseif(request('tab') == 'sales_la7amat')
                @include('suppliers.pages.filter')
                @include('suppliers.pages.la7amat.la7amat_table')
            @elseif(request('tab') == 'sales_toridate')
                @include('suppliers.pages.filter')
                @include('suppliers.pages.toridate.toridate_table')
            @elseif(request('tab') == 'prices')
                @include('suppliers.pages.prices')
            @endif
        </div>
    </div>
</div>

@include('suppliers.pages.models')

@endsection

@section('js')
<script src="{{ asset('assets/js/flatpickr.js') }}"></script>
<script>
    $(document).ready(function(){
        flatpickr(".dateForm", {
            dateFormat: "Y-m-d",
        });
        // filter search 
        $(document).on('submit', '#searchForm', function(e){
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: "{{ route('filterBySupplier') }}",
                method: 'POST',
                data: formData,
                beforeSend: function () {
                    $('#loading-excute').fadeIn(500);
                },
                success: function (response) {
                    $('.table-invoices').html(response);
                },
                error: function(xhr){
                    console.log(xhr);
                },
                complete: function(){
                    $('#loading-excute').fadeOut(500);
                    feather.replace();
                }
            });
        });

        // filter pay search 
        $(document).on('submit', '#searchPayForm', function(e){
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                beforeSend: function () {
                    $('#loading-excute').fadeIn(500);
                },
                success: function (response) {
                    $('.pay-content').html(response);
                },
                error: function(xhr){
                    console.log(xhr);
                },
                complete: function(){
                    $('#loading-excute').fadeOut(500);
                    feather.replace();
                }
            });
        });

        // delete invoice
        $(document).on('click', '.delBtn', function(e){
            let id = $(this).data('id');
            let supplier_id = $(this).data('supplier_id');
            $("#delInvoice .id").val(id);
            $("#delInvoice .supplier_id").val(supplier_id);
        })

        // delete invoice la7amat
        $(document).on('click', '.delBtn', function(e){
            let id = $(this).data('id');
            let supplier_id = $(this).data('supplier_id');
            $("#delInvoiceSales .id").val(id);
            $("#delInvoiceSales .supplier_id").val(supplier_id);
        })

        // payment
        $(".paymentBtn").on('click', function(){
            let supplier_id = $(this).data('supplier_id');
            let opening_balance = $(this).data('opening_balance');
            $("#PaymentBalance .supplier_id").val(supplier_id);
            $("#PaymentBalance .openingBalance").val(opening_balance);
        })

        // edit payment
        $(".paymentBtnEdit").on('click', function(){
            let id = $(this).data('id');
            let date = $(this).data('date');
            let amount = $(this).data('amount');
            let description = $(this).data('description');
            $("#PaymentBalanceUpdate .payment_id").val(id);
            $("#PaymentBalanceUpdate .payment_date").val(date);
            $("#PaymentBalanceUpdate .amount").val(amount);
            $("#PaymentBalanceUpdate .description").val(description);
        })

        // delete payment
        $(".paymentBtnDel").on('click', function(){
            let id = $(this).data('id');
            $("#PaymentDelete .payment_id").val(id);
        })

        // change warehouse_id action
        $(document).on('change', '.warehouse_id', function(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('getWallets') }}",
                method: 'POST',
                data: {
                    warehouse_id: $(this).val() 
                },
                success: function (response) {
                    $('.wallet_id').empty();
                    $('.wallet_id').append(`<option value="">اختر محفظة ...</option>`)
                    $.each(response.data, function(index, item){
                        $('.wallet_id').append(`<option value="${item.id}" data-balance="${item.current_balance}" data-method="${item.method}">${item.name}</option>`)
                    })
                },
                error: function(xhr){
                    console.log(xhr);
                },
            });
        })

        
        // عند اختيار محفظة
        $(document).on('change', '.wallet_id', function () {
            let walletId = $(this).val();

            if (walletId) {
                $.ajax({
                    url: "{{ route('getWalletBalance') }}",
                    method: 'POST',
                    data: {
                        wallet_id: walletId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.status) {
                            let balance = parseFloat(response.balance);

                            $('.balance_container').show();
                            $('.current_balance').val(balance);

                            if (balance <= 0) {
                                $('.alert_container').show(500);
                                $('.alert_container .alert-body p').text(
                                    'الرصيد الحالي غير كافي! '
                                );
                            } else {
                                $('.alert_container').hide(500);
                            }
                        }
                    }
                });
            } else {
                $('.balance_container').hide();
                $('.alert_container').hide();
            }
        });

    // عند الضغط على تعديل
    $(document).on('click', '.editprice', function (e) {
        e.preventDefault();
        const row = $(this).closest('tr');
        const priceInput = row.find('.price');
        const oldValue = priceInput.val();

        priceInput.prop('readonly', false).focus();
        $(this).removeClass('editprice btn-primary')
               .addClass('saveprice btn-success')
               .text('حفظ');

        // إضافة زر إلغاء
        if (row.find('.cancelprice').length === 0) {
            row.find('td:last').append(`
                <button type="button" class="btn btn-sm btn-secondary cancelprice">إلغاء</button>
            `);
        }

        // عند الضغط Enter
        priceInput.off('keypress').on('keypress', function (e) {
            if (e.which === 13) {
                row.find('.saveprice').trigger('click');
            }
        });

        // زر الإلغاء
        row.find('.cancelprice').off('click').on('click', function () {
            priceInput.val(oldValue).prop('readonly', true);
            row.find('.saveprice').removeClass('saveprice btn-success')
                                  .addClass('editprice btn-primary')
                                  .text('تعديل السعر');
            $(this).remove();
        });
    });

    // عند الضغط على حفظ
    $(document).on('click', '.saveprice', function (e) {
        e.preventDefault();
        const row = $(this).closest('tr');
        const priceInput = row.find('.price');
        const newPrice = priceInput.val();
        const id = priceInput.data('id');
        const btn = $(this);

        $.ajax({
            url: "{{ route('supplier.price.update') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                price: newPrice
            },
            success: function (response) {
                if (response.status) {
                    priceInput.val(response.price).prop('readonly', true);
                    btn.removeClass('saveprice btn-success')
                       .addClass('editprice btn-primary')
                       .text('تعديل السعر');
                    row.find('.cancelprice').remove();
                    toastr.success(response.message)
                } else {
                    alert('حدث خطأ في التحديث');
                }
            }
        });
    });

        $(document).on('submit', '.formSubmit', function(e){
            e.preventDefault();
            if(!$(this).find('.warehouse_id').val() && !$(this).find('.wallet_id').val() && !$(this).find('.amount').val()){
                e.preventDefault();
                toastr.info('يرجي ملئ بيانات الحقول المطلوبة !');
            }
            else {
                $(this).find('.btnSubmit').prop('disabled', true).addClass('disabled');
                this.submit();
            }
        });

    })
</script>
@endsection


