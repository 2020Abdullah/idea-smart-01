@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">{{ $profitItems->name }}</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('profit.item.view') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">عرض الحركات</a>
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
<div class="card">
    <div class="card-header">
        <h3 class="card-title">بحث متقدم</h3>
    </div>
    <div class="card-body">
        <input type="hidden" class="item_id" name="item_id" value="{{ $profitItems->id }}">
        <div class="row">
            <div class="col">
                <label class="form-label">من</label>
                <input type="text" class="form-control date_from dateForm" name="date_from" placeholder="من تاريخ">
            </div>
            <div class="col">
                <label class="form-label">إلي</label>
                <input type="text" class="form-control date_to dateForm" name="date_to" placeholder="إلي تاريخ">
            </div>
            <div class="col">
                <label class="form-label">الخزنة</label>
                <select class="form-select account_id" name="account_id">
                    <option value=""> -- اختر حساب --</option>
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->account->id }}">{{ $w->account->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col">
                <button type="button" class="btn btn-sm btn-success searchBtn w-100 mt-2">بحث</button>                    
            </div>
        </div>
    </div>
</div>
<div class="profits_view">
    @include('profits.data_items')
</div>
@endsection

@section('js')
<script src="{{ asset('assets/js/flatpickr.js') }}"></script>
<script>
    $(function(){
        flatpickr(".dateForm", {
            dateFormat: "Y-m-d",
        });

        $(document).on('click', '.searchBtn', function(e){
            let account_id = $('.account_id').val();
            let item_id = $('.item_id').val();
            let date_from = $('.date_from').val();
            let date_to = $('.date_to').val();
            if(account_id){
                $.ajax({
                    url: '{{ route("getprofit") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        account_id: account_id,
                        item_id: item_id,
                        date_from: date_from,
                        date_to: date_to,
                    },
                    beforeSend: function () {
                        $('#loading-excute').fadeIn(500);
                    },
                    success: function(response) {
                        $('.profits_view').html(response);
                    },        
                    error: function(xhr){
                        console.log(xhr)
                    },
                    complete: function(){
                        $('#loading-excute').fadeOut(500);
                        feather.replace();
                    }
                });
            }
        })
    })
</script>
@endsection
