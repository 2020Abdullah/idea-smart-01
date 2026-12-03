@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css-rtl/flatpickr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css-rtl/pages/page-profile.css') }}">
@if (request('tab') == 'offers')
<style>
      .offer-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 10px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    }

    .offer-item:not(:last-child) {
      border-bottom: 1px solid #e0e0e0;
    }

    .price {
      font-weight: 700;
      color: #303f9f;
      font-size: 1.1rem;
    }

    .status {
      background-color: #ff9800;
      color: #fff;
      font-size: 0.75rem;
      padding: 3px 8px;
      border-radius: 4px;
    }

    .menu-btn {
      width: 40px;
      height: 40px;
      background-color: #e8eef5;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .offer-right h6 {
      font-weight: 600;
    }

    .offer-right small {
      color: #888;
    }

    .offer-center {
      text-align: center;
    }

    .offer-center span {
      color: #3f51b5;
      font-weight: 500;
    }

    .offer-center small {
      color: #6c757d;
    }
</style>
@elseif(request('tab') == 'prices')
<style>
    .table-price tr td input {
        width: 200px;
    }
</style>
@endif
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">حساب العميل {{ $customer->name }}</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('customer.index') }}">العملاء</a>
                    </li>
                    <li class="breadcrumb-item active">
                        @if(request('tab') == 'payments')
                            <a href="#">إضافة رصيد مدفوعات</a>
                        @elseif(request('tab') == 'toridate')
                            <a href="#">فواتير التوريد</a>
                        @elseif(request('tab') == 'la7amat')
                            <a href="#">فواتير اللحام</a>
                        @elseif(request('tab') == 'prices')
                             <a href="#">قائمة الأسعار</a>
                        {{-- @elseif(request('tab') == 'offers')
                            <a href="#">عروض الأسعار</a> --}}
                        @else
                            <a href="#">إحصائيات</a>
                        @endif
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
                <!-- profile -->
                <div class="profile-img-container">
                    <div class="profile-card">
                        <div class="profile-img">
                            <img src="{{ asset('assets/images/web/profile.png') }}" class="rounded img-fluid" alt="Card image">
                        </div>
                        <div class="profile-title ms-3">
                            <h2 class="text-white">{{ $customer->name }}</h2>
                        </div>
                    </div>
                    <a href="{{ route('customer.edit', $customer->id) }}" class="editProfile btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather='edit' class="d-block d-md-none"></i>
                        <span class="fw-bold d-none d-md-block">تعديل بيانات</span>
                    </a>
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
                                    <a class="nav-link fw-bold {{ request('tab') == 'home' || !request('tab') ? 'active' : '' }}" href="?tab=home">
                                        <span class="d-md-block">الرئيسية</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fw-bold {{ request('tab') == 'payments' ? 'active' : '' }}" href="?tab=payments">
                                        <span class="d-md-block">الدفعات</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'toridate' ? 'active' : '' }}" href="?tab=toridate">
                                        <span class="d-md-block">فواتير التوريدات</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'la7amat' ? 'active' : '' }}" href="?tab=la7amat">
                                        <span class="d-md-block">فواتير اللحامات</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'prices' ? 'active' : '' }}" href="?tab=prices">
                                        <span class="d-md-block">قائمة الأسعار</span>
                                    </a>
                                </li>                                
                                {{-- <li class="nav-item">
                                    <a class="nav-link {{ request('tab') == 'offers' ? 'active' : '' }}" href="?tab=offers">
                                        <span class="d-md-block">عروض الأسعار</span>
                                    </a>
                                </li>                                 --}}
                            </ul>   
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <div class="tab-content mt-2">
        <div class="col-12">
            @if(request('tab') == 'payments')
                @include('customer.pages.payments')
            @elseif(request('tab') == 'toridate')
                @include('customer.pages.toridate')
            @elseif(request('tab') == 'la7amat')
                @include('customer.pages.la7amat')
            @elseif(request('tab') == 'prices')
                @include('customer.pages.prices')
            @elseif(request('tab') == 'offers')
                @include('customer.pages.offer')
            @else
                @include('customer.pages.home')
            @endif
        </div>
    </div>
</div>

@include('customer.pages.models')

@endsection

@section('js')
<script src="{{ asset('assets/js/flatpickr.js') }}"></script>
<script>
    $(document).ready(function(){
        
        flatpickr(".dateForm", {
            dateFormat: "Y-m-d",
        });

        // delete invoice
        $(document).on('click', '.delBtn', function(e){
            let id = $(this).data('id');
            let customer_id = $(this).data('customer_id');

            $("#delInvoice .id").val(id);
            $("#delInvoice .customer_id").val(customer_id);

        })

        // filter search 
        $(document).on('submit', '#searchForm', function(e){
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: "{{ route('filterByCustomer') }}",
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
            let customer_id = $(this).data('customer_id');

            $("#delInvoice .id").val(id);
            $("#delInvoice .customer_id").val(customer_id);

        })

        // payment Balance
        $(".paymentBtn").on('click', function(){
            let customer_id = $(this).data('customer_id');
            let opening_balance = $(this).data('opening_balance');
            $("#PaymentBalance .customer_id").val(customer_id);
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

            // عند الضغط على تعديل
    $(document).on('click', '.editprice', function (e) {
        e.preventDefault();
        const row = $(this).closest('tr');
        const priceInput = row.find('.price_sale');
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
        const priceInput = row.find('.price_sale');
        const newPrice = priceInput.val();
        const id = priceInput.data('id');
        const btn = $(this);

        $.ajax({
            url: "{{ route('customer.price.update') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                price_sale: newPrice,
            },
            success: function (response) {
                if (response.status) {
                    priceInput.val(response.price_sale).prop('readonly', true);
                    btn.removeClass('saveprice btn-success')
                    .addClass('editprice btn-primary')
                    .text('تعديل السعر');
                    row.find('.cancelprice').remove();
                    toastr.success(response.message);
                } else {
                    toastr.error('حدث خطأ في التحديث');
                }
            },
            error: function(xhr){
                console.log(xhr);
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

        
        $(document).on('submit', '.formExportPdf', function(e){
            e.preventDefault();
            if(!$(this).find('.start_date').val() || !$(this).find('.end_date').val()){
                e.preventDefault();
                toastr.info('يرجي تحديد الفترة قبل التصدير !');
            }
            else {
                $(this).find('.btnSubmit').prop('disabled', true).addClass('disabled');
                this.submit();
            }
        });
        
    })
</script>
@endsection


